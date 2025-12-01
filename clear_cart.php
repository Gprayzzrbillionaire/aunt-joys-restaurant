<?php
session_start();
$_SESSION['cart'] = [];
echo "Cart cleared! <a href='index.php'>Go back</a>";
?>