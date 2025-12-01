<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Test - Aunt Joy's Restaurant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .responsive-demo {
            background: var(--light);
            padding: 60px 0;
        }
        
        .demo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .demo-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .demo-icon {
            font-size: 48px;
            color: var(--primary);
            margin-bottom: 20px;
        }
        
        .screen-size {
            position: fixed;
            top: 80px;
            right: 20px;
            background: var(--primary);
            color: white;
            padding: 10px 15px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            z-index: 999;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        @media (max-width: 768px) {
            .screen-size {
                top: 70px;
                right: 10px;
                font-size: 12px;
                padding: 8px 12px;
            }
        }
    </style>
</head>
<body>
    <!-- Screen size indicator -->
    <div class="screen-size" id="screenSize">
        <i class="fas fa-mobile-alt"></i> <span id="sizeText">Desktop</span>
    </div>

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
                    <li><a href="customer/login.php">Login</a></li>
                    <li><a href="customer/register.php">Register</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>
        <div class="container hero-content">
            <h1>Responsive Design Test</h1>
            <p>This page demonstrates how Aunt Joy's Restaurant adapts to different screen sizes</p>
            <div class="hero-buttons">
                <a href="#demo" class="btn">Test Responsiveness <i class="fas fa-arrow-down"></i></a>
                <a href="customer/menu.php" class="btn btn-outline">View Menu</a>
            </div>
        </div>
    </section>

    <!-- Responsive Demo Section -->
    <section class="responsive-demo" id="demo">
        <div class="container">
            <div class="section-title">
                <h2>Responsive Features</h2>
                <p>Our website automatically adapts to your device</p>
            </div>
            
            <div class="demo-grid">
                <div class="demo-card">
                    <div class="demo-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Mobile Optimized</h3>
                    <p>Perfect viewing experience on smartphones with touch-friendly navigation and optimized layouts.</p>
                </div>
                
                <div class="demo-card">
                    <div class="demo-icon">
                        <i class="fas fa-tablet-alt"></i>
                    </div>
                    <h3>Tablet Ready</h3>
                    <p>Seamless experience on tablets with adaptive grid layouts and intuitive touch interactions.</p>
                </div>
                
                <div class="demo-card">
                    <div class="demo-icon">
                        <i class="fas fa-desktop"></i>
                    </div>
                    <h3>Desktop Enhanced</h3>
                    <p>Full-featured experience on desktop computers with hover effects and expanded layouts.</p>
                </div>
                
                <div class="demo-card">
                    <div class="demo-icon">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </div>
                    <h3>Flexible Layouts</h3>
                    <p>Content automatically adjusts to any screen size using modern CSS Grid and Flexbox.</p>
                </div>
                
                <div class="demo-card">
                    <div class="demo-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <h3>Fast Loading</h3>
                    <p>Optimized images and efficient code ensure quick loading times on all devices.</p>
                </div>
                
                <div class="demo-card">
                    <div class="demo-icon">
                        <i class="fas fa-universal-access"></i>
                    </div>
                    <h3>Accessible</h3>
                    <p>Built with accessibility in mind, ensuring everyone can enjoy our delicious food.</p>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 50px;">
                <a href="index.php" class="btn btn-secondary">Back to Home <i class="fas fa-home"></i></a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Aunt Joy's Restaurant</h3>
                    <p style="color: rgba(255,255,255,0.7); margin-bottom: 20px;">Responsive design ensures our authentic Malawian cuisine is accessible on any device.</p>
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
                        <li><a href="customer/login.php"><i class="fas fa-chevron-right"></i> Order Online</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-map-marker-alt"></i> 123 Mzuzu Road, Mzuzu</a></li>
                        <li><a href="#"><i class="fas fa-phone"></i> +265 123 4567</a></li>
                        <li><a href="#"><i class="fas fa-envelope"></i> info@auntjoys.com</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 Aunt Joy's Restaurant. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
    <script>
        // Screen size indicator
        function updateScreenSize() {
            const screenSize = document.getElementById('screenSize');
            const sizeText = document.getElementById('sizeText');
            const width = window.innerWidth;
            
            if (width <= 480) {
                sizeText.textContent = `Small Mobile (${width}px)`;
                screenSize.innerHTML = '<i class="fas fa-mobile-alt"></i> ' + sizeText.textContent;
            } else if (width <= 576) {
                sizeText.textContent = `Mobile (${width}px)`;
                screenSize.innerHTML = '<i class="fas fa-mobile-alt"></i> ' + sizeText.textContent;
            } else if (width <= 768) {
                sizeText.textContent = `Large Mobile (${width}px)`;
                screenSize.innerHTML = '<i class="fas fa-mobile-alt"></i> ' + sizeText.textContent;
            } else if (width <= 992) {
                sizeText.textContent = `Tablet (${width}px)`;
                screenSize.innerHTML = '<i class="fas fa-tablet-alt"></i> ' + sizeText.textContent;
            } else if (width <= 1200) {
                sizeText.textContent = `Small Desktop (${width}px)`;
                screenSize.innerHTML = '<i class="fas fa-laptop"></i> ' + sizeText.textContent;
            } else {
                sizeText.textContent = `Desktop (${width}px)`;
                screenSize.innerHTML = '<i class="fas fa-desktop"></i> ' + sizeText.textContent;
            }
        }
        
        // Update on load and resize
        updateScreenSize();
        window.addEventListener('resize', updateScreenSize);
    </script>
</body>
</html>