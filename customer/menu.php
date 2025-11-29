<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
$auth->requireAuth();

// Get categories
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

// Get meals with filtering
$category_filter = $_GET['category'] ?? 'all';
$search_term = $_GET['search'] ?? '';

$sql = "SELECT m.*, c.name as category_name FROM meals m 
        LEFT JOIN categories c ON m.category_id = c.id 
        WHERE m.is_available = 1";

$params = [];

if ($category_filter !== 'all') {
    $sql .= " AND m.category_id = ?";
    $params[] = $category_filter;
}

if (!empty($search_term)) {
    $sql .= " AND (m.name LIKE ? OR m.description LIKE ?)";
    $params[] = "%$search_term%";
    $params[] = "%$search_term%";
}

$sql .= " ORDER BY m.name";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$meals = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Aunt Joy's Restaurant</title>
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
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="menu.php" class="active">Menu</a></li>
                    <li><a href="orders.php">My Orders</a></li>
                    <li><a href="../includes/logout.php">Logout (<?php echo $_SESSION['full_name']; ?>)</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <div class="cart-icon" id="cartIcon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count"><?php echo array_sum(array_column($_SESSION['cart'], 'quantity')); ?></span>
                </div>
                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </div>
    </header>
    
    <section class="search-filter">
        <div class="container">
            <div class="search-container">
                <form method="GET" class="search-box">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search_term); ?>" placeholder="Search for meals...">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
            <div class="filter-container">
                <a href="?search=<?php echo urlencode($search_term); ?>&category=all" class="filter-btn <?php echo $category_filter == 'all' ? 'active' : ''; ?>">All</a>
                <?php foreach($categories as $category): ?>
                    <a href="?search=<?php echo urlencode($search_term); ?>&category=<?php echo $category['id']; ?>" class="filter-btn <?php echo $category_filter == $category['id'] ? 'active' : ''; ?>">
                        <?php echo $category['name']; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="featured-menu">
        <div class="container">
            <div class="section-title">
                <h2>Our Menu</h2>
                <p>Discover our delicious Malawian specialties</p>
            </div>
            
            <?php if (isset($_GET['added_to_cart'])): ?>
                <div class="alert alert-success">Item added to cart successfully!</div>
            <?php endif; ?>
            
            <div class="menu-items">
                <?php if (count($meals) > 0): ?>
                    <?php foreach($meals as $meal): ?>
                    <div class="menu-item">
                        <div class="menu-item-image">
                            <img src="../<?php echo $meal['image_url']; ?>" alt="<?php echo $meal['name']; ?>">
                            <div class="menu-item-badge"><?php echo $meal['category_name']; ?></div>
                        </div>
                        <div class="menu-item-content">
                            <div class="menu-item-title">
                                <h3><?php echo $meal['name']; ?></h3>
                                <span class="menu-item-price">MK <?php echo number_format($meal['price'], 2); ?></span>
                            </div>
                            <p><?php echo $meal['description']; ?></p>
                            <form method="POST" action="add_to_cart.php">
                                <input type="hidden" name="meal_id" value="<?php echo $meal['id']; ?>">
                                <input type="hidden" name="meal_name" value="<?php echo $meal['name']; ?>">
                                <input type="hidden" name="meal_price" value="<?php echo $meal['price']; ?>">
                                <button type="submit" class="add-to-cart">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                        <h3>No meals found</h3>
                        <p>Try adjusting your search or filter criteria.</p>
                        <a href="menu.php" class="btn">Show All Meals</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Cart Modal -->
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
                            <a href="remove_from_cart.php?id=<?php echo $item['id']; ?>&redirect=modal" class="remove-item"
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
                <a href="cart.php" class="checkout-btn" style="background: var(--secondary);">
                    <i class="fas fa-shopping-cart"></i> View Full Cart
                </a>
                <?php if (!empty($_SESSION['cart'])): ?>
                <a href="checkout.php" class="checkout-btn">
                    <i class="fas fa-credit-card"></i> Checkout
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="../js/script.js"></script>
</body>
</html>
