<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
$auth->requireRole(['admin']);

$meal_id = $_GET['id'] ?? null;
if (!$meal_id) {
    header("Location: meals.php");
    exit();
}

// Fetch meal data
$stmt = $pdo->prepare("SELECT * FROM meals WHERE id = ?");
$stmt->execute([$meal_id]);
$meal = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$meal) {
    header("Location: meals.php");
    exit();
}

// Get categories for dropdown
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_meal'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    
    // Handle optional image upload for update
    $image_url = $meal['image_url'];
    
    if (isset($_FILES['meal_image']) && $_FILES['meal_image']['error'] === UPLOAD_ERR_OK) {
        require_once '../includes/upload_handler.php';
        $upload_result = handleMealImageUpload($_FILES['meal_image']);
        if ($upload_result['success']) {
            $image_url = $upload_result['url'];
        } else {
            $error = "Failed to upload image: " . $upload_result['message'];
        }
    }
    
    if (!isset($error)) {
        $stmt = $pdo->prepare("UPDATE meals SET name = ?, description = ?, price = ?, category_id = ?, image_url = ?, is_available = ? WHERE id = ?");
        if ($stmt->execute([$name, $description, $price, $category_id, $image_url, $is_available, $meal_id])) {
            header("Location: meals.php?success=1");
            exit();
        } else {
            $error = "Failed to update meal!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Meal - Aunt Joy's Restaurant</title>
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
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="meals.php" class="active">Meals</a></li>
                    <li><a href="orders.php">Orders</a></li>
                    <li><a href="users.php">Users</a></li>
                    <li><a href="../includes/logout.php">Logout (<?php echo $_SESSION['full_name']; ?>)</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="featured-menu">
        <div class="container">
            <h1>Edit Meal</h1>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div style="max-width: 600px; margin: 0 auto;">
                <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="name">Meal Name</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($meal['name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="3" required><?php echo htmlspecialchars($meal['description']); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="price">Price (MK)</label>
                            <input type="number" id="price" name="price" step="0.01" class="form-control" value="<?php echo htmlspecialchars($meal['price']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="category_id">Category</label>
                            <select id="category_id" name="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" <?php echo ($meal['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                        <?php echo $category['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="meal_image">Meal Image (Optional)</label>
                            <input type="file" id="meal_image" name="meal_image" class="form-control" accept="image/*">
                            <small>Current image: <a href="../<?php echo $meal['image_url']; ?>" target="_blank"><?php echo $meal['image_url']; ?></a></small><br>
                            <small>Leave blank to keep the current image.</small>
                        </div>
                        
                        <div class="form-group">
                            <label style="display: flex; align-items: center; gap: 10px;">
                                <input type="checkbox" name="is_available" <?php echo ($meal['is_available']) ? 'checked' : ''; ?>> Available for ordering
                            </label>
                        </div>
                        
                        <button type="submit" name="update_meal" class="btn">
                            <i class="fas fa-save"></i> Update Meal
                        </button>
                        <a href="meals.php" class="btn" style="background: #6c757d;">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
