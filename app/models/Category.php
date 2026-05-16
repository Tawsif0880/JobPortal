<?php

class Category extends Model {

    public function findAll(): array {
        return $this->rows('SELECT * FROM categories ORDER BY name');
    }

    public function findById(int $id): ?array {
        return $this->row('SELECT * FROM categories WHERE id = ? LIMIT 1', 'i', [$id]);
    }

    public function create(string $name, string $description = ''): int {
        return $this->insert(
            'INSERT INTO categories (name, description) VALUES (?, ?)',
            'ss', [$name, $description]
        );
    }

    public function update(int $id, string $name, string $description = ''): void {
        $this->execute(
            'UPDATE categories SET name = ?, description = ? WHERE id = ?',
            'ssi', [$name, $description, $id]
        );
    }

    public function delete(int $id): bool {
        if ($this->hasActiveJobs($id)) return false;
        $this->execute('DELETE FROM categories WHERE id = ?', 'i', [$id]);
        return true;
    }

    public function hasActiveJobs(int $id): bool {
        $count = $this->scalar(
            'SELECT COUNT(*) FROM jobs WHERE category_id = ? AND status = ?',
            'is', [$id, 'active']
        );
        return (int)$count > 0;
    }

    public function jobCounts(): array {
        return $this->rows(
            'SELECT c.id, c.name,
                    SUM(CASE WHEN j.status = "active" THEN 1 ELSE 0 END) AS active_count,
                    COUNT(j.id) AS total_count
             FROM categories c
             LEFT JOIN jobs j ON j.category_id = c.id
             GROUP BY c.id
             ORDER BY c.name'
        );
    }
}
