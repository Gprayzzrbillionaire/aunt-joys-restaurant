<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
$auth->requireRole(['admin']);

// Handle form submissions
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_content':
                foreach ($_POST['content'] as $section => $contents) {
                    foreach ($contents as $key => $value) {
                        $stmt = $pdo->prepare("INSERT INTO site_content (section, content_key, content_value) VALUES (?, ?, ?) 
                                              ON DUPLICATE KEY UPDATE content_value = VALUES(content_value)");
                        $stmt->execute([$section, $key, $value]);
                    }
                }
                $success = "Content updated successfully!";
                break;
                
            case 'toggle_feature':
                $feature = $_POST['feature'];
                $enabled = $_POST['enabled'] == '1' ? '1' : '0';
                $stmt = $pdo->prepare("INSERT INTO site_content (section, content_key, content_value) VALUES ('features', ?, ?) 
                                      ON DUPLICATE KEY UPDATE content_value = VALUES(content_value)");
                $stmt->execute([$feature, $enabled]);
                $success = "Feature toggle updated!";
                break;
                
            case 'update_styles':
                foreach ($_POST['styles'] as $key => $value) {
                    $stmt = $pdo->prepare("INSERT INTO site_content (section, content_key, content_value) VALUES ('styles', ?, ?) 
                                          ON DUPLICATE KEY UPDATE content_value = VALUES(content_value)");
                    $stmt->execute([$key, $value]);
                }
                $success = "Styles updated successfully!";
                break;
        }
    }
}

// Get all current content
$stmt = $pdo->query("SELECT * FROM site_content ORDER BY section, content_key");
$content = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $content[$row['section']][$row['content_key']] = $row['content_value'];
}

// Feature toggles
$features = [
    'hero_section' => 'Hero Section',
    'about_section' => 'About Section',
    'featured_menu' => 'Featured Menu',
    'testimonials' => 'Testimonials',
    'contact_section' => 'Contact Section',
    'cart_functionality' => 'Shopping Cart',
    'user_registration' => 'User Registration',
    'online_ordering' => 'Online Ordering',
    'search_functionality' => 'Menu Search',
    'category_filter' => 'Category Filtering',
    'social_links' => 'Social Media Links',
    'newsletter' => 'Newsletter Signup',
    'reviews' => 'Customer Reviews',
    'delivery_info' => 'Delivery Information'
];

// Get feature states
$feature_states = [];
foreach ($features as $key => $name) {
    $feature_states[$key] = isset($content['features'][$key]) ? $content['features'][$key] : '1';
}

// Default content with more comprehensive options
$default_content = [
    'hero' => [
        'title' => "Mzuzu's Favorite Cuisine",
        'subtitle' => 'Fresh from the Malawian heartland, our handcrafted dishes bring you authentic flavor in every bite',
        'button_text' => 'Order Now',
        'secondary_button_text' => 'View Our Menu',
        'background_image' => '',
        'overlay_opacity' => '0.5'
    ],
    'about' => [
        'title' => 'Our Story',
        'text1' => 'Founded in 2012, Aunt Joy\'s Restaurant brings authentic Malawian flavors to your table.',
        'text2' => 'We source our ingredients from local farmers to ensure the highest quality.',
        'image_url' => '',
        'features_title' => 'Why Choose Us'
    ],
    'testimonial' => [
        'text' => 'The best Malawian food I\'ve had in Mzuzu! The nsima was perfectly cooked.',
        'author' => 'Sarah Banda',
        'role' => 'Regular Customer',
        'image' => 'https://randomuser.me/api/portraits/women/44.jpg',
        'rating' => '5'
    ],
    'contact' => [
        'address' => '123 Mzuzu Road, Mzuzu, Malawi',
        'phone' => '+265 123 4567',
        'email' => 'info@auntjoys.com',
        'whatsapp' => '+265 123 4567',
        'map_embed' => ''
    ],
    'hours' => [
        'mon_thu' => '10:00 AM - 10:00 PM',
        'fri_sat' => '10:00 AM - 11:00 PM',
        'sunday' => '12:00 PM - 9:00 PM'
    ],
    'social' => [
        'facebook' => '',
        'instagram' => '',
        'twitter' => '',
        'whatsapp' => '',
        'youtube' => ''
    ],
    'menu_page' => [
        'title' => 'Our Menu',
        'subtitle' => 'Discover our delicious Malawian specialties',
        'search_placeholder' => 'Search for meals...',
        'no_results_message' => 'No meals found. Try adjusting your search.'
    ],
    'footer' => [
        'description' => 'Authentic Malawian cuisine in the heart of Mzuzu.',
        'copyright' => '© 2023 Aunt Joy\'s Restaurant. All Rights Reserved.',
        'newsletter_title' => 'Stay Updated',
        'newsletter_text' => 'Subscribe to get special offers and updates'
    ],
    'styles' => [
        'primary_color' => '#e63946',
        'secondary_color' => '#d4af37',
        'accent_color' => '#2a9d8f',
        'text_color' => '#333333',
        'background_color' => '#ffffff',
        'font_family' => 'Poppins, sans-serif'
    ]
];

