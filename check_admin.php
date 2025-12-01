<?php
require_once 'includes/config.php';

echo "<h2>Checking Admin User</h2>";

// Check if admin exists
$stmt = $pdo->prepare("SELECT id, username, email, role, is_active FROM users WHERE username = 'admin'");
$stmt->execute();
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if ($admin) {
    echo "<p>✓ Admin user found:</p>";
    echo "<pre>";
    print_r($admin);
    echo "</pre>";
    
    // Test password
    $stmt = $pdo->prepare("SELECT password FROM users WHERE username = 'admin'");
    $stmt->execute();
    $hash = $stmt->fetchColumn();
    
    echo "<h3>Password Test:</h3>";
    $test_password = 'admin123';
    if (password_verify($test_password, $hash)) {
        echo "<p style='color: green;'>✓ Password 'admin123' is CORRECT</p>";
    } else {
        echo "<p style='color: red;'>✗ Password 'admin123' does NOT match</p>";
        echo "<p>Hash in database: " . htmlspecialchars($hash) . "</p>";
        
        // Generate new hash
        $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
        echo "<p>New hash for 'admin123': " . htmlspecialchars($new_hash) . "</p>";
        echo "<p>To fix, run this SQL:</p>";
        echo "<code>UPDATE users SET password = '" . $new_hash . "' WHERE username = 'admin';</code>";
    }
} else {
    echo "<p style='color: red;'>✗ Admin user NOT found in database</p>";
    echo "<p>You need to create the admin user. Run the database.sql file.</p>";
}

// List all users
echo "<h3>All Users:</h3>";
$stmt = $pdo->query("SELECT id, username, email, role, is_active FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>";
print_r($users);
echo "</pre>";
?>
