<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/content_helper.php';

// Get featured meals with random order
$stmt = $pdo->query("SELECT m.*, c.name as category_name FROM meals m 
                     LEFT JOIN categories c ON m.category_id = c.id 
                     WHERE m.is_available = 1 
                     ORDER BY RAND() LIMIT 6");
$featured_meals = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.8">
    <title>Aunt Joy's | Authentic Malawian Cuisine</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header -->
    <header id="header">
        <div class="container header-container">
            <a href="index.php" class="logo">
                <i class="fas fa-utensils"></i>
                Aunt Joy's<span>Restaurant</span>
            </a>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="customer/menu.php">Menu</a></li>
                    <li><a href="#about">About</a></li>
                    <?php if ($auth->isLoggedIn()): ?>
                        <li><a href="customer/orders.php">My Orders</a></li>
                        <?php if ($auth->getUserRole() == 'admin'): ?>
                            <li><a href="admin/dashboard.php">Admin</a></li>
                        <?php elseif ($auth->getUserRole() == 'staff'): ?>
                            <li><a href="staff/orders.php">Staff</a></li>
                        <?php elseif ($auth->getUserRole() == 'manager'): ?>
                            <li><a href="manager/dashboard.php">Manager</a></li>
                        <?php endif; ?>
                        <li><a href="includes/logout.php">Logout (<?php echo $_SESSION['full_name']; ?>)</a></li>
                    <?php else: ?>
                        <li><a href="customer/login.php">Login</a></li>
                        <li><a href="customer/register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <div class="header-actions">
                <?php if ($auth->isLoggedIn() && $auth->getUserRole() == 'customer'): ?>
                    <div class="cart-icon" id="cartIcon">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count"><?php echo array_sum(array_column($_SESSION['cart'], 'quantity')); ?></span>
                    </div>
                <?php endif; ?>
                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <?php if (shouldShowSection('hero_section')): ?>
    <section class="hero">
        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>
        <div class="container hero-content">
            <h1><?php echo htmlspecialchars(getContent('hero', 'title', "Mzuzu's Favorite Cuisine")); ?></h1>
            <p><?php echo htmlspecialchars(getContent('hero', 'subtitle', 'Fresh from the Malawian heartland, our handcrafted dishes bring you authentic flavor in every bite')); ?></p>
            <div class="hero-buttons">
                <?php if (shouldShowSection('online_ordering')): ?>
                <a href="customer/menu.php" class="btn"><?php echo htmlspecialchars(getContent('hero', 'button_text', 'Order Now')); ?> <i class="fas fa-arrow-right"></i></a>
                <?php endif; ?>
                <a href="customer/menu.php" class="btn btn-outline"><?php echo htmlspecialchars(getContent('hero', 'secondary_button_text', 'View Our Menu')); ?></a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- About Section -->
    <?php if (shouldShowSection('about_section')): ?>
    <section class="about" id="about">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h3><?php echo htmlspecialchars(getContent('about', 'title', 'Our Story')); ?></h3>
                    <p><?php echo htmlspecialchars(getContent('about', 'text1', 'Founded in 2012, Aunt Joy\'s Restaurant brings authentic Malawian flavors to your table. Our recipes have been passed down through generations, preserving the traditional tastes of local cuisine.')); ?></p>
                    <p><?php echo htmlspecialchars(getContent('about', 'text2', 'We source our ingredients from local farmers to ensure the highest quality in every dish we serve while supporting our community.')); ?></p>
                    
                    <div class="about-features">
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-seedling"></i>
                            </div>
                            <div class="feature-text">
                                <h4>Fresh Ingredients</h4>
                                <p>Locally sourced produce</p>
                            </div>
                        </div>
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <div class="feature-text">
                                <h4>Traditional Recipes</h4>
                                <p>Authentic Malawian cuisine</p>
                            </div>
                        </div>
                        <?php if (shouldShowSection('delivery_info')): ?>
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-truck"></i>
                            </div>
                            <div class="feature-text">
                                <h4>Fast Delivery</h4>
                                <p>Across Mzuzu</p>
                            </div>
                        </div>
                        <?php endif; ?>
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-award"></i>
                            </div>
                            <div class="feature-text">
                                <h4>Quality Guarantee</h4>
                                <p>Consistently excellent</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80" alt="Restaurant Interior">
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Featured Menu Section -->
    <section class="featured-menu">
        <div class="container">
            <div class="section-title">
                <h2>Featured Dishes</h2>
                <p>Discover our most popular Malawian specialties</p>
            </div>
            <div class="menu-items" id="menuItems">
                <?php foreach($featured_meals as $index => $meal): ?>
                <div class="menu-item" data-meal-id="<?php echo $meal['id']; ?>" style="animation-delay: <?php echo $index * 0.1; ?>s">
                    <div class="menu-item-image">
                        <img src="<?php echo $meal['image_url']; ?>" alt="<?php echo $meal['name']; ?>">
                        <div class="menu-item-badge"><?php echo $meal['category_name']; ?></div>
                    </div>
                    <div class="menu-item-content">
                        <div class="menu-item-title">
                            <h3><?php echo $meal['name']; ?></h3>
                            <span class="menu-item-price">MK <?php echo number_format($meal['price'], 2); ?></span>
                        </div>
                        <p><?php echo $meal['description']; ?></p>
                        <?php if ($auth->isLoggedIn() && $auth->getUserRole() == 'customer'): ?>
                            <form method="POST" action="customer/add_to_cart.php" style="display: inline;">
                                <input type="hidden" name="meal_id" value="<?php echo $meal['id']; ?>">
                                <input type="hidden" name="meal_name" value="<?php echo $meal['name']; ?>">
                                <input type="hidden" name="meal_price" value="<?php echo $meal['price']; ?>">
                                <button type="submit" class="add-to-cart">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </form>
                        <?php elseif (!$auth->isLoggedIn()): ?>
                            <a href="customer/login.php" class="add-to-cart">
                                <i class="fas fa-sign-in-alt"></i> Login to Order
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div style="text-align: center; margin-block-start: 50px;">
                <a href="customer/menu.php" class="btn btn-secondary">View Full Menu <i class="fas fa-utensils"></i></a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>What Our Customers Say</h2>
                <p>Don't just take our word for it</p>
            </div>
            <div class="testimonial-container">
                <div class="testimonial">
                    <p class="testimonial-text">"<?php echo htmlspecialchars(getContent('testimonial', 'text', 'The best Malawian food I\'ve had in Mzuzu! The nsima was perfectly cooked and the flavors were incredible. We\'ll definitely be ordering again!')); ?>"</p>
                    <div class="testimonial-author">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="<?php echo htmlspecialchars(getContent('testimonial', 'author', 'Sarah Banda')); ?>">
                        <div class="author-info">
                            <h4><?php echo htmlspecialchars(getContent('testimonial', 'author', 'Sarah Banda')); ?></h4>
                            <p><?php echo htmlspecialchars(getContent('testimonial', 'role', 'Regular Customer')); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact">
        <div class="container">
            <div class="section-title">
                <h2>Visit Us Today</h2>
                <p>We'd love to welcome you to our restaurant</p>
            </div>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Address</h3>
                            <p><?php echo htmlspecialchars(getContent('contact', 'address', '123 Mzuzu Road, Mzuzu, Malawi')); ?></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Phone</h3>
                            <p><?php echo htmlspecialchars(getContent('contact', 'phone', '+265 123 4567')); ?></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Email</h3>
                            <p><?php echo htmlspecialchars(getContent('contact', 'email', 'info@auntjoys.com')); ?></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Opening Hours</h3>
                            <table class="hours-table">
                                <tr>
                                    <td>Monday - Thursday</td>
                                    <td><?php echo htmlspecialchars(getContent('hours', 'mon_thu', '10:00 AM - 10:00 PM')); ?></td>
                                </tr>
                                <tr>
                                    <td>Friday - Saturday</td>
                                    <td><?php echo htmlspecialchars(getContent('hours', 'fri_sat', '10:00 AM - 11:00 PM')); ?></td>
                                </tr>
                                <tr>
                                    <td>Sunday</td>
                                    <td><?php echo htmlspecialchars(getContent('hours', 'sunday', '12:00 PM - 9:00 PM')); ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="map">
                    <div style="inline-size: 100%; block-size: 100%; background: #eee; display: flex; align-items: center; justify-content: center; border-radius: 15px;">
                        <p style="font-size: 18px; color: #666;">Interactive Map of Mzuzu Would Appear Here</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Aunt Joy's Restaurant</h3>
                    <p style="color: rgba(255,255,255,0.7); margin-block-end: 20px;">Authentic Malawian cuisine in the heart of Mzuzu. Experience the taste of Malawi with our traditional recipes and fresh local ingredients.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="customer/menu.php"><i class="fas fa-chevron-right"></i> Menu</a></li>
                        <li><a href="#about"><i class="fas fa-chevron-right"></i> About Us</a></li>
                        <li><a href="customer/login.php"><i class="fas fa-chevron-right"></i> Order Online</a></li>
                        <li><a href="#contact"><i class="fas fa-chevron-right"></i> Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars(getContent('contact', 'address', '123 Mzuzu Road, Mzuzu')); ?></a></li>
                        <li><a href="#"><i class="fas fa-phone"></i> <?php echo htmlspecialchars(getContent('contact', 'phone', '+265 123 4567')); ?></a></li>
                        <li><a href="#"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars(getContent('contact', 'email', 'info@auntjoys.com')); ?></a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 Aunt Joy's Restaurant. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Cart Modal -->
    <?php if ($auth->isLoggedIn() && $auth->getUserRole() == 'customer'): ?>
    <div class="cart-modal" id="cartModal">
        <div class="cart-content">
            <div class="cart-header">
                <h2>Your Order</h2>
                <button class="close-cart" id="closeCart">&times;</button>
            </div>
            <div class="cart-items" id="cartItems">
                <?php if (empty($_SESSION['cart'])): ?>
                    <p style="text-align: center; padding: 20px; color: #666;">Your cart is empty</p>
                <?php else: ?>
                    <?php 
                    $total = 0;
                    foreach ($_SESSION['cart'] as $item): 
                        $itemTotal = $item['price'] * $item['quantity'];
                        $total += $itemTotal;
                    ?>
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <div class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="cart-item-price">MK <?php echo number_format($item['price'], 2); ?></div>
                        </div>
                        <div class="cart-item-quantity">
                            <span>Qty: <?php echo $item['quantity']; ?></span>
                            <a href="customer/remove_from_cart.php?id=<?php echo $item['id']; ?>&redirect=modal" class="remove-item"
                               onclick="return confirm('Remove this item from cart?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="cart-total">
                <span>Total:</span>
                <span id="cartTotal">MK <?php echo number_format($total, 2); ?></span>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="customer/cart.php" class="checkout-btn" style="background: var(--secondary);">
                    <i class="fas fa-shopping-cart"></i> View Full Cart
                </a>
                <?php if (!empty($_SESSION['cart'])): ?>
                <a href="customer/checkout.php" class="checkout-btn">
                    <i class="fas fa-credit-card"></i> Checkout
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="js/script.js"></script>
</body>
</html>
