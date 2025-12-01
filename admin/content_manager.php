<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Handle form submissions
if ($_POST) {
    if (isset($_POST['update_content'])) {
        $stmt = $pdo->prepare("UPDATE site_content SET content_value = ? WHERE id = ?");
        foreach ($_POST['content'] as $id => $content) {
            $stmt->execute([$content, $id]);
        }
        $success = "Content updated successfully!";
    }
    
    if (isset($_POST['add_content'])) {
        $stmt = $pdo->prepare("INSERT INTO site_content (section, content_key, content_value) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE content_value = ?");
        $stmt->execute([$_POST['section'], $_POST['key_name'], $_POST['new_content'], $_POST['new_content']]);
        $success = "Content saved successfully!";
    }
    
    if (isset($_POST['delete_content'])) {
        $stmt = $pdo->prepare("DELETE FROM site_content WHERE id = ?");
        $stmt->execute([$_POST['content_id']]);
        $success = "Content deleted successfully!";
    }
}

// Get all content
$content = $pdo->query("SELECT * FROM site_content ORDER BY section, content_key")->fetchAll(PDO::FETCH_ASSOC);
$sections = array_unique(array_column($content, 'section'));

// Predefined sections for better organization
$predefined_sections = [
    'hero' => 'Hero Section',
    'about' => 'About Section', 
    'contact' => 'Contact Information',
    'hours' => 'Opening Hours',
    'testimonial' => 'Testimonials',
    'social' => 'Social Media',
    'footer' => 'Footer Content',
    'menu' => 'Menu Page',
    'general' => 'General Settings'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Content Manager - Aunt Joy's Restaurant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .tabs { display: flex; background: white; border-radius: 10px; margin-bottom: 20px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .tab { padding: 15px 25px; cursor: pointer; border: none; background: #f8f9fa; color: #666; transition: all 0.3s; }
        .tab.active { background: #d4af37; color: white; }
        .tab:hover { background: #e9ecef; }
        .tab.active:hover { background: #d4af37; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .content-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .content-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr 2fr auto; gap: 15px; align-items: end; margin-bottom: 15px; }
        .delete-btn { background: #dc3545; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer; }
        .delete-btn:hover { background: #c82333; }
    </style>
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
                    <li><a href="content_manager.php" class="active">Content Manager</a></li>
                    <li><a href="order.php">Orders</a></li>
                    <li><a href="../includes/logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="featured-menu">
        <div class="container">
            <h1>Content Manager</h1>
            <p style="color: #666; margin-bottom: 30px;">Manage all website content and features.</p>
            
            <?php if (isset($success)): ?>
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <!-- Tabs -->
            <div class="tabs">
                <button class="tab active" onclick="showTab('content')">Website Content</button>
                <button class="tab" onclick="showTab('add')">Add New Content</button>
                <button class="tab" onclick="showTab('quick')">Quick Settings</button>
            </div>

            <!-- Content Tab -->
            <div id="content" class="tab-content active">
                <form method="POST">
                    <?php foreach ($predefined_sections as $section_key => $section_name): ?>
                        <?php $section_content = array_filter($content, function($item) use ($section_key) { return $item['section'] === $section_key; }); ?>
                        <?php if (!empty($section_content)): ?>
                            <div class="content-card">
                                <h3 style="color: #d4af37; margin-bottom: 20px;">
                                    <i class="fas fa-edit"></i> <?php echo $section_name; ?>
                                </h3>
                                
                                <?php foreach ($section_content as $item): ?>
                                    <div style="display: flex; gap: 15px; align-items: start; margin-bottom: 15px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                                        <div style="flex: 1;">
                                            <label style="font-weight: bold; color: #333; display: block; margin-bottom: 5px;">
                                                <?php echo ucfirst(str_replace('_', ' ', $item['content_key'])); ?>
                                            </label>
                                            <?php if (strlen($item['content_value']) > 100): ?>
                                                <textarea name="content[<?php echo $item['id']; ?>]" class="form-control" rows="3" style="width: 100%;"><?php echo htmlspecialchars($item['content_value']); ?></textarea>
                                            <?php else: ?>
                                                <input type="text" name="content[<?php echo $item['id']; ?>]" class="form-control" value="<?php echo htmlspecialchars($item['content_value']); ?>" style="width: 100%;">
                                            <?php endif; ?>
                                        </div>
                                        <button type="button" class="delete-btn" title="Delete" onclick="deleteContent(<?php echo $item['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    
                    <div style="text-align: center; margin-top: 30px;">
                        <button type="submit" name="update_content" class="btn" style="padding: 15px 40px; font-size: 16px;">
                            <i class="fas fa-save"></i> Save All Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Add New Content Tab -->
            <div id="add" class="tab-content">
                <div class="content-card">
                    <h3><i class="fas fa-plus"></i> Add New Content</h3>
                    <form method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Section</label>
                                <select name="section" class="form-control" required>
                                    <option value="">Select Section</option>
                                    <?php foreach ($predefined_sections as $key => $name): ?>
                                        <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
                                    <?php endforeach; ?>
                                    <option value="custom">Custom Section</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Key Name</label>
                                <input type="text" name="key_name" class="form-control" placeholder="e.g., title, description" required>
                            </div>
                            <div class="form-group">
                                <label>Content</label>
                                <textarea name="new_content" class="form-control" rows="3" placeholder="Enter content..." required></textarea>
                            </div>
                            <button type="submit" name="add_content" class="btn">Add</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Quick Settings Tab -->
            <div id="quick" class="tab-content">
                <div class="content-grid">
                    <div class="content-card">
                        <h3><i class="fas fa-cog"></i> Restaurant Info</h3>
                        <form method="POST">
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label>Restaurant Name</label>
                                <input type="text" name="section" value="general" hidden>
                                <input type="text" name="key_name" value="restaurant_name" hidden>
                                <input type="text" name="new_content" class="form-control" placeholder="Aunt Joy's Restaurant">
                            </div>
                            <button type="submit" name="add_content" class="btn">Save</button>
                        </form>
                    </div>
                    
                    <div class="content-card">
                        <h3><i class="fas fa-share-alt"></i> Social Media</h3>
                        <form method="POST">
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label>Facebook URL</label>
                                <input type="text" name="section" value="social" hidden>
                                <input type="text" name="key_name" value="facebook" hidden>
                                <input type="url" name="new_content" class="form-control" placeholder="https://facebook.com/auntjoys">
                            </div>
                            <button type="submit" name="add_content" class="btn">Add</button>
                        </form>
                        
                        <form method="POST" style="margin-top: 15px;">
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label>Instagram URL</label>
                                <input type="text" name="section" value="social" hidden>
                                <input type="text" name="key_name" value="instagram" hidden>
                                <input type="url" name="new_content" class="form-control" placeholder="https://instagram.com/auntjoys">
                            </div>
                            <button type="submit" name="add_content" class="btn">Add</button>
                        </form>
                    </div>
                </div>
                
                <div class="content-card" style="margin-top: 20px;">
                    <h3><i class="fas fa-palette"></i> Common Content Templates</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                        <button type="button" class="btn btn-outline" onclick="addTemplate('hero', 'announcement', 'Special offer: 20% off all orders this week!')">
                            Add Hero Announcement
                        </button>
                        <button type="button" class="btn btn-outline" onclick="addTemplate('about', 'mission', 'Our mission is to serve authentic Malawian cuisine with love and tradition.')">
                            Add Mission Statement
                        </button>
                        <button type="button" class="btn btn-outline" onclick="addTemplate('contact', 'whatsapp', '+265 123 456 789')">
                            Add WhatsApp Number
                        </button>
                        <button type="button" class="btn btn-outline" onclick="addTemplate('menu', 'special_note', 'All meals are prepared fresh daily with local ingredients.')">
                            Add Menu Note
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked tab
            event.target.classList.add('active');
        }
        
        function addTemplate(section, key, content) {
            // Create a form and submit it
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <input type="hidden" name="section" value="${section}">
                <input type="hidden" name="key_name" value="${key}">
                <input type="hidden" name="new_content" value="${content}">
                <input type="hidden" name="add_content" value="1">
            `;
            document.body.appendChild(form);
            form.submit();
        }
        
        function deleteContent(contentId) {
            if (confirm('Delete this content item?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="content_id" value="${contentId}">
                    <input type="hidden" name="delete_content" value="1">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>