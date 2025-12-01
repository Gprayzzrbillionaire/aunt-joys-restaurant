<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../includes/content_helper.php';

if (!$auth->isLoggedIn() || $auth->getUserRole() !== 'admin') {
    header('Location: ../customer/login.php');
    exit;
}

// Handle form submissions
if ($_POST) {
    try {
        if (isset($_POST['update_content'])) {
            foreach ($_POST['content'] as $section => $items) {
                foreach ($items as $key => $value) {
                    $stmt = $pdo->prepare("INSERT INTO site_content (section, content_key, content_value) VALUES (?, ?, ?) 
                                         ON DUPLICATE KEY UPDATE content_value = VALUES(content_value)");
                    $stmt->execute([$section, $key, $value]);
                }
            }
            $success = "Content updated successfully!";
        }
        
        if (isset($_POST['update_features'])) {
            // Define all possible features
            $all_features = ['hero_section', 'about_section', 'online_ordering', 'delivery_info'];
            
            // Update each feature (checked = 1, unchecked = 0)
            foreach ($all_features as $feature) {
                $value = isset($_POST['features'][$feature]) ? '1' : '0';
                $stmt = $pdo->prepare("INSERT INTO site_content (section, content_key, content_value) VALUES ('features', ?, ?) 
                                     ON DUPLICATE KEY UPDATE content_value = VALUES(content_value)");
                $stmt->execute([$feature, $value]);
            }
            $success = "Features updated successfully!";
        }
    } catch (Exception $e) {
        $error = "Error updating content: " . $e->getMessage();
    }
}

// Get current content
$hero_content = getPageContent('hero');
$about_content = getPageContent('about');
$features_content = getPageContent('features');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage Manager - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .content-section { background: white; margin: 20px 0; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        .form-group textarea { height: 100px; resize: vertical; }
        .btn-primary { background: #e63946; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-primary:hover { background: #d32f2f; }
        .feature-toggle { display: flex; align-items: center; gap: 10px; margin: 10px 0; }
        .toggle-switch { position: relative; width: 50px; height: 25px; }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 25px; }
        .slider:before { position: absolute; content: ""; height: 17px; width: 17px; left: 4px; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; }
        input:checked + .slider { background-color: #e63946; }
        input:checked + .slider:before { transform: translateX(25px); }
        .alert { padding: 15px; margin: 20px 0; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .tabs { display: flex; border-bottom: 2px solid #e63946; margin-bottom: 20px; }
        .tab { padding: 10px 20px; cursor: pointer; border: none; background: none; }
        .tab.active { background: #e63946; color: white; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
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
                    <li><a href="homepage_manager.php" class="active">Homepage</a></li>
                    <li><a href="../index.php">View Site</a></li>
                    <li><a href="../includes/logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <h1><i class="fas fa-home"></i> Homepage Content Manager</h1>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="tabs">
            <button class="tab active" onclick="showTab('hero')">Hero Section</button>
            <button class="tab" onclick="showTab('about')">About Section</button>
            <button class="tab" onclick="showTab('features')">Features</button>
        </div>

        <!-- Hero Section Tab -->
        <div id="hero" class="tab-content active">
            <div class="content-section">
                <h2><i class="fas fa-star"></i> Hero Section Content</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Main Title</label>
                        <input type="text" name="content[hero][title]" value="<?php echo htmlspecialchars($hero_content['title'] ?? "Mzuzu's Favorite Cuisine"); ?>">
                    </div>
                    <div class="form-group">
                        <label>Subtitle</label>
                        <textarea name="content[hero][subtitle]"><?php echo htmlspecialchars($hero_content['subtitle'] ?? 'Fresh from the Malawian heartland, our handcrafted dishes bring you authentic flavor in every bite'); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Primary Button Text</label>
                        <input type="text" name="content[hero][button_text]" value="<?php echo htmlspecialchars($hero_content['button_text'] ?? 'Order Now'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Secondary Button Text</label>
                        <input type="text" name="content[hero][secondary_button_text]" value="<?php echo htmlspecialchars($hero_content['secondary_button_text'] ?? 'View Our Menu'); ?>">
                    </div>
                    <button type="submit" name="update_content" class="btn-primary">
                        <i class="fas fa-save"></i> Update Hero Section
                    </button>
                </form>
            </div>
        </div>

        <!-- About Section Tab -->
        <div id="about" class="tab-content">
            <div class="content-section">
                <h2><i class="fas fa-info-circle"></i> About Section Content</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Section Title</label>
                        <input type="text" name="content[about][title]" value="<?php echo htmlspecialchars($about_content['title'] ?? 'Our Story'); ?>">
                    </div>
                    <div class="form-group">
                        <label>First Paragraph</label>
                        <textarea name="content[about][text1]"><?php echo htmlspecialchars($about_content['text1'] ?? 'Founded in 2012, Aunt Joy\'s Restaurant brings authentic Malawian flavors to your table. Our recipes have been passed down through generations, preserving the traditional tastes of local cuisine.'); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Second Paragraph</label>
                        <textarea name="content[about][text2]"><?php echo htmlspecialchars($about_content['text2'] ?? 'We source our ingredients from local farmers to ensure the highest quality in every dish we serve while supporting our community.'); ?></textarea>
                    </div>
                    <button type="submit" name="update_content" class="btn-primary">
                        <i class="fas fa-save"></i> Update About Section
                    </button>
                </form>
            </div>
        </div>

        <!-- Features Tab -->
        <div id="features" class="tab-content">
            <div class="content-section">
                <h2><i class="fas fa-toggle-on"></i> Feature Controls</h2>
                <form method="POST">
                    <div class="feature-toggle">
                        <label class="toggle-switch">
                            <input type="checkbox" name="features[hero_section]" value="1" <?php echo isFeatureEnabled('hero_section') ? 'checked' : ''; ?>>
                            <span class="slider"></span>
                        </label>
                        <span>Show Hero Section</span>
                    </div>
                    
                    <div class="feature-toggle">
                        <label class="toggle-switch">
                            <input type="checkbox" name="features[about_section]" value="1" <?php echo isFeatureEnabled('about_section') ? 'checked' : ''; ?>>
                            <span class="slider"></span>
                        </label>
                        <span>Show About Section</span>
                    </div>
                    
                    <div class="feature-toggle">
                        <label class="toggle-switch">
                            <input type="checkbox" name="features[online_ordering]" value="1" <?php echo isFeatureEnabled('online_ordering') ? 'checked' : ''; ?>>
                            <span class="slider"></span>
                        </label>
                        <span>Enable Online Ordering</span>
                    </div>
                    
                    <div class="feature-toggle">
                        <label class="toggle-switch">
                            <input type="checkbox" name="features[delivery_info]" value="1" <?php echo isFeatureEnabled('delivery_info') ? 'checked' : ''; ?>>
                            <span class="slider"></span>
                        </label>
                        <span>Show Delivery Information</span>
                    </div>
                    
                    <button type="submit" name="update_features" class="btn-primary">
                        <i class="fas fa-save"></i> Update Features
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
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
    </script>
</body>
</html>