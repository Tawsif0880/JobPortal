<?php

class Model {
    protected mysqli $db;

    public function __construct() {
        $this->db = db();
    }

    /**
     * Run a prepared statement. Types string: i=int, d=double, s=string, b=blob.
     * Returns a mysqli_result for SELECT, true for others.
     */
    protected function query(string $sql, string $types = '', array $params = []): mysqli_result|bool {
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Prepare failed: ' . $this->db->error . ' | SQL: ' . $sql);
        }
        if ($types && $params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        return $result !== false ? $result : true;
    }

    /** Return all rows as associative arrays. */
    protected function rows(string $sql, string $types = '', array $params = []): array {
        $result = $this->query($sql, $types, $params);
        if ($result instanceof mysqli_result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return [];
    }

    /** Return a single row or null. */
    protected function row(string $sql, string $types = '', array $params = []): ?array {
        $result = $this->query($sql, $types, $params);
        if ($result instanceof mysqli_result) {
            $row = $result->fetch_assoc();
            return $row ?: null;
        }
        return null;
    }

    /** Return a single scalar value or null. */
    protected function scalar(string $sql, string $types = '', array $params = []): mixed {
        $row = $this->row($sql, $types, $params);
        return $row ? array_values($row)[0] : null;
    }

    /** Execute INSERT/UPDATE/DELETE and return affected rows. */
    protected function execute(string $sql, string $types = '', array $params = []): int {
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Prepare failed: ' . $this->db->error);
        }
        if ($types && $params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt->affected_rows;
    }

    /** Execute INSERT and return the new row's ID. */
    protected function insert(string $sql, string $types = '', array $params = []): int {
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Prepare failed: ' . $this->db->error);
        }
        if ($types && $params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return (int) $this->db->insert_id;
    }
}