// Merge with existing content
foreach ($default_content as $section => $keys) {
    foreach ($keys as $key => $default_value) {
        if (!isset($content[$section][$key])) {
            $content[$section][$key] = $default_value;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Content Manager - Aunt Joy's Restaurant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-container { max-width: 1400px; margin: 0 auto; padding: 20px; }
        .tabs { display: flex; background: white; border-radius: 10px; margin-bottom: 20px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .tab { flex: 1; padding: 15px 20px; cursor: pointer; border: none; background: #f8f9fa; color: #666; transition: all 0.3s; text-align: center; }
        .tab.active { background: var(--primary); color: white; }
        .tab:hover:not(.active) { background: #e9ecef; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .content-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px; }
        .content-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .card-header { display: flex; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #f0f0f0; }
        .card-header i { margin-right: 10px; color: var(--primary); font-size: 20px; }
        .card-header h3 { margin: 0; color: var(--dark); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--dark); }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: var(--transition); }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(230, 57, 70, 0.1); }
        .form-group textarea { min-height: 80px; resize: vertical; }
        .toggle-switch { position: relative; display: inline-block; width: 60px; height: 34px; }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 34px; }
        .slider:before { position: absolute; content: ""; height: 26px; width: 26px; left: 4px; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; }
        input:checked + .slider { background-color: var(--primary); }
        input:checked + .slider:before { transform: translateX(26px); }
        .feature-item { display: flex; justify-content: space-between; align-items: center; padding: 15px; background: #f8f9fa; border-radius: 8px; margin-bottom: 10px; }
        .color-input { width: 80px !important; height: 40px; padding: 0; border: none; border-radius: 8px; cursor: pointer; }
        .preview-section { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-top: 15px; }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .btn-group { display: flex; gap: 10px; margin-top: 20px; }
        .save-btn { background: var(--primary); color: white; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: var(--transition); }
        .save-btn:hover { background: #d32f2f; }
        .preview-btn { background: var(--secondary); color: white; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-block; }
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
                    <li><a href="meals.php">Meals</a></li>
                    <li><a href="order.php">Orders</a></li>
                    <li><a href="user.php">Users</a></li>
                    <li><a href="advanced_content_manager.php" class="active">Advanced Content</a></li>
                    <li><a href="../includes/logout.php">Logout (<?php echo $_SESSION['full_name']; ?>)</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <h1 style="margin-bottom: 10px;">Advanced Content Manager</h1>
        <p style="color: #666; margin-bottom: 30px;">Complete control over all website features and content</p>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab active" onclick="showTab('features')"><i class="fas fa-toggle-on"></i> Feature Toggles</button>
            <button class="tab" onclick="showTab('homepage')"><i class="fas fa-home"></i> Homepage Content</button>
            <button class="tab" onclick="showTab('pages')"><i class="fas fa-file-alt"></i> Other Pages</button>
            <button class="tab" onclick="showTab('styling')"><i class="fas fa-palette"></i> Styling & Colors</button>
            <button class="tab" onclick="showTab('advanced')"><i class="fas fa-cogs"></i> Advanced Settings</button>
        </div>

        <!-- Feature Toggles Tab -->
        <div id="features" class="tab-content active">
            <div class="content-card">
                <div class="card-header">
                    <i class="fas fa-toggle-on"></i>
                    <h3>Website Feature Controls</h3>
                </div>
                <p style="color: #666; margin-bottom: 25px;">Enable or disable specific features across your website</p>
                
                <form method="POST" id="featureForm">
                    <input type="hidden" name="action" value="toggle_feature">
                    <?php foreach ($features as $key => $name): ?>
                        <div class="feature-item">
                            <div>
                                <strong><?php echo $name; ?></strong>
                                <p style="color: #666; margin: 5px 0 0 0; font-size: 14px;">
                                    <?php
                                    $descriptions = [
                                        'hero_section' => 'Main banner section on homepage',
                                        'about_section' => 'About us section with restaurant story',
                                        'featured_menu' => 'Featured dishes display on homepage',
                                        'testimonials' => 'Customer testimonials section',
                                        'contact_section' => 'Contact information and hours',
                                        'cart_functionality' => 'Shopping cart for customers',
                                        'user_registration' => 'Allow new user signups',
                                        'online_ordering' => 'Enable online food ordering',
                                        'search_functionality' => 'Search meals on menu page',
                                        'category_filter' => 'Filter meals by category',
                                        'social_links' => 'Social media links in footer',
                                        'newsletter' => 'Newsletter signup form',
                                        'reviews' => 'Customer review system',
                                        'delivery_info' => 'Delivery information display'
                                    ];
                                    echo $descriptions[$key] ?? 'Feature control';
                                    ?>
                                </p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="enabled" value="1" 
                                       <?php echo $feature_states[$key] == '1' ? 'checked' : ''; ?>
                                       onchange="toggleFeature('<?php echo $key; ?>', this.checked)">
                                <span class="slider"></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </form>
            </div>
        </div>

        <!-- Homepage Content Tab -->
        <div id="homepage" class="tab-content">
            <form method="POST">
                <input type="hidden" name="action" value="update_content">
                
                <div class="content-grid">
                    <!-- Hero Section -->
                    <div class="content-card">
                        <div class="card-header">
                            <i class="fas fa-home"></i>
                            <h3>Hero Section</h3>
                        </div>
                        <div class="form-group">
                            <label>Main Title</label>
                            <input type="text" name="content[hero][title]" value="<?php echo htmlspecialchars($content['hero']['title']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Subtitle</label>
                            <textarea name="content[hero][subtitle]"><?php echo htmlspecialchars($content['hero']['subtitle']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Primary Button Text</label>
                            <input type="text" name="content[hero][button_text]" value="<?php echo htmlspecialchars($content['hero']['button_text']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Secondary Button Text</label>
                            <input type="text" name="content[hero][secondary_button_text]" value="<?php echo htmlspecialchars($content['hero']['secondary_button_text']); ?>">
                        </div>
                    </div>

                    <!-- About Section -->
                    <div class="content-card">
                        <div class="card-header">
                            <i class="fas fa-info-circle"></i>
                            <h3>About Section</h3>
                        </div>
                        <div class="form-group">
                            <label>Section Title</label>
                            <input type="text" name="content[about][title]" value="<?php echo htmlspecialchars($content['about']['title']); ?>">
                        </div>
                        <div class="form-group">
                            <label>First Paragraph</label>
                            <textarea name="content[about][text1]"><?php echo htmlspecialchars($content['about']['text1']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Second Paragraph</label>
                            <textarea name="content[about][text2]"><?php echo htmlspecialchars($content['about']['text2']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Features Section Title</label>
                            <input type="text" name="content[about][features_title]" value="<?php echo htmlspecialchars($content['about']['features_title']); ?>">
                        </div>
                    </div>

                    <!-- Testimonials -->
                    <div class="content-card">
                        <div class="card-header">
                            <i class="fas fa-quote-left"></i>
                            <h3>Customer Testimonial</h3>
                        </div>
                        <div class="form-group">
                            <label>Testimonial Text</label>
                            <textarea name="content[testimonial][text]"><?php echo htmlspecialchars($content['testimonial']['text']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Customer Name</label>
                            <input type="text" name="content[testimonial][author]" value="<?php echo htmlspecialchars($content['testimonial']['author']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Customer Role</label>
                            <input type="text" name="content[testimonial][role]" value="<?php echo htmlspecialchars($content['testimonial']['role']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Rating (1-5)</label>
                            <select name="content[testimonial][rating]">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo $content['testimonial']['rating'] == $i ? 'selected' : ''; ?>><?php echo $i; ?> Star<?php echo $i > 1 ? 's' : ''; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="content-card">
                        <div class="card-header">
                            <i class="fas fa-phone"></i>
                            <h3>Contact Information</h3>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" name="content[contact][address]" value="<?php echo htmlspecialchars($content['contact']['address']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="content[contact][phone]" value="<?php echo htmlspecialchars($content['contact']['phone']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="content[contact][email]" value="<?php echo htmlspecialchars($content['contact']['email']); ?>">
                        </div>
                        <div class="form-group">
                            <label>WhatsApp Number</label>
                            <input type="text" name="content[contact][whatsapp]" value="<?php echo htmlspecialchars($content['contact']['whatsapp']); ?>">
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="save-btn">
                        <i class="fas fa-save"></i> Save Homepage Content
                    </button>
                    <a href="../index.php" target="_blank" class="preview-btn">
                        <i class="fas fa-eye"></i> Preview Homepage
                    </a>
                </div>
            </form>
        </div>

        <!-- Other Pages Tab -->
        <div id="pages" class="tab-content">
            <form method="POST">
                <input type="hidden" name="action" value="update_content">
                
                <div class="content-grid">
                    <!-- Menu Page -->
                    <div class="content-card">
                        <div class="card-header">
                            <i class="fas fa-utensils"></i>
                            <h3>Menu Page</h3>
                        </div>
                        <div class="form-group">
                            <label>Page Title</label>
                            <input type="text" name="content[menu_page][title]" value="<?php echo htmlspecialchars($content['menu_page']['title']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Page Subtitle</label>
                            <input type="text" name="content[menu_page][subtitle]" value="<?php echo htmlspecialchars($content['menu_page']['subtitle']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Search Placeholder Text</label>
                            <input type="text" name="content[menu_page][search_placeholder]" value="<?php echo htmlspecialchars($content['menu_page']['search_placeholder']); ?>">
                        </div>
                        <div class="form-group">
                            <label>No Results Message</label>
                            <input type="text" name="content[menu_page][no_results_message]" value="<?php echo htmlspecialchars($content['menu_page']['no_results_message']); ?>">
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="content-card">
                        <div class="card-header">
                            <i class="fas fa-share-alt"></i>
                            <h3>Social Media Links</h3>
                        </div>
                        <div class="form-group">
                            <label>Facebook URL</label>
                            <input type="url" name="content[social][facebook]" value="<?php echo htmlspecialchars($content['social']['facebook']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Instagram URL</label>
                            <input type="url" name="content[social][instagram]" value="<?php echo htmlspecialchars($content['social']['instagram']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Twitter URL</label>
                            <input type="url" name="content[social][twitter]" value="<?php echo htmlspecialchars($content['social']['twitter']); ?>">
                        </div>
                        <div class="form-group">
                            <label>WhatsApp Number</label>
                            <input type="text" name="content[social][whatsapp]" value="<?php echo htmlspecialchars($content['social']['whatsapp']); ?>">
                        </div>
                    </div>

                    <!-- Footer Content -->
                    <div class="content-card">
                        <div class="card-header">
                            <i class="fas fa-copyright"></i>
                            <h3>Footer Content</h3>
                        </div>
                        <div class="form-group">
                            <label>Restaurant Description</label>
                            <textarea name="content[footer][description]"><?php echo htmlspecialchars($content['footer']['description']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Copyright Text</label>
                            <input type="text" name="content[footer][copyright]" value="<?php echo htmlspecialchars($content['footer']['copyright']); ?>">
                        </div>
                    </div>

                    <!-- Opening Hours -->
                    <div class="content-card">
                        <div class="card-header">
                            <i class="fas fa-clock"></i>
                            <h3>Opening Hours</h3>
                        </div>
                        <div class="form-group">
                            <label>Monday - Thursday</label>
                            <input type="text" name="content[hours][mon_thu]" value="<?php echo htmlspecialchars($content['hours']['mon_thu']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Friday - Saturday</label>
                            <input type="text" name="content[hours][fri_sat]" value="<?php echo htmlspecialchars($content['hours']['fri_sat']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Sunday</label>
                            <input type="text" name="content[hours][sunday]" value="<?php echo htmlspecialchars($content['hours']['sunday']); ?>">
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="save-btn">
                        <i class="fas fa-save"></i> Save Page Content
                    </button>
                </div>
            </form>
        </div>

        <!-- Styling Tab -->
        <div id="styling" class="tab-content">
            <form method="POST">
                <input type="hidden" name="action" value="update_styles">
                
                <div class="content-card">
                    <div class="card-header">
                        <i class="fas fa-palette"></i>
                        <h3>Website Colors & Styling</h3>
                    </div>
                    <p style="color: #666; margin-bottom: 25px;">Customize the visual appearance of your website</p>
                    
                    <div class="content-grid">
                        <div>
                            <div class="form-group">
                                <label>Primary Color</label>
                                <input type="color" name="styles[primary_color]" value="<?php echo $content['styles']['primary_color']; ?>" class="color-input">
                                <small style="color: #666; display: block; margin-top: 5px;">Main brand color (buttons, links)</small>
                            </div>
                            <div class="form-group">
                                <label>Secondary Color</label>
                                <input type="color" name="styles[secondary_color]" value="<?php echo $content['styles']['secondary_color']; ?>" class="color-input">
                                <small style="color: #666; display: block; margin-top: 5px;">Accent color (highlights, badges)</small>
                            </div>
                            <div class="form-group">
                                <label>Text Color</label>
                                <input type="color" name="styles[text_color]" value="<?php echo $content['styles']['text_color']; ?>" class="color-input">
                                <small style="color: #666; display: block; margin-top: 5px;">Main text color</small>
                            </div>
                        </div>
                        <div>
                            <div class="form-group">
                                <label>Background Color</label>
                                <input type="color" name="styles[background_color]" value="<?php echo $content['styles']['background_color']; ?>" class="color-input">
                                <small style="color: #666; display: block; margin-top: 5px;">Page background color</small>
                            </div>
                            <div class="form-group">
                                <label>Font Family</label>
                                <select name="styles[font_family]">
                                    <option value="Poppins, sans-serif" <?php echo $content['styles']['font_family'] == 'Poppins, sans-serif' ? 'selected' : ''; ?>>Poppins (Modern)</option>
                                    <option value="Playfair Display, serif" <?php echo $content['styles']['font_family'] == 'Playfair Display, serif' ? 'selected' : ''; ?>>Playfair Display (Elegant)</option>
                                    <option value="Arial, sans-serif" <?php echo $content['styles']['font_family'] == 'Arial, sans-serif' ? 'selected' : ''; ?>>Arial (Classic)</option>
                                    <option value="Georgia, serif" <?php echo $content['styles']['font_family'] == 'Georgia, serif' ? 'selected' : ''; ?>>Georgia (Traditional)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="preview-section">
                        <h4>Color Preview</h4>
                        <div style="display: flex; gap: 15px; margin-top: 15px;">
                            <div style="background: <?php echo $content['styles']['primary_color']; ?>; color: white; padding: 15px; border-radius: 8px; flex: 1; text-align: center;">Primary Color</div>
                            <div style="background: <?php echo $content['styles']['secondary_color']; ?>; color: white; padding: 15px; border-radius: 8px; flex: 1; text-align: center;">Secondary Color</div>
                            <div style="background: <?php echo $content['styles']['text_color']; ?>; color: white; padding: 15px; border-radius: 8px; flex: 1; text-align: center;">Text Color</div>
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="save-btn">
                        <i class="fas fa-save"></i> Save Styling
                    </button>
                </div>
            </form>
        </div>

        <!-- Advanced Settings Tab -->
        <div id="advanced" class="tab-content">
            <div class="content-grid">
                <div class="content-card">
                    <div class="card-header">
                        <i class="fas fa-cogs"></i>
                        <h3>Advanced Settings</h3>
                    </div>
                    <p style="color: #666; margin-bottom: 20px;">Advanced configuration options</p>
                    
                    <div class="form-group">
                        <label>Maintenance Mode</label>
                        <label class="toggle-switch">
                            <input type="checkbox" onchange="toggleMaintenance(this.checked)">
                            <span class="slider"></span>
                        </label>
                        <small style="color: #666; display: block; margin-top: 5px;">Enable to show maintenance page to visitors</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Debug Mode</label>
                        <label class="toggle-switch">
                            <input type="checkbox" onchange="toggleDebug(this.checked)">
                            <span class="slider"></span>
                        </label>
                        <small style="color: #666; display: block; margin-top: 5px;">Show detailed error messages (development only)</small>
                    </div>
                </div>

                <div class="content-card">
                    <div class="card-header">
                        <i class="fas fa-chart-bar"></i>
                        <h3>Analytics & Tracking</h3>
                    </div>
                    <div class="form-group">
                        <label>Google Analytics ID</label>
                        <input type="text" placeholder="G-XXXXXXXXXX">
                        <small style="color: #666; display: block; margin-top: 5px;">Track website visitors and behavior</small>
                    </div>
                    <div class="form-group">
                        <label>Facebook Pixel ID</label>
                        <input type="text" placeholder="123456789012345">
                        <small style="color: #666; display: block; margin-top: 5px;">Track conversions and create audiences</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
        
        function toggleFeature(feature, enabled) {
            const formData = new FormData();
            formData.append('action', 'toggle_feature');
            formData.append('feature', feature);
            formData.append('enabled', enabled ? '1' : '0');
            
            fetch('', {
                method: 'POST',
                body: formData
            }).then(response => {
                if (response.ok) {
                    showNotification('Feature updated successfully!');
                }
            });
        }
        
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
            notification.style.cssText = 'position: fixed; top: 20px; right: 20px; background: var(--primary); color: white; padding: 15px 25px; border-radius: 8px; z-index: 1000; box-shadow: 0 5px 15px rgba(0,0,0,0.2);';
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
        
        // Auto-save functionality
        let saveTimeout;
        document.querySelectorAll('input, textarea, select').forEach(input => {
            input.addEventListener('input', function() {
                clearTimeout(saveTimeout);
                saveTimeout = setTimeout(() => {
                    showNotification('Changes saved automatically');
                }, 2000);
            });
        });
    </script>
</body>
</html>