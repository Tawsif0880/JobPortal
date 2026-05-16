<?php

class RecruiterProfile extends Model {

    public function findByUser(int $userId): ?array {
        return $this->row(
            'SELECT rp.*, u.name, u.email, u.phone, u.profile_pic
             FROM recruiter_profiles rp
             JOIN users u ON u.id = rp.user_id
             WHERE rp.user_id = ?',
            'i', [$userId]
        );
    }

    public function upsert(int $userId, array $d): void {
        $this->execute(
            'INSERT INTO recruiter_profiles (user_id, agency_name, specialization, description, website)
             VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
               agency_name=VALUES(agency_name), specialization=VALUES(specialization),
               description=VALUES(description), website=VALUES(website)',
            'issss',
            [
                $userId,
                $d['agency_name']    ?? null,
                $d['specialization'] ?? null,
                $d['description']    ?? null,
                $d['website']        ?? null,
            ]
        );
    }
}
