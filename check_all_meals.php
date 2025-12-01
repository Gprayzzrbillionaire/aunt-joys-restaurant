<?php
require_once 'includes/config.php';

echo "<h2>All meals in database:</h2>";

// Get all meals including inactive ones
$stmt = $pdo->query("SELECT id, name, image_url, is_available, created_at FROM meals ORDER BY id");
$meals = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' style='border-collapse: collapse;'>";
echo "<tr><th>ID</th><th>Name</th><th>Image URL</th><th>Available</th><th>Created</th><th>Image Test</th></tr>";

foreach($meals as $meal) {
    echo "<tr>";
    echo "<td>" . $meal['id'] . "</td>";
    echo "<td>" . $meal['name'] . "</td>";
    echo "<td>" . $meal['image_url'] . "</td>";
    echo "<td>" . ($meal['is_available'] ? 'Yes' : 'No') . "</td>";
    echo "<td>" . $meal['created_at'] . "</td>";
    echo "<td>";
    if ($meal['image_url']) {
        echo "<img src='" . $meal['image_url'] . "' style='width: 50px; height: 50px; object-fit: cover;' onerror='this.style.border=\"2px solid red\";'>";
    } else {
        echo "No image";
    }
    echo "</td>";
    echo "</tr>";
}
echo "</table>";
?>