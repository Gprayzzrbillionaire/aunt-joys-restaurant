<?php
require_once 'includes/config.php';

$users = [
    ['username' => 'admin', 'password' => 'admin123'],
    ['username' => 'manager', 'password' => 'manager123'],
    ['username' => 'staff', 'password' => 'staff123'],
    ['username' => 'customer1', 'password' => 'customer123']
];

foreach ($users as $user) {
    $hash = password_hash($user['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ?, is_active = 1 WHERE username = ?");
    $stmt->execute([$hash, $user['username']]);
    echo "Reset {$user['username']} - password: {$user['password']}<br>";
}

echo "<br>All passwords reset successfully!";
?>
