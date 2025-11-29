<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

$samples = [
    ['user' => 'admin', 'pwd' => 'admin123'],
    ['user' => 'manager', 'pwd' => 'manager123'],
    ['user' => 'staff', 'pwd' => 'staff123'],
    ['user' => 'customer1', 'pwd' => 'customer123'],
];

foreach ($samples as $s) {
    // Clear session
    if (session_status() == PHP_SESSION_ACTIVE) {
        session_unset();
    }

    $res = $auth->login($s['user'], $s['pwd']);
    echo "Trying login: {$s['user']} / {$s['pwd']} => ";
    if ($res) {
        echo "SUCCESS (role=" . ($_SESSION['role'] ?? 'none') . ")\n";
    } else {
        echo "FAIL\n";
    }
}

?>