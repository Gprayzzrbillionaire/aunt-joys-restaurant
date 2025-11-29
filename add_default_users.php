<?php
require_once __DIR__ . '/includes/config.php';

$defaults = [
    ['username' => 'admin', 'email' => 'admin@auntjoys.com', 'password' => '$2y$10$2hl4vlXneN..51h470Yv/.xXlEBAGYB1hA.RHY8qhuTI0k.x73b8G', 'full_name' => 'System Administrator', 'role' => 'admin'],
    ['username' => 'manager', 'email' => 'manager@auntjoys.com', 'password' => '$2y$10$fEsnM8.nWtqIWfQ9YBT9auwj9JDoEmn4LZTQSmf6XtEWVeLcd0uTq', 'full_name' => 'Restaurant Manager', 'phone' => '+265 987 6543', 'address' => "Manager Office, Aunt Joy's Restaurant", 'role' => 'manager'],
    ['username' => 'staff', 'email' => 'staff@auntjoys.com', 'password' => '$2y$10$m0WmGrA8zxHRX5SR4RIZEOkpSfC/ZbTwMNFuvmIzUpfSpIDkvz4ia', 'full_name' => 'Kitchen Staff', 'phone' => '+265 123 4567', 'address' => "Kitchen Area, Aunt Joy's Restaurant", 'role' => 'staff'],
    ['username' => 'customer1', 'email' => 'customer1@example.com', 'password' => '$2y$10$V9j.bTY6D6IKmygl4Vj75eeVgQIGbBBPiOWMr.r67R1AKVRsMpF/C', 'full_name' => 'John Customer', 'phone' => '+265 111 2233', 'address' => '123 Customer Street, Mzuzu', 'role' => 'customer']
];

foreach ($defaults as $u) {
    // Check if username or email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$u['username'], $u['email']]);
    if ($stmt->rowCount() > 0) {
        echo "User {$u['username']} already exists, skipping.\n";
        continue;
    }

    $fields = ['username','email','password','full_name','role'];
    $placeholders = ['?','?','?','?','?'];
    $values = [$u['username'],$u['email'],$u['password'],$u['full_name'],$u['role']];

    // optional fields
    if (isset($u['phone'])) { $fields[] = 'phone'; $placeholders[] = '?'; $values[] = $u['phone']; }
    if (isset($u['address'])) { $fields[] = 'address'; $placeholders[] = '?'; $values[] = $u['address']; }

    $sql = "INSERT INTO users (" . implode(',', $fields) . ") VALUES (" . implode(',', $placeholders) . ")";
    $ins = $pdo->prepare($sql);
    if ($ins->execute($values)) {
        echo "Inserted user {$u['username']}.\n";
    } else {
        echo "Failed to insert {$u['username']}.\n";
    }
}

?>