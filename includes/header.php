<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<header id="header">
    <div class="container header-container">
        <a href="../index.php" class="logo">
            <i class="fas fa-utensils"></i>
            Aunt Joy's<span>Restaurant</span>
        </a>
        <nav>
            <ul>
                <li><a href="../index.php">Home</a></li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li><a href="../admin/dashboard.php">Admin Dashboard</a></li>
                    <?php elseif ($_SESSION['role'] === 'manager'): ?>
                        <li><a href="../manager/dashboard.php">Manager Dashboard</a></li>
                    <?php elseif ($_SESSION['role'] === 'staff'): ?>
                        <li><a href="../staff/orders.php">Staff Orders</a></li>
                    <?php elseif ($_SESSION['role'] === 'customer'): ?>
                        <li><a href="../customer/cart.php">Cart</a></li>
                        <li><a href="../customer/orders.php">My Orders</a></li>
                    <?php endif; ?>
                    
                    <li><a href="../includes/logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
                <?php else: ?>
                    <li><a href="../customer/login.php">Login</a></li>
                    <li><a href="../customer/register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>