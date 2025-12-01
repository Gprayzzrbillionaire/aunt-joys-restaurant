<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Handle form submissions
if ($_POST) {
    if (isset($_POST['update_homepage'])) {
        foreach ($_POST['homepage'] as $key => $value) {
            $stmt = $pdo->prepare("INSERT INTO site_content (section, content_key, content_value) VALUES ('homepage', ?, ?) ON DUPLICATE KEY UPDATE content_value = ?");
            $stmt->execute([$key, $value, $value]);
        }
        $success = "Homepage settings updated successfully!";
    }
    
    if (isset($_POST['update_features'])) {
        foreach ($_POST['features'] as $key => $value) {
            $stmt = $pdo->prepare("INSERT INTO site_content (section, content_key, content_value) VALUES ('features', ?, ?) ON DUPLICATE KEY UPDATE content_value = ?");
            $stmt->execute([$key, $value, $value]);
        }
        $success = "Features updated successfully!";
    }
    
    if (isset($_POST['update_social'])) {
        foreach ($_POST['social'] as $key => $value) {
            $stmt = $pdo->prepare("INSERT INTO site_content (section, content_key, content_value) VALUES ('social', ?, ?) ON DUPLICATE KEY UPDATE content_value = ?");
            $stmt->execute([$key, $value, $value]);
        }
        $success = "Social media links updated successfully!";
    }
    
    if (isset($_POST['toggle_feature'])) {
        $feature = $_POST['feature_name'];
        $status = $_POST['feature_status'] == '1' ? '0' : '1';
        $stmt = $pdo->prepare("INSERT INTO site_content (section, content_key, content_value) VALUES ('feature_toggles', ?, ?) ON DUPLICATE KEY UPDATE content_value = ?");
        $stmt->execute([$feature, $status, $status]);
        $success = "Feature toggle updated successfully!";
    }
}

