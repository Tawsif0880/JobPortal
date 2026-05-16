<?php

class RecruiterClient extends Model {

    public function findByRecruiter(int $recruiterId): array {
        return $this->rows(
            'SELECT rc.*, ep.company_name AS employer_company, ep.logo_path
             FROM recruiter_clients rc
             LEFT JOIN employer_profiles ep ON ep.user_id = rc.employer_id
             WHERE rc.recruiter_id = ?
             ORDER BY rc.added_at DESC',
            'i', [$recruiterId]
        );
    }

    public function add(int $recruiterId, string $companyName, ?int $employerId = null): int {
        return $this->insert(
            'INSERT INTO recruiter_clients (recruiter_id, employer_id, company_name_override)
             VALUES (?, ?, ?)',
            'iis',
            [$recruiterId, $employerId, $companyName]
        );
    }

    public function remove(int $id, int $recruiterId): void {
        $this->execute(
            'DELETE FROM recruiter_clients WHERE id = ? AND recruiter_id = ?',
            'ii', [$id, $recruiterId]
        );
    }

    public function count(int $recruiterId): int {
        return (int)$this->scalar(
            'SELECT COUNT(*) FROM recruiter_clients WHERE recruiter_id = ?',
            'i', [$recruiterId]
        );
    }
}
