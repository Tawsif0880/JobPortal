<?php

class Job extends Model {

    public function findById(int $id): ?array {
        return $this->row(
            'SELECT j.*, u.name AS employer_name, ep.company_name, ep.logo_path,
                    c.name AS category_name
             FROM jobs j
             LEFT JOIN users u ON u.id = j.employer_id
             LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
             LEFT JOIN categories c ON c.id = j.category_id
             WHERE j.id = ?',
            'i', [$id]
        );
    }

    public function findActive(): array {
        return $this->rows(
            'SELECT j.*, u.name AS employer_name, ep.company_name, ep.logo_path,
                    c.name AS category_name
             FROM jobs j
             LEFT JOIN users u ON u.id = j.employer_id
             LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
             LEFT JOIN categories c ON c.id = j.category_id
             WHERE j.status = "active"
             ORDER BY j.is_featured DESC, j.created_at DESC'
        );
    }

    /** Dynamic filter — builds prepared statement safely. */
    public function filter(array $f): array {
        $sql    = 'SELECT j.*, u.name AS employer_name, ep.company_name, ep.logo_path,
                          c.name AS category_name
                   FROM jobs j
                   LEFT JOIN users u ON u.id = j.employer_id
                   LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
                   LEFT JOIN categories c ON c.id = j.category_id
                   WHERE j.status = "active"';
        $types  = '';
        $params = [];

        if (!empty($f['category'])) {
            $sql .= ' AND j.category_id = ?';
            $types  .= 'i';
            $params[] = (int)$f['category'];
        }
        if (!empty($f['location'])) {
            $sql .= ' AND j.location LIKE ?';
            $types  .= 's';
            $params[] = '%' . $f['location'] . '%';
        }
        if (!empty($f['job_type'])) {
            $sql .= ' AND j.job_type = ?';
            $types  .= 's';
            $params[] = $f['job_type'];
        }
        if (!empty($f['experience'])) {
            $sql .= ' AND j.experience_level = ?';
            $types  .= 's';
            $params[] = $f['experience'];
        }
        if (!empty($f['salary_min'])) {
            $sql .= ' AND j.salary_max >= ?';
            $types  .= 'd';
            $params[] = (float)$f['salary_min'];
        }
        if (!empty($f['salary_max'])) {
            $sql .= ' AND j.salary_min <= ?';
            $types  .= 'd';
            $params[] = (float)$f['salary_max'];
        }
        if (!empty($f['keyword'])) {
            $sql .= ' AND (j.title LIKE ? OR j.description LIKE ?)';
            $types  .= 'ss';
            $kw = '%' . $f['keyword'] . '%';
            $params[] = $kw;
            $params[] = $kw;
        }

        $sql .= ' ORDER BY j.is_featured DESC, j.created_at DESC';
        return $this->rows($sql, $types, $params);
    }

