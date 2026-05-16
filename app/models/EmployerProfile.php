<?php

class EmployerProfile extends Model {

    public function findByUser(int $userId): ?array {
        return $this->row(
            'SELECT ep.*, u.name, u.email, u.phone, u.profile_pic
             FROM employer_profiles ep
             JOIN users u ON u.id = ep.user_id
             WHERE ep.user_id = ?',
            'i', [$userId]
        );
    }

    public function upsert(int $userId, array $d): void {
        $this->execute(
            'INSERT INTO employer_profiles
               (user_id, company_name, industry, company_size, description, website, address)
             VALUES (?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
               company_name=VALUES(company_name), industry=VALUES(industry),
               company_size=VALUES(company_size), description=VALUES(description),
               website=VALUES(website), address=VALUES(address)',
            'issssss',
            [
                $userId,
                $d['company_name']  ?? null,
                $d['industry']      ?? null,
                $d['company_size']  ?? null,
                $d['description']   ?? null,
                $d['website']       ?? null,
                $d['address']       ?? null,
            ]
        );
    }

    public function updateLogo(int $userId, string $filename): void {
        $this->execute(
            'UPDATE employer_profiles SET logo_path = ? WHERE user_id = ?',
            'si', [$filename, $userId]
        );
    }

    public function findById(int $userId): ?array {
        return $this->findByUser($userId);
    }
}
