<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
$auth->requireRole(['admin']);

// Create tables if not exists
$pdo->exec("CREATE TABLE IF NOT EXISTS site_content (
    id INT PRIMARY KEY AUTO_INCREMENT,
    section VARCHAR(50) NOT NULL,
    content_key VARCHAR(100) NOT NULL,
    content_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_section_key (section, content_key)
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS site_content_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    section VARCHAR(50) NOT NULL,
    content_key VARCHAR(100) NOT NULL,
    old_value TEXT,
    new_value TEXT,
    changed_by INT,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_section_key (section, content_key)
)");

// Initialize default content
$defaults = [
    ['hero', 'title', "Mzuzu's Favorite Cuisine"],
    ['hero', 'subtitle', 'Fresh from the Malawian heartland, our handcrafted dishes bring you authentic flavor in every bite'],
    ['about', 'title', 'Our Story'],
    ['about', 'text1', 'Founded in 2012, Aunt Joy\'s Restaurant brings authentic Malawian flavors to your table. Our recipes have been passed down through generations, preserving the traditional tastes of local cuisine.'],
    ['about', 'text2', 'We source our ingredients from local farmers to ensure the highest quality in every dish we serve while supporting our community.'],
    ['contact', 'address', '123 Mzuzu Road, Mzuzu, Malawi'],
    ['contact', 'phone', '+265 123 4567'],
    ['contact', 'email', 'info@auntjoys.com'],
    ['hours', 'mon_thu', '10:00 AM - 10:00 PM'],
    ['hours', 'fri_sat', '10:00 AM - 11:00 PM'],
    ['hours', 'sunday', '12:00 PM - 9:00 PM'],
    ['testimonial', 'text', 'The best Malawian food I\'ve had in Mzuzu! The nsima was perfectly cooked and the flavors were incredible. We\'ll definitely be ordering again!'],
    ['testimonial', 'author', 'Sarah Banda'],
    ['testimonial', 'role', 'Regular Customer']
];

foreach ($defaults as $d) {
    $pdo->prepare("INSERT IGNORE INTO site_content (section, content_key, content_value) VALUES (?, ?, ?)")
        ->execute($d);
}

// Handle restore
if (isset($_GET['restore'])) {
    $history = $pdo->prepare("SELECT * FROM site_content_history WHERE id = ?");
    $history->execute([$_GET['restore']]);
    $record = $history->fetch(PDO::FETCH_ASSOC);
    
    if ($record) {
        $pdo->prepare("UPDATE site_content SET content_value = ? WHERE section = ? AND content_key = ?")
            ->execute([$record['old_value'], $record['section'], $record['content_key']]);
    }
    header('Location: site_content.php?restored=1');
    exit;
}

// Handle updates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST as $key => $value) {
        if (strpos($key, '_') !== false) {
            list($section, $content_key) = explode('_', $key, 2);
            
            // Get old value
            $old = $pdo->prepare("SELECT content_value FROM site_content WHERE section = ? AND content_key = ?");
            $old->execute([$section, $content_key]);
            $old_value = $old->fetchColumn();
            
            // Save to history if changed
            if ($old_value !== $value) {
                $pdo->prepare("INSERT INTO site_content_history (section, content_key, old_value, new_value, changed_by) VALUES (?, ?, ?, ?, ?)")
                    ->execute([$section, $content_key, $old_value, $value, $_SESSION['user_id']]);
            }
            
            // Update content
            $pdo->prepare("UPDATE site_content SET content_value = ? WHERE section = ? AND content_key = ?")
                ->execute([$value, $section, $content_key]);
        }
    }
    header('Location: site_content.php?success=1');
    exit;
}

// Get all content
$content = [];
$stmt = $pdo->query("SELECT * FROM site_content ORDER BY section, content_key");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $content[$row['section'] . '_' . $row['content_key']] = $row['content_value'];
}