    public function findByEmployer(int $employerId): array {
        return $this->rows(
            'SELECT j.*, c.name AS category_name,
                    (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS app_count,
                    (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id AND a.status = "shortlisted") AS shortlisted_count
             FROM jobs j
             LEFT JOIN categories c ON c.id = j.category_id
             WHERE j.employer_id = ?
             ORDER BY j.created_at DESC',
            'i', [$employerId]
        );
    }

    public function findByRecruiter(int $recruiterId): array {
        return $this->rows(
            'SELECT j.*, ep.company_name, c.name AS category_name,
                    (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS app_count
             FROM jobs j
             LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
             LEFT JOIN categories c ON c.id = j.category_id
             WHERE j.recruiter_id = ?
             ORDER BY j.created_at DESC',
            'i', [$recruiterId]
        );
    }

    public function findAll(array $f = []): array {
        $sql    = 'SELECT j.*, ep.company_name, c.name AS category_name,
                          (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS app_count
                   FROM jobs j
                   LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
                   LEFT JOIN categories c ON c.id = j.category_id
                   WHERE 1=1';
        $types  = '';
        $params = [];

        if (!empty($f['status'])) {
            $sql .= ' AND j.status = ?';
            $types  .= 's';
            $params[] = $f['status'];
        }
        if (!empty($f['keyword'])) {
            $sql .= ' AND (j.title LIKE ? OR ep.company_name LIKE ?)';
            $kw = '%' . $f['keyword'] . '%';
            $types  .= 'ss';
            $params[] = $kw;
            $params[] = $kw;
        }
        $sql .= ' ORDER BY j.created_at DESC';
        return $this->rows($sql, $types, $params);
    }

    public function create(array $d): int {
        return $this->insert(
            'INSERT INTO jobs (employer_id, recruiter_id, category_id, title, description, requirements,
                               benefits, salary_min, salary_max, location, job_type, experience_level,
                               deadline, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            'iiissssddsssss',
            [
                $d['employer_id'], $d['recruiter_id'] ?? null, $d['category_id'], $d['title'],
                $d['description'] ?? '', $d['requirements'] ?? '', $d['benefits'] ?? '',
                $d['salary_min'] ?? null, $d['salary_max'] ?? null,
                $d['location'] ?? '', $d['job_type'] ?? null, $d['experience_level'] ?? null,
                $d['deadline'] ?? null, $d['status'] ?? 'draft',
            ]
        );
    }

    public function update(int $id, array $d): void {
        $this->execute(
            'UPDATE jobs SET category_id=?, title=?, description=?, requirements=?, benefits=?,
                             salary_min=?, salary_max=?, location=?, job_type=?, experience_level=?,
                             deadline=?, status=?
             WHERE id=?',
            'issssddssssi',
            [
                $d['category_id'], $d['title'], $d['description'] ?? '', $d['requirements'] ?? '',
                $d['benefits'] ?? '', $d['salary_min'] ?? null, $d['salary_max'] ?? null,
                $d['location'] ?? '', $d['job_type'] ?? null, $d['experience_level'] ?? null,
                $d['deadline'] ?? null, $d['status'] ?? 'draft', $id,
            ]
        );
    }

    public function toggleStatus(int $id, int $employerId): string {
        $job = $this->row('SELECT status FROM jobs WHERE id = ? AND employer_id = ?', 'ii', [$id, $employerId]);
        if (!$job) return '';
        $newStatus = ($job['status'] === 'active') ? 'closed' : 'active';
        $this->execute('UPDATE jobs SET status = ? WHERE id = ?', 'si', [$newStatus, $id]);
        return $newStatus;
    }

    public function toggleFeatured(int $id): int {
        $job = $this->row('SELECT is_featured FROM jobs WHERE id = ?', 'i', [$id]);
        if (!$job) return 0;
        $new = $job['is_featured'] ? 0 : 1;
        $this->execute('UPDATE jobs SET is_featured = ? WHERE id = ?', 'ii', [$new, $id]);
        return $new;
    }

    public function delete(int $id, int $employerId): void {
        $this->execute('DELETE FROM jobs WHERE id = ? AND employer_id = ?', 'ii', [$id, $employerId]);
    }

    public function countActive(): int {
        return (int)$this->scalar('SELECT COUNT(*) FROM jobs WHERE status = "active"');
    }

    public function countByCategory(): array {
        return $this->rows(
            'SELECT c.name, COUNT(j.id) AS cnt
             FROM jobs j JOIN categories c ON c.id = j.category_id
             WHERE j.status = "active"
             GROUP BY c.id ORDER BY cnt DESC'
        );
    }

    public function appsByCategory(int $employerId): array {
        return $this->rows(
            'SELECT c.name, COUNT(a.id) AS cnt
             FROM applications a
             JOIN jobs j ON j.id = a.job_id
             JOIN categories c ON c.id = j.category_id
             WHERE j.employer_id = ?
             GROUP BY c.id ORDER BY cnt DESC',
            'i', [$employerId]
        );
    }

    public function recentCount(int $days = 1): int {
        return (int)$this->scalar(
            'SELECT COUNT(*) FROM jobs WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)',
            'i', [$days]
        );
    }
}
