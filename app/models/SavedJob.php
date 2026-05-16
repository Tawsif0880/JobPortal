<?php

class SavedJob extends Model {

    public function findByUser(int $userId): array {
        return $this->rows(
            'SELECT sj.*, j.title, j.location, j.job_type, j.salary_min, j.salary_max,
                    j.status, ep.company_name, ep.logo_path, c.name AS category_name
             FROM saved_jobs sj
             JOIN jobs j ON j.id = sj.job_id
             LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
             LEFT JOIN categories c ON c.id = j.category_id
             WHERE sj.user_id = ?
             ORDER BY sj.saved_at DESC',
            'i', [$userId]
        );
    }

    public function isSaved(int $userId, int $jobId): bool {
        return (int)$this->scalar(
            'SELECT COUNT(*) FROM saved_jobs WHERE user_id = ? AND job_id = ?',
            'ii', [$userId, $jobId]
        ) > 0;
    }

    public function toggle(int $userId, int $jobId): bool {
        if ($this->isSaved($userId, $jobId)) {
            $this->execute('DELETE FROM saved_jobs WHERE user_id = ? AND job_id = ?', 'ii', [$userId, $jobId]);
            return false;
        } else {
            $this->insert('INSERT INTO saved_jobs (user_id, job_id) VALUES (?, ?)', 'ii', [$userId, $jobId]);
            return true;
        }
    }

    public function savedJobIds(int $userId): array {
        $rows = $this->rows('SELECT job_id FROM saved_jobs WHERE user_id = ?', 'i', [$userId]);
        return array_column($rows, 'job_id');
    }
}
