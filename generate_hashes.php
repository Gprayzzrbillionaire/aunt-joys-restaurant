<?php
$passwords = [
    'admin123' => 'admin',
    'manager123' => 'manager',
    'staff123' => 'staff',
    'customer123' => 'customer1'
];

foreach ($passwords as $pwd => $user) {
    $hash = password_hash($pwd, PASSWORD_DEFAULT);
    echo "$user: $hash\n";
}
?>
