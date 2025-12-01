<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
$auth->requireRole(['admin']);

// Handle form submissions
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_content':
                $section = $_POST['section'];
                $key = $_POST['key'];
                $value = $_POST['value'];
                
                $stmt = $pdo->prepare("INSERT INTO site_content (section, content_key, content_value) VALUES (?, ?, ?) 
                                      ON DUPLICATE KEY UPDATE content_value = VALUES(content_value)");
                $stmt->execute([$section, $key, $value]);
                $success = "Content updated successfully!";
                break;
                
            case 'update_multiple':
                foreach ($_POST['content'] as $section => $contents) {
                    foreach ($contents as $key => $value) {
                        $stmt = $pdo->prepare("INSERT INTO site_content (section, content_key, content_value) VALUES (?, ?, ?) 
                                              ON DUPLICATE KEY UPDATE content_value = VALUES(content_value)");
                        $stmt->execute([$section, $key, $value]);
                    }
                }
                $success = "All content updated successfully!";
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

// Default content structure
$default_content = [
    'hero' => [
        'title' => "Mzuzu's Favorite Cuisine",
        'subtitle' => 'Fresh from the Malawian heartland, our handcrafted dishes bring you authentic flavor in every bite'
    ],
    'about' => [
        'title' => 'Our Story',
        'text1' => 'Founded in 2012, Aunt Joy\'s Restaurant brings authentic Malawian flavors to your table. Our recipes have been passed down through generations, preserving the traditional tastes of local cuisine.',
        'text2' => 'We source our ingredients from local farmers to ensure the highest quality in every dish we serve while supporting our community.'
    ],
    'testimonial' => [
        'text' => 'The best Malawian food I\'ve had in Mzuzu! The nsima was perfectly cooked and the flavors were incredible. We\'ll definitely be ordering again!',
        'author' => 'Sarah Banda',
        'role' => 'Regular Customer'
    ],
    'contact' => [
        'address' => '123 Mzuzu Road, Mzuzu, Malawi',
        'phone' => '+265 123 4567',
        'email' => 'info@auntjoys.com'
    ],
    'hours' => [
        'mon_thu' => '10:00 AM - 10:00 PM',
        'fri_sat' => '10:00 AM - 11:00 PM',
        'sunday' => '12:00 PM - 9:00 PM'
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
    <title>Site Content Manager - Aunt Joy's Restaurant</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .content-section {
            background: white;
            margin-bottom: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .section-header {
            background: var(--primary);
            color: white;
            padding: 20px;
            font-size: 18px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .section-content {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
            text-transform: capitalize;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: var(--transition);
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(230, 57, 70, 0.1);
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .preview-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .preview-title {
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark);
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .tabs {
            display: flex;
            background: #f8f9fa;
            border-radius: 10px 10px 0 0;
            overflow: hidden;
        }
        
        .tab {
            flex: 1;
            padding: 15px 20px;
            background: #e9ecef;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .tab.active {
            background: var(--primary);
            color: white;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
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
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="meals.php">Meals</a></li>
                    <li><a href="order.php">Orders</a></li>
                    <li><a href="user.php">Users</a></li>
                    <li><a href="site_content_manager.php" class="active">Content Manager</a></li>
                    <li><a href="../includes/logout.php">Logout (<?php echo $_SESSION['full_name']; ?>)</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="featured-menu">
        <div class="container">
            <h1>Site Content Manager</h1>
            <p style="color: #666; margin-bottom: 30px;">Manage all content displayed on your website pages</p>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <input type="hidden" name="action" value="update_multiple">
                
                <!-- Hero Section -->
                <div class="content-section">
                    <div class="section-header">
                        <i class="fas fa-home"></i> Hero Section (Homepage Banner)
                    </div>
                    <div class="section-content">
                        <div class="form-group">
                            <label for="hero_title">Main Title</label>
                            <input type="text" id="hero_title" name="content[hero][title]" 
                                   value="<?php echo htmlspecialchars($content['hero']['title']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="hero_subtitle">Subtitle</label>
                            <textarea id="hero_subtitle" name="content[hero][subtitle]" required><?php echo htmlspecialchars($content['hero']['subtitle']); ?></textarea>
                        </div>
                        <div class="preview-section">
                            <div class="preview-title">Preview:</div>
                            <h2 style="color: var(--primary); margin-bottom: 10px;"><?php echo htmlspecialchars($content['hero']['title']); ?></h2>
                            <p style="color: #666;"><?php echo htmlspecialchars($content['hero']['subtitle']); ?></p>
                        </div>
                    </div>
                </div>

                <!-- About Section -->
                <div class="content-section">
                    <div class="section-header">
                        <i class="fas fa-info-circle"></i> About Section
                    </div>
                    <div class="section-content">
                        <div class="form-group">
                            <label for="about_title">Section Title</label>
                            <input type="text" id="about_title" name="content[about][title]" 
                                   value="<?php echo htmlspecialchars($content['about']['title']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="about_text1">First Paragraph</label>
                            <textarea id="about_text1" name="content[about][text1]" required><?php echo htmlspecialchars($content['about']['text1']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="about_text2">Second Paragraph</label>
                            <textarea id="about_text2" name="content[about][text2]" required><?php echo htmlspecialchars($content['about']['text2']); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Testimonial Section -->
                <div class="content-section">
                    <div class="section-header">
                        <i class="fas fa-quote-left"></i> Customer Testimonial
                    </div>
                    <div class="section-content">
                        <div class="form-group">
                            <label for="testimonial_text">Testimonial Text</label>
                            <textarea id="testimonial_text" name="content[testimonial][text]" required><?php echo htmlspecialchars($content['testimonial']['text']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="testimonial_author">Customer Name</label>
                            <input type="text" id="testimonial_author" name="content[testimonial][author]" 
                                   value="<?php echo htmlspecialchars($content['testimonial']['author']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="testimonial_role">Customer Role/Description</label>
                            <input type="text" id="testimonial_role" name="content[testimonial][role]" 
                                   value="<?php echo htmlspecialchars($content['testimonial']['role']); ?>" required>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="content-section">
                    <div class="section-header">
                        <i class="fas fa-phone"></i> Contact Information
                    </div>
                    <div class="section-content">
                        <div class="form-group">
                            <label for="contact_address">Restaurant Address</label>
                            <input type="text" id="contact_address" name="content[contact][address]" 
                                   value="<?php echo htmlspecialchars($content['contact']['address']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="contact_phone">Phone Number</label>
                            <input type="text" id="contact_phone" name="content[contact][phone]" 
                                   value="<?php echo htmlspecialchars($content['contact']['phone']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="contact_email">Email Address</label>
                            <input type="email" id="contact_email" name="content[contact][email]" 
                                   value="<?php echo htmlspecialchars($content['contact']['email']); ?>" required>
                        </div>
                    </div>
                </div>

                <!-- Opening Hours -->
                <div class="content-section">
                    <div class="section-header">
                        <i class="fas fa-clock"></i> Opening Hours
                    </div>
                    <div class="section-content">
                        <div class="form-group">
                            <label for="hours_mon_thu">Monday - Thursday</label>
                            <input type="text" id="hours_mon_thu" name="content[hours][mon_thu]" 
                                   value="<?php echo htmlspecialchars($content['hours']['mon_thu']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="hours_fri_sat">Friday - Saturday</label>
                            <input type="text" id="hours_fri_sat" name="content[hours][fri_sat]" 
                                   value="<?php echo htmlspecialchars($content['hours']['fri_sat']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="hours_sunday">Sunday</label>
                            <input type="text" id="hours_sunday" name="content[hours][sunday]" 
                                   value="<?php echo htmlspecialchars($content['hours']['sunday']); ?>" required>
                        </div>
                        <div class="preview-section">
                            <div class="preview-title">Hours Preview:</div>
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr style="border-bottom: 1px solid #ddd;">
                                    <td style="padding: 8px; font-weight: 600;">Monday - Thursday</td>
                                    <td style="padding: 8px;"><?php echo htmlspecialchars($content['hours']['mon_thu']); ?></td>
                                </tr>
                                <tr style="border-bottom: 1px solid #ddd;">
                                    <td style="padding: 8px; font-weight: 600;">Friday - Saturday</td>
                                    <td style="padding: 8px;"><?php echo htmlspecialchars($content['hours']['fri_sat']); ?></td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px; font-weight: 600;">Sunday</td>
                                    <td style="padding: 8px;"><?php echo htmlspecialchars($content['hours']['sunday']); ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn">
                        <i class="fas fa-save"></i> Save All Changes
                    </button>
                    <a href="../index.php" class="btn btn-outline" target="_blank">
                        <i class="fas fa-eye"></i> Preview Website
                    </a>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </form>
        </div>
    </section>

    <script>
        // Auto-save functionality
        let saveTimeout;
        const inputs = document.querySelectorAll('input, textarea');
        
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                clearTimeout(saveTimeout);
                saveTimeout = setTimeout(() => {
                    // Show saving indicator
                    const indicator = document.createElement('div');
                    indicator.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Auto-saving...';
                    indicator.style.cssText = 'position: fixed; top: 20px; right: 20px; background: var(--primary); color: white; padding: 10px 20px; border-radius: 5px; z-index: 1000;';
                    document.body.appendChild(indicator);
                    
                    setTimeout(() => {
                        indicator.remove();
                    }, 2000);
                }, 2000);
            });
        });
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const requiredFields = document.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = '#dc3545';
                    isValid = false;
                } else {
                    field.style.borderColor = '#e0e0e0';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    </script>
</body>
</html>