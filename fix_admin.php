<?php
require_once 'includes/config.php';

// Generate correct password hash for 'admin123'
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

// Update admin password
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
$result = $stmt->execute([$hash]);

if ($result) {
    echo "<h2>✓ Admin password fixed!</h2>";
    echo "<p>Username: <strong>admin</strong></p>";
    echo "<p>Password: <strong>admin123</strong></p>";
    echo "<p><a href='customer/login.php'>Go to Login Page</a></p>";
} else {
    echo "<h2>✗ Failed to update password</h2>";
}

// Verify it works
$stmt = $pdo->prepare("SELECT password FROM users WHERE username = 'admin'");
$stmt->execute();
$stored_hash = $stmt->fetchColumn();

if (password_verify($password, $stored_hash)) {
    echo "<p style='color: green;'>✓ Password verification successful</p>";
} else {
    echo "<p style='color: red;'>✗ Password verification failed</p>";
}
?>
