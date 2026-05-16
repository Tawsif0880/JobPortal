<?php

class Complaint extends Model {

    public function create(int $submitterId, int $subjectId, string $description): int {
        return $this->insert(
            'INSERT INTO complaints (submitter_id, subject_id, description) VALUES (?, ?, ?)',
            'iis', [$submitterId, $subjectId, $description]
        );
    }

    public function findAll(string $status = ''): array {
        $sql    = 'SELECT c.*, u_s.name AS submitter_name, u_t.name AS subject_name
                   FROM complaints c
                   JOIN users u_s ON u_s.id = c.submitter_id
                   JOIN users u_t ON u_t.id = c.subject_id
                   WHERE 1=1';
        $types  = '';
        $params = [];
        if ($status) {
            $sql .= ' AND c.status = ?';
            $types  .= 's';
            $params[] = $status;
        }
        $sql .= ' ORDER BY c.created_at DESC';
        return $this->rows($sql, $types, $params);
    }

    public function findById(int $id): ?array {
        return $this->row(
            'SELECT c.*, u_s.name AS submitter_name, u_t.name AS subject_name
             FROM complaints c
             JOIN users u_s ON u_s.id = c.submitter_id
             JOIN users u_t ON u_t.id = c.subject_id
             WHERE c.id = ?',
            'i', [$id]
        );
    }

    public function resolve(int $id, string $note): void {
        $this->execute(
            'UPDATE complaints SET status = "resolved", admin_note = ? WHERE id = ?',
            'si', [$note, $id]
        );
    }

    public function countOpen(): int {
        return (int)$this->scalar("SELECT COUNT(*) FROM complaints WHERE status = 'open'");
    }
}