// Get current settings
function getSetting($section, $key, $default = '') {
    global $pdo;
    $stmt = $pdo->prepare("SELECT content_value FROM site_content WHERE section = ? AND content_key = ?");
    $stmt->execute([$section, $key]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['content_value'] : $default;
}

// Get all settings for a section
function getSectionSettings($section) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT content_key, content_value FROM site_content WHERE section = ?");
    $stmt->execute([$section]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $settings = [];
    foreach ($results as $row) {
        $settings[$row['content_key']] = $row['content_value'];
    }
    return $settings;
}

$homepage_settings = getSectionSettings('homepage');
$feature_settings = getSectionSettings('features');
$social_settings = getSectionSettings('social');
$feature_toggles = getSectionSettings('feature_toggles');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Settings - Aunt Joy's Restaurant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .settings-container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .settings-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px; }
        .settings-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .toggle-switch { position: relative; display: inline-block; width: 60px; height: 34px; }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 34px; }
        .slider:before { position: absolute; content: ""; height: 26px; width: 26px; left: 4px; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; }
        input:checked + .slider { background-color: #d4af37; }
        input:checked + .slider:before { transform: translateX(26px); }
        .feature-item { display: flex; justify-content: space-between; align-items: center; padding: 15px; background: #f8f9fa; border-radius: 8px; margin-bottom: 10px; }
        .color-preview { width: 30px; height: 30px; border-radius: 50%; border: 2px solid #ddd; display: inline-block; margin-left: 10px; }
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
                    <li><a href="content_manager.php">Content Manager</a></li>
                    <li><a href="site_settings.php" class="active">Site Settings</a></li>
                    <li><a href="order.php">Orders</a></li>
                    <li><a href="../includes/logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="settings-container">
        <h1><i class="fas fa-cogs"></i> Site Settings</h1>
        <p style="color: #666; margin-bottom: 30px;">Configure all aspects of your restaurant website.</p>
        
        <?php if (isset($success)): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <div class="settings-grid">
            <!-- Homepage Settings -->
            <div class="settings-card">
                <h3><i class="fas fa-home"></i> Homepage Settings</h3>
                <form method="POST">
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Main Headline</label>
                        <input type="text" name="homepage[main_headline]" class="form-control" 
                               value="<?php echo htmlspecialchars($homepage_settings['main_headline'] ?? 'Welcome to Aunt Joy\'s Restaurant'); ?>">
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Subtitle</label>
                        <textarea name="homepage[subtitle]" class="form-control" rows="3"><?php echo htmlspecialchars($homepage_settings['subtitle'] ?? 'Authentic Malawian cuisine in the heart of Mzuzu'); ?></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Featured Section Title</label>
                        <input type="text" name="homepage[featured_title]" class="form-control" 
                               value="<?php echo htmlspecialchars($homepage_settings['featured_title'] ?? 'Featured Dishes'); ?>">
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Call-to-Action Button Text</label>
                        <input type="text" name="homepage[cta_text]" class="form-control" 
                               value="<?php echo htmlspecialchars($homepage_settings['cta_text'] ?? 'Order Now'); ?>">
                    </div>
                    <button type="submit" name="update_homepage" class="btn">
                        <i class="fas fa-save"></i> Save Homepage Settings
                    </button>
                </form>
            </div>

            <!-- Feature Toggles -->
            <div class="settings-card">
                <h3><i class="fas fa-toggle-on"></i> Feature Controls</h3>
                <p style="color: #666; margin-bottom: 20px;">Enable or disable website features.</p>
                
                <?php 
                $features = [
                    'online_ordering' => 'Online Ordering',
                    'cart_functionality' => 'Shopping Cart',
                    'user_registration' => 'User Registration',
                    'testimonials' => 'Testimonials Section',
                    'social_media' => 'Social Media Links',
                    'contact_form' => 'Contact Form',
                    'delivery_info' => 'Delivery Information',
                    'opening_hours' => 'Opening Hours Display'
                ];
                
                foreach ($features as $key => $label): 
                    $is_enabled = ($feature_toggles[$key] ?? '1') == '1';
                ?>
                    <div class="feature-item">
                        <span><?php echo $label; ?></span>
                        <form method="POST" style="margin: 0;">
                            <input type="hidden" name="feature_name" value="<?php echo $key; ?>">
                            <input type="hidden" name="feature_status" value="<?php echo $is_enabled ? '1' : '0'; ?>">
                            <label class="toggle-switch">
                                <input type="checkbox" <?php echo $is_enabled ? 'checked' : ''; ?> onchange="this.form.submit()">
                                <span class="slider"></span>
                            </label>
                            <input type="hidden" name="toggle_feature" value="1">
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Restaurant Features -->
            <div class="settings-card">
                <h3><i class="fas fa-star"></i> Restaurant Features</h3>
                <form method="POST">
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Fresh Ingredients Description</label>
                        <textarea name="features[fresh_ingredients]" class="form-control" rows="2"><?php echo htmlspecialchars($feature_settings['fresh_ingredients'] ?? 'Locally sourced produce'); ?></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Traditional Recipes Description</label>
                        <textarea name="features[traditional_recipes]" class="form-control" rows="2"><?php echo htmlspecialchars($feature_settings['traditional_recipes'] ?? 'Authentic Malawian cuisine'); ?></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Fast Delivery Description</label>
                        <textarea name="features[fast_delivery]" class="form-control" rows="2"><?php echo htmlspecialchars($feature_settings['fast_delivery'] ?? 'Across Mzuzu'); ?></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Quality Guarantee Description</label>
                        <textarea name="features[quality_guarantee]" class="form-control" rows="2"><?php echo htmlspecialchars($feature_settings['quality_guarantee'] ?? 'Consistently excellent'); ?></textarea>
                    </div>
                    <button type="submit" name="update_features" class="btn">
                        <i class="fas fa-save"></i> Save Features
                    </button>
                </form>
            </div>

            <!-- Social Media Settings -->
            <div class="settings-card">
                <h3><i class="fas fa-share-alt"></i> Social Media</h3>
                <form method="POST">
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label><i class="fab fa-facebook"></i> Facebook URL</label>
                        <input type="url" name="social[facebook]" class="form-control" 
                               value="<?php echo htmlspecialchars($social_settings['facebook'] ?? ''); ?>" 
                               placeholder="https://facebook.com/auntjoys">
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label><i class="fab fa-instagram"></i> Instagram URL</label>
                        <input type="url" name="social[instagram]" class="form-control" 
                               value="<?php echo htmlspecialchars($social_settings['instagram'] ?? ''); ?>" 
                               placeholder="https://instagram.com/auntjoys">
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label><i class="fab fa-twitter"></i> Twitter URL</label>
                        <input type="url" name="social[twitter]" class="form-control" 
                               value="<?php echo htmlspecialchars($social_settings['twitter'] ?? ''); ?>" 
                               placeholder="https://twitter.com/auntjoys">
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label><i class="fab fa-whatsapp"></i> WhatsApp Number</label>
                        <input type="tel" name="social[whatsapp]" class="form-control" 
                               value="<?php echo htmlspecialchars($social_settings['whatsapp'] ?? ''); ?>" 
                               placeholder="+265 123 456 789">
                    </div>
                    <button type="submit" name="update_social" class="btn">
                        <i class="fas fa-save"></i> Save Social Media
                    </button>
                </form>
            </div>

            <!-- Quick Actions -->
            <div class="settings-card">
                <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                <div style="display: grid; gap: 15px;">
                    <a href="content_manager.php" class="btn btn-outline">
                        <i class="fas fa-edit"></i> Edit Website Content
                    </a>
                    <a href="menu_manager.php" class="btn btn-outline">
                        <i class="fas fa-utensils"></i> Manage Menu Items
                    </a>
                    <a href="order.php" class="btn btn-outline">
                        <i class="fas fa-shopping-bag"></i> View Orders
                    </a>
                    <a href="../index.php" class="btn btn-outline" target="_blank">
                        <i class="fas fa-external-link-alt"></i> Preview Website
                    </a>
                </div>
            </div>

            <!-- System Information -->
            <div class="settings-card">
                <h3><i class="fas fa-info-circle"></i> System Information</h3>
                <div style="font-family: monospace; font-size: 14px; line-height: 1.6;">
                    <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
                    <p><strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></p>
                    <p><strong>Database:</strong> Connected</p>
                    <p><strong>Upload Directory:</strong> <?php echo is_writable('../uploads/') ? 'Writable' : 'Not Writable'; ?></p>
                    <p><strong>Last Updated:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-save functionality
        document.querySelectorAll('input, textarea, select').forEach(element => {
            element.addEventListener('change', function() {
                // Add visual feedback for unsaved changes
                this.style.borderColor = '#ffc107';
                setTimeout(() => {
                    this.style.borderColor = '';
                }, 2000);
            });
        });

        // Color preview updates
        document.querySelectorAll('input[type="color"]').forEach(colorInput => {
            colorInput.addEventListener('change', function() {
                const preview = this.nextElementSibling;
                if (preview && preview.classList.contains('color-preview')) {
                    preview.style.backgroundColor = this.value;
                }
            });
        });
    </script>
</body>
</html>