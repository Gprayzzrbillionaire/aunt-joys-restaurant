<?php
require_once __DIR__ . '/includes/config.php';

try {
    $stmt = $pdo->query("SELECT id, username, email, role, password, is_active, created_at FROM users ORDER BY id");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Users in DB:\n\n";
    foreach ($rows as $r) {
        echo sprintf("id=%d | username=%s | email=%s | role=%s | is_active=%s | created_at=%s\npassword_hash=%s\n\n",
            $r['id'], $r['username'], $r['email'], $r['role'], $r['is_active'], $r['created_at'], $r['password']);
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

?>