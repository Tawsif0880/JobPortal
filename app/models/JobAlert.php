<?php

class JobAlert extends Model {

    public function findBySeeker(int $seekerId): array {
        return $this->rows(
            'SELECT ja.*, c.name AS category_name
             FROM job_alerts ja
             LEFT JOIN categories c ON c.id = ja.category_id
             WHERE ja.seeker_id = ?
             ORDER BY ja.created_at DESC',
            'i', [$seekerId]
        );
    }

    public function create(int $seekerId, array $d): int {
        return $this->insert(
            'INSERT INTO job_alerts (seeker_id, keyword, category_id, location, job_type)
             VALUES (?, ?, ?, ?, ?)',
            'isis' . (isset($d['job_type']) ? 's' : 's'),
            [
                $seekerId,
                $d['keyword']     ?? null,
                $d['category_id'] ? (int)$d['category_id'] : null,
                $d['location']    ?? null,
                $d['job_type']    ?? null,
            ]
        );
    }

    public function delete(int $id, int $seekerId): void {
        $this->execute(
            'DELETE FROM job_alerts WHERE id = ? AND seeker_id = ?',
            'ii', [$id, $seekerId]
        );
    }

    /** Count new jobs since an alert was created that match the alert criteria */
    public function matchCount(array $alert): int {
        $sql    = 'SELECT COUNT(*) FROM jobs WHERE status = "active"';
        $types  = '';
        $params = [];

        if (!empty($alert['keyword'])) {
            $sql .= ' AND (title LIKE ? OR description LIKE ?)';
            $kw = '%' . $alert['keyword'] . '%';
            $types .= 'ss'; $params[] = $kw; $params[] = $kw;
        }
        if (!empty($alert['category_id'])) {
            $sql .= ' AND category_id = ?';
            $types .= 'i'; $params[] = (int)$alert['category_id'];
        }
        if (!empty($alert['location'])) {
            $sql .= ' AND location LIKE ?';
            $types .= 's'; $params[] = '%' . $alert['location'] . '%';
        }
        if (!empty($alert['job_type'])) {
            $sql .= ' AND job_type = ?';
            $types .= 's'; $params[] = $alert['job_type'];
        }
        return (int)$this->scalar($sql, $types, $params);
    }

    public function matchingJobs(int $seekerId, int $limit = 5): array {
        $alerts = $this->findBySeeker($seekerId);
        if (!$alerts) return [];
        // Use first alert's criteria
        $alert = $alerts[0];
        $model = new Job();
        $filters = [
            'keyword'  => $alert['keyword']  ?? '',
            'category' => $alert['category_id'] ?? '',
            'location' => $alert['location'] ?? '',
            'job_type' => $alert['job_type'] ?? '',
        ];
        $jobs = $model->filter(array_filter($filters));
        return array_slice($jobs, 0, $limit);
    }
}
