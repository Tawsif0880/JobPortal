<?php

class SeekerProfile extends Model {

    public function findByUser(int $userId): ?array {
        return $this->row(
            'SELECT sp.*, u.name, u.email, u.phone, u.profile_pic
             FROM seeker_profiles sp
             JOIN users u ON u.id = sp.user_id
             WHERE sp.user_id = ?',
            'i', [$userId]
        );
    }

    public function upsert(int $userId, array $d): void {
        $exists = (int)$this->scalar('SELECT COUNT(*) FROM seeker_profiles WHERE user_id = ?', 'i', [$userId]);
        if ($exists) {
            $this->execute(
                'UPDATE seeker_profiles SET
                   headline=?, summary=?, skills=?, years_experience=?, education_level=?,
                   current_salary=?, expected_salary=?, preferred_location=?
                 WHERE user_id=?',
                'sssisddsi',
                [
                    $d['headline']           ?? null,
                    $d['summary']            ?? null,
                    $d['skills']             ?? null,
                    $d['years_experience']   ?? null,
                    $d['education_level']    ?? null,
                    $d['current_salary']     ?? null,
                    $d['expected_salary']    ?? null,
                    $d['preferred_location'] ?? null,
                    $userId,
                ]
            );
        } else {
            $this->execute(
                'INSERT INTO seeker_profiles
                   (user_id, headline, summary, skills, years_experience, education_level,
                    current_salary, expected_salary, preferred_location)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                'isssisdds',
                [
                    $userId,
                    $d['headline']           ?? null,
                    $d['summary']            ?? null,
                    $d['skills']             ?? null,
                    $d['years_experience']   ?? null,
                    $d['education_level']    ?? null,
                    $d['current_salary']     ?? null,
                    $d['expected_salary']    ?? null,
                    $d['preferred_location'] ?? null,
                ]
            );
        }
    }

    public function updateResume(int $userId, string $path): void {
        $this->execute(
            'UPDATE seeker_profiles SET resume_path = ? WHERE user_id = ?',
            'si', [$path, $userId]
        );
    }

    /** Search seekers by keyword/skills/location/experience for recruiter use */
    public function search(array $f): array {
        $sql    = 'SELECT sp.*, u.name, u.email, u.profile_pic, u.id AS user_id
                   FROM seeker_profiles sp
                   JOIN users u ON u.id = sp.user_id
                   WHERE u.is_active = 1';
        $types  = '';
        $params = [];

        if (!empty($f['keyword'])) {
            $sql .= ' AND (u.name LIKE ? OR sp.headline LIKE ? OR sp.skills LIKE ?)';
            $kw = '%' . $f['keyword'] . '%';
            $types .= 'sss';
            $params[] = $kw; $params[] = $kw; $params[] = $kw;
        }
        if (!empty($f['skills'])) {
            $sql .= ' AND sp.skills LIKE ?';
            $types .= 's';
            $params[] = '%' . $f['skills'] . '%';
        }
        if (!empty($f['location'])) {
            $sql .= ' AND sp.preferred_location LIKE ?';
            $types .= 's';
            $params[] = '%' . $f['location'] . '%';
        }
        if (!empty($f['experience'])) {
            $minYrs = ['entry' => 0, 'mid' => 3, 'senior' => 6][$f['experience']] ?? 0;
            $sql   .= ' AND sp.years_experience >= ?';
            $types .= 'i';
            $params[] = $minYrs;
        }
        if (!empty($f['salary_min'])) {
            $sql   .= ' AND sp.expected_salary >= ?';
            $types .= 'd';
            $params[] = (float)$f['salary_min'];
        }
        $sql .= ' ORDER BY sp.years_experience DESC LIMIT 50';
        return $this->rows($sql, $types, $params);
    }

    public function profileStrength(array $profile): int {
        $score = 0;
        if (!empty($profile['headline']))   $score += 20;
        if (!empty($profile['summary']))    $score += 20;
        if (!empty($profile['skills']))     $score += 20;
        if (!empty($profile['resume_path'])) $score += 20;
        if (!empty($profile['expected_salary'])) $score += 10;
        if (!empty($profile['preferred_location'])) $score += 10;
        return $score;
    }
}
