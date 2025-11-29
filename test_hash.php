<?php
$hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
$passwords = ['password', 'admin123', 'manager123', 'staff123', 'customer123'];

echo "Testing which password matches the hash:\n";
foreach ($passwords as $pwd) {
  echo $pwd . ': ' . (password_verify($pwd, $hash) ? 'MATCH' : 'NO') . "\n";
}
?>
