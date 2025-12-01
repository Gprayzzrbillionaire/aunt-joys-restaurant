<?php
require_once 'includes/config.php';

echo "<h2>Debug: Checking meal images</h2>";

// Get all meals
$stmt = $pdo->query("SELECT id, name, image_url FROM meals WHERE is_available = 1");
$meals = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>Meals in database:</h3>";
foreach($meals as $meal) {
    echo "<div style='border: 1px solid #ccc; margin: 10px; padding: 10px;'>";
    echo "<strong>ID:</strong> " . $meal['id'] . "<br>";
    echo "<strong>Name:</strong> " . $meal['name'] . "<br>";
    echo "<strong>Image URL:</strong> " . $meal['image_url'] . "<br>";
    
    // Check if it's a local file
    if (strpos($meal['image_url'], 'uploads/') === 0) {
        $full_path = __DIR__ . '/' . $meal['image_url'];
        echo "<strong>Full path:</strong> " . $full_path . "<br>";
        echo "<strong>File exists:</strong> " . (file_exists($full_path) ? 'YES' : 'NO') . "<br>";
        if (file_exists($full_path)) {
            echo "<strong>File size:</strong> " . filesize($full_path) . " bytes<br>";
        }
    }
    
    echo "<strong>Image preview:</strong><br>";
    echo "<img src='" . $meal['image_url'] . "' alt='" . $meal['name'] . "' style='max-width: 200px; max-height: 150px;' onerror='this.style.border=\"2px solid red\"; this.alt=\"IMAGE FAILED TO LOAD\";'>";
    echo "</div>";
}

echo "<h3>Upload directory contents:</h3>";
$upload_dir = __DIR__ . '/uploads/meals/';
if (is_dir($upload_dir)) {
    $files = scandir($upload_dir);
    foreach($files as $file) {
        if ($file != '.' && $file != '..') {
            echo $file . "<br>";
        }
    }
} else {
    echo "Upload directory does not exist!";
}
?>