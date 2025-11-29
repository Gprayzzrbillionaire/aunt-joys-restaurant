<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if ($auth->login($username, $password)) {
        header("Location: ../index.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aunt Joy's Restaurant</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header id="header">
        <div class="container header-container">
            <a href="../index.php" class="logo">
                <i class="fas fa-utensils"></i>
                Aunt Joy's<span>Restaurant</span>
            </a>
        </div>
    </header>

    <section class="featured-menu" style="padding: 150px 0;">
        <div class="container">
            <div style="max-inline-size: 400px; margin-block: 0; margin-inline: auto;">
                <div class="section-title">
                    <h2>Login</h2>
                    <p>Access your account</p>
                </div>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="username">Username or Email</label>
                        <input type="text" id="username" name="username" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn" style="inline-size: 100%;">Login</button>
                </form>
                
                <p style="text-align: center; margin-block-start: 20px;">
                    Don't have an account? <a href="register.php">Register here</a>
                </p>
                
                <div style="margin-block-start: 30px; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                    <h4>Test Accounts:</h4>
                    <p><strong>Admin:</strong> admin / admin123</p>
                    <p><strong>Manager:</strong> manager / manager123</p>
                    <p><strong>Staff:</strong> staff / staff123</p>
                    <p><strong>Customer:</strong> customer1 / customer123</p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>