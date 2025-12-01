<?php
require_once 'includes/config.php';

try {
    // Create site_content table
    $sql = "CREATE TABLE IF NOT EXISTS site_content (
        id INT AUTO_INCREMENT PRIMARY KEY,
        section VARCHAR(50) NOT NULL,
        content_key VARCHAR(100) NOT NULL,
        content_value TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_content (section, content_key)
    )";
    
    $pdo->exec($sql);
    echo "✓ site_content table created successfully<br>";
    
    // Insert default content
    $defaults = [
        ['hero', 'title', 'Mzuzu\'s Favorite Cuisine'],
        ['hero', 'subtitle', 'Fresh from the Malawian heartland, our handcrafted dishes bring you authentic flavor in every bite'],
        ['hero', 'button_text', 'Order Now'],
        ['hero', 'secondary_button_text', 'View Our Menu'],
        ['about', 'title', 'Our Story'],
        ['about', 'text1', 'Founded in 2012, Aunt Joy\'s Restaurant brings authentic Malawian flavors to your table. Our recipes have been passed down through generations, preserving the traditional tastes of local cuisine.'],
        ['about', 'text2', 'We source our ingredients from local farmers to ensure the highest quality in every dish we serve while supporting our community.'],
        ['features', 'hero_section', '1'],
        ['features', 'about_section', '1'],
        ['features', 'online_ordering', '1'],
        ['features', 'delivery_info', '1']
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO site_content (section, content_key, content_value) VALUES (?, ?, ?)");
    
    foreach ($defaults as $default) {
        $stmt->execute($default);
    }
    
    echo "✓ Default content inserted successfully<br>";
    echo "<br><strong>Setup completed!</strong><br>";
    echo "You can now access the <a href='admin/homepage_manager.php'>Homepage Manager</a> to edit content.";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>