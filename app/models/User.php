<?php

class User extends Model {

    public function findByEmail(string $email): ?array {
        return $this->row('SELECT * FROM users WHERE email = ? LIMIT 1', 's', [$email]);
    }

    public function findById(int $id): ?array {
        return $this->row('SELECT * FROM users WHERE id = ? LIMIT 1', 'i', [$id]);
    }

    public function create(array $data): int {
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->insert(
            'INSERT INTO users (name, email, password_hash, phone, role, is_active, is_verified)
             VALUES (?, ?, ?, ?, ?, 1, ?)',
            'ssssis',
            [
                $data['name'],
                $data['email'],
                $hash,
                $data['phone'] ?? null,
                $data['role'],
                in_array($data['role'], ['seeker', 'admin']) ? 1 : 0,
            ]
        );
    }

    public function updateProfilePic(int $userId, string $filename): void {
        $this->execute('UPDATE users SET profile_pic = ? WHERE id = ?', 'si', [$filename, $userId]);
    }

    public function deactivate(int $userId): void {
        $this->execute('UPDATE users SET is_active = 0 WHERE id = ?', 'i', [$userId]);
    }

    public function approve(int $userId): void {
        $this->execute('UPDATE users SET is_verified = 1 WHERE id = ?', 'i', [$userId]);
    }

    public function findPendingByRole(string $role): array {
        return $this->rows(
            'SELECT * FROM users WHERE role = ? AND is_verified = 0 AND is_active = 1 ORDER BY created_at DESC',
            's', [$role]
        );
    }

    public function findAllByRole(string $role, string $search = ''): array {
        if ($search) {
            return $this->rows(
                'SELECT * FROM users WHERE role = ? AND (name LIKE ? OR email LIKE ?) ORDER BY created_at DESC',
                'sss', [$role, "%$search%", "%$search%"]
            );
        }
        return $this->rows('SELECT * FROM users WHERE role = ? ORDER BY created_at DESC', 's', [$role]);
    }

    public function countByRole(): array {
        $rows = $this->rows(
            'SELECT role, COUNT(*) AS cnt FROM users WHERE is_active = 1 GROUP BY role'
        );
        $result = ['seeker' => 0, 'employer' => 0, 'recruiter' => 0, 'admin' => 0];
        foreach ($rows as $r) {
            $result[$r['role']] = (int)$r['cnt'];
        }
        return $result;
    }
}
