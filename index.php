<?php

define('BASE_PATH', __DIR__);

// Base URL helper — works whether the app lives at / or /job-portal/
function base_url(string $path = ''): string {
    $script = dirname($_SERVER['SCRIPT_NAME']);
    $base   = rtrim($script, '/');
    return $base . '/' . ltrim($path, '/');
}

// Autoload core and controllers
spl_autoload_register(function (string $class): void {
    $dirs = [
        BASE_PATH . '/core/',
        BASE_PATH . '/app/controllers/',
        BASE_PATH . '/app/models/',
    ];
    foreach ($dirs as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once BASE_PATH . '/config/db.php';
require_once BASE_PATH . '/app/views/layouts/icons.php';

if (session_status() === PHP_SESSION_NONE) session_start();

Router::dispatch();
