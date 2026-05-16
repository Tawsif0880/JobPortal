<?php
/**
 * One-time setup: seeds the admin user.
 * Visit http://localhost/job-portal/setup.php once, then DELETE this file.
 */

require_once __DIR__ . '/config/db.php';

$conn = db();

$name  = 'Admin';
$email = 'admin@jobportal.com';
$pass  = 'admin123';
$hash  = password_hash($pass, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO users (name, email, password_hash, role, is_active, is_verified)
     VALUES (?, ?, ?, 'admin', 1, 1)
     ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)"
);
$stmt->bind_param('sss', $name, $email, $hash);
$stmt->execute();

echo '<pre>';
echo "Admin seeded.\n";
echo "Email:    admin@jobportal.com\n";
echo "Password: admin123\n";
echo "\nDelete this file after use!";
echo '</pre>';
