<?php

class Controller {

    protected function requireRole(string $role): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== $role) {
            header('Location: ' . base_url('auth/login'));
            exit;
        }
        // Block unverified employers/recruiters
        if (in_array($role, ['employer', 'recruiter']) && empty($_SESSION['is_verified'])) {
            header('Location: ' . base_url('auth/pending'));
            exit;
        }
    }

    protected function render(string $view, array $data = []): void {
        extract($data);
        $viewFile = __DIR__ . '/../app/views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(500);
            die('View not found: ' . $view);
        }
        require $viewFile;
    }

    protected function isAjax(): bool {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    protected function json(array $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $path): void {
        header('Location: ' . base_url($path));
        exit;
    }

    protected function flash(string $key, string $message): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['flash'][$key] = $message;
    }

    protected function getFlash(string $key): ?string {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $msg = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
}
