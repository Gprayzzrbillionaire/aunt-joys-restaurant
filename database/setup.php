<?php
require_once '../includes/config.php';

try {
    // Read and execute the SQL file
    $sql = file_get_contents('create_site_content_table.sql');
    $pdo->exec($sql);
    echo "Database table created successfully!";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>