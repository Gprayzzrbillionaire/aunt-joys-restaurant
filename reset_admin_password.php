<?php
require_once 'includes/config.php';

$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE users SET password = ?, is_active = 1 WHERE username = 'admin'");
$stmt->execute([$hash]);

echo "Admin password reset. Login with username: admin, password: admin123";
?>