// Get recent history
$history = $pdo->query("SELECT h.*, u.full_name FROM site_content_history h LEFT JOIN users u ON h.changed_by = u.id ORDER BY h.changed_at DESC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Content Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header id="header">
        <div class="container header-container">
            <a href="../index.php" class="logo">
                <i class="fas fa-utensils"></i>
                Aunt Joy's<span>Restaurant</span>
            </a>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="site_content.php" class="active">Site Content</a></li>
                    <li><a href="meals.php">Meals</a></li>
                    <li><a href="order.php">Orders</a></li>
                    <li><a href="../includes/logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="featured-menu">
        <div class="container">
            <h1>Site Content Management</h1>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">Content updated successfully!</div>
            <?php endif; ?>
            <?php if (isset($_GET['restored'])): ?>
                <div class="alert alert-success">Content restored successfully!</div>
            <?php endif; ?>
            
            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 30px;">
                <h2><i class="fas fa-history"></i> Recent Changes</h2>
                <?php if (empty($history)): ?>
                    <p style="color: #666;">No changes yet.</p>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Section</th>
                                <th>Field</th>
                                <th>Old Value</th>
                                <th>Changed By</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($history as $h): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($h['section']); ?></td>
                                <td><?php echo htmlspecialchars($h['content_key']); ?></td>
                                <td style="max-width: 300px; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars(substr($h['old_value'], 0, 50)) . (strlen($h['old_value']) > 50 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars($h['full_name'] ?? 'Unknown'); ?></td>
                                <td><?php echo date('M j, Y g:i A', strtotime($h['changed_at'])); ?></td>
                                <td>
                                    <a href="?restore=<?php echo $h['id']; ?>" class="btn" style="padding: 5px 10px; background: #28a745;" onclick="return confirm('Restore this version?')">
                                        <i class="fas fa-undo"></i> Restore
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <form method="POST" style="max-width: 1000px;">
                <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 30px;">
                    <h2>Hero Section</h2>
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="hero_title" class="form-control" value="<?php echo htmlspecialchars($content['hero_title'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Subtitle</label>
                        <textarea name="hero_subtitle" class="form-control" rows="2" required><?php echo htmlspecialchars($content['hero_subtitle'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 30px;">
                    <h2>About Section</h2>
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="about_title" class="form-control" value="<?php echo htmlspecialchars($content['about_title'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Paragraph 1</label>
                        <textarea name="about_text1" class="form-control" rows="3" required><?php echo htmlspecialchars($content['about_text1'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Paragraph 2</label>
                        <textarea name="about_text2" class="form-control" rows="3" required><?php echo htmlspecialchars($content['about_text2'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 30px;">
                    <h2>Contact Information</h2>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="contact_address" class="form-control" value="<?php echo htmlspecialchars($content['contact_address'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="contact_phone" class="form-control" value="<?php echo htmlspecialchars($content['contact_phone'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($content['contact_email'] ?? ''); ?>" required>
                    </div>
                </div>

                <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 30px;">
                    <h2>Opening Hours</h2>
                    <div class="form-group">
                        <label>Monday - Thursday</label>
                        <input type="text" name="hours_mon_thu" class="form-control" value="<?php echo htmlspecialchars($content['hours_mon_thu'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Friday - Saturday</label>
                        <input type="text" name="hours_fri_sat" class="form-control" value="<?php echo htmlspecialchars($content['hours_fri_sat'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Sunday</label>
                        <input type="text" name="hours_sunday" class="form-control" value="<?php echo htmlspecialchars($content['hours_sunday'] ?? ''); ?>" required>
                    </div>
                </div>

                <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 30px;">
                    <h2>Testimonial</h2>
                    <div class="form-group">
                        <label>Testimonial Text</label>
                        <textarea name="testimonial_text" class="form-control" rows="3" required><?php echo htmlspecialchars($content['testimonial_text'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Author Name</label>
                        <input type="text" name="testimonial_author" class="form-control" value="<?php echo htmlspecialchars($content['testimonial_author'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Author Role</label>
                        <input type="text" name="testimonial_role" class="form-control" value="<?php echo htmlspecialchars($content['testimonial_role'] ?? ''); ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn" style="width: 100%; padding: 15px;">
                    <i class="fas fa-save"></i> Save All Changes
                </button>
            </form>
        </div>
    </section>
</body>
</html>
