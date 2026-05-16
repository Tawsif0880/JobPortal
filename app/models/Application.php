<?php

class Application extends Model {

    public function exists(int $jobId, int $seekerId): bool {
        return (int)$this->scalar(
            'SELECT COUNT(*) FROM applications WHERE job_id = ? AND seeker_id = ?',
            'ii', [$jobId, $seekerId]
        ) > 0;
    }

    public function create(array $d): int {
        return $this->insert(
            'INSERT INTO applications (job_id, seeker_id, recruiter_id, cover_letter, resume_path)
             VALUES (?, ?, ?, ?, ?)',
            'iiiss',
            [
                $d['job_id'],
                $d['seeker_id'],
                $d['recruiter_id'] ?? null,
                $d['cover_letter'] ?? '',
                $d['resume_path']  ?? '',
            ]
        );
    }

    public function findBySeeker(int $seekerId): array {
        return $this->rows(
            'SELECT a.*, j.title AS job_title, j.location, j.job_type,
                    ep.company_name, ep.logo_path
             FROM applications a
             JOIN jobs j ON j.id = a.job_id
             LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
             WHERE a.seeker_id = ?
             ORDER BY a.applied_at DESC',
            'i', [$seekerId]
        );
    }

    public function findByJob(int $jobId): array {
        return $this->rows(
            'SELECT a.*, u.name AS seeker_name, u.email AS seeker_email, u.profile_pic AS seeker_pic,
                    sp.headline, sp.skills, sp.years_experience, sp.expected_salary
             FROM applications a
             JOIN users u ON u.id = a.seeker_id
             LEFT JOIN seeker_profiles sp ON sp.user_id = a.seeker_id
             WHERE a.job_id = ?
             ORDER BY a.applied_at DESC',
            'i', [$jobId]
        );
    }

    public function findById(int $id): ?array {
        return $this->row(
            'SELECT a.*, u.name AS seeker_name, u.email AS seeker_email, u.phone AS seeker_phone,
                    u.profile_pic AS seeker_pic,
                    sp.headline, sp.summary, sp.skills, sp.years_experience, sp.education_level,
                    sp.expected_salary, sp.preferred_location, sp.resume_path AS profile_resume,
                    j.title AS job_title, ep.company_name
             FROM applications a
             JOIN users u ON u.id = a.seeker_id
             LEFT JOIN seeker_profiles sp ON sp.user_id = a.seeker_id
             JOIN jobs j ON j.id = a.job_id
             LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
             WHERE a.id = ?',
            'i', [$id]
        );
    }

    public function findByEmployer(int $employerId, string $status = ''): array {
        $sql = 'SELECT a.*, j.title AS job_title, u.name AS seeker_name, u.email AS seeker_email,
                       u.profile_pic AS seeker_pic
                FROM applications a
                JOIN jobs j ON j.id = a.job_id
                JOIN users u ON u.id = a.seeker_id
                WHERE j.employer_id = ?';
        $types  = 'i';
        $params = [$employerId];
        if ($status) {
            $sql .= ' AND a.status = ?';
            $types  .= 's';
            $params[] = $status;
        }
        $sql .= ' ORDER BY a.applied_at DESC';
        return $this->rows($sql, $types, $params);
    }

    public function shortlistedByEmployer(int $employerId, ?int $jobId = null): array {
        $sql    = 'SELECT a.*, j.title AS job_title, u.name AS seeker_name, u.email AS seeker_email,
                          u.profile_pic AS seeker_pic, sp.skills, sp.years_experience, sp.expected_salary
                   FROM applications a
                   JOIN jobs j ON j.id = a.job_id
                   JOIN users u ON u.id = a.seeker_id
                   LEFT JOIN seeker_profiles sp ON sp.user_id = a.seeker_id
                   WHERE j.employer_id = ? AND a.status IN ("shortlisted","interview")';
        $types  = 'i';
        $params = [$employerId];
        if ($jobId) {
            $sql   .= ' AND a.job_id = ?';
            $types .= 'i';
            $params[] = $jobId;
        }
        $sql .= ' ORDER BY a.applied_at DESC';
        return $this->rows($sql, $types, $params);
    }

    public function updateStatus(int $id, string $status): void {
        $allowed = ['submitted','reviewed','shortlisted','interview','rejected','withdrawn'];
        if (!in_array($status, $allowed)) return;
        $this->execute('UPDATE applications SET status = ? WHERE id = ?', 'si', [$status, $id]);
    }

    public function withdraw(int $id, int $seekerId): void {
        $this->execute(
            'UPDATE applications SET status = "withdrawn" WHERE id = ? AND seeker_id = ? AND status = "submitted"',
            'ii', [$id, $seekerId]
        );
    }

    public function countByStatus(int $seekerId): array {
        $rows = $this->rows(
            'SELECT status, COUNT(*) AS cnt FROM applications WHERE seeker_id = ? GROUP BY status',
            'i', [$seekerId]
        );
        $result = [];
        foreach ($rows as $r) $result[$r['status']] = (int)$r['cnt'];
        return $result;
    }

    public function funnel(int $employerId): array {
        return $this->rows(
            'SELECT a.status, COUNT(*) AS cnt
             FROM applications a
             JOIN jobs j ON j.id = a.job_id
             WHERE j.employer_id = ?
             GROUP BY a.status',
            'i', [$employerId]
        );
    }

    public function recentCount(int $days = 1): int {
        return (int)$this->scalar(
            'SELECT COUNT(*) FROM applications WHERE applied_at >= DATE_SUB(NOW(), INTERVAL ? DAY)',
            'i', [$days]
        );
    }
}
