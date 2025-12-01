<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
$auth->requireRole(['admin']);

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_meal'])) {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category_id = $_POST['category_id'];
        $is_available = isset($_POST['is_available']) ? 1 : 0;
        
        // Handle image upload
        $image_url = '';
        if (isset($_FILES['meal_image']) && $_FILES['meal_image']['error'] === UPLOAD_ERR_OK) {
            require_once '../includes/upload_handler.php';
            $upload_result = handleMealImageUpload($_FILES['meal_image']);
            if ($upload_result['success']) {
                $image_url = $upload_result['url'];
            } else {
                $error = "Failed to upload image: " . $upload_result['message'];
            }
        } else {
            $error = "Please select an image for the meal.";
        }
        
        if (!empty($image_url)) {
            $stmt = $pdo->prepare("INSERT INTO meals (name, description, price, category_id, image_url, is_available) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$name, $description, $price, $category_id, $image_url, $is_available])) {
                $success = "Meal added successfully!";
            } else {
                $error = "Failed to add meal!";
            }
        }
    }
    
    if (isset($_POST['update_meal'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category_id = $_POST['category_id'];
        $is_available = isset($_POST['is_available']) ? 1 : 0;
        
        // Handle optional image upload for update
        $image_url = $_POST['current_image_url'] ?? '';
        
        if (isset($_FILES['meal_image']) && $_FILES['meal_image']['error'] === UPLOAD_ERR_OK) {
            require_once '../includes/upload_handler.php';
            $upload_result = handleMealImageUpload($_FILES['meal_image']);
            if ($upload_result['success']) {
                $image_url = $upload_result['url'];
            } else {
                $error = "Failed to upload image: " . $upload_result['message'];
            }
        }
        
        if (!empty($image_url)) {
            $stmt = $pdo->prepare("UPDATE meals SET name = ?, description = ?, price = ?, category_id = ?, image_url = ?, is_available = ? WHERE id = ?");
            if ($stmt->execute([$name, $description, $price, $category_id, $image_url, $is_available, $id])) {
                $success = "Meal updated successfully!";
            } else {
                $error = "Failed to update meal!";
            }
        }
    }
    
    if (isset($_POST['delete_meal'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM meals WHERE id = ?");
        if ($stmt->execute([$id])) {
            $success = "Meal deleted successfully!";
        } else {
            $error = "Failed to delete meal!";
        }
    }
}

// Get all meals with categories
$meals = $pdo->query("SELECT m.*, c.name as category_name FROM meals m LEFT JOIN categories c ON m.category_id = c.id ORDER BY m.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// Get categories for dropdown
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Meals - Aunt Joy's Restaurant</title>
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
                    <li><a href="order.php">Orders</a></li>
                    <li><a href="user.php">Users</a></li>
                    <li><a href="../includes/logout.php">Logout (<?php echo $_SESSION['full_name']; ?>)</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="featured-menu">
        <div class="container">
            <h1>Manage Meals</h1>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-block-end: 40px;">
                <div>
                    <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <h3>Add New Meal</h3>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="name">Meal Name</label>
                                <input type="text" id="name" name="name" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description" name="description" class="form-control" rows="3" required></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="price">Price (MK)</label>
                                <input type="number" id="price" name="price" step="0.01" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="category_id">Category</label>
                                <select id="category_id" name="category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>"><?php echo $category['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="meal_image">Meal Image</label>
                                <input type="file" id="meal_image" name="meal_image" class="form-control" accept="image/*" required>
                                <small>Recommended size: 800x600 pixels, max 2MB</small>
                            </div>
                            
                            <div class="form-group">
                                <label style="display: flex; align-items: center; gap: 10px;">
                                    <input type="checkbox" name="is_available" checked> Available for ordering
                                </label>
                            </div>
                            
                            <button type="submit" name="add_meal" class="btn">
                                <i class="fas fa-plus"></i> Add Meal
                            </button>
                        </form>
                    </div>
                </div>
                
                <div>
                    <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <h3>Existing Meals (<?php echo count($meals); ?>)</h3>
                        <div style="max-block-size: 500px; overflow-y: auto;">
                            <?php if (count($meals) > 0): ?>
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Price</th>
                                            <th>Category</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($meals as $meal): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($meal['name']); ?></td>
                                            <td>MK <?php echo number_format($meal['price'], 2); ?></td>
                                            <td><?php echo $meal['category_name']; ?></td>
                                            <td>
                                                <?php if ($meal['is_available']): ?>
                                                    <span style="color: green; font-weight: 600;">Available</span>
                                                <?php else: ?>
                                                    <span style="color: red; font-weight: 600;">Unavailable</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="edit_meal.php?id=<?php echo $meal['id']; ?>" class="btn" style="padding: 5px 10px; background: var(--secondary);">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="id" value="<?php echo $meal['id']; ?>">
                                                    <button type="submit" name="delete_meal" 
                                                            class="btn" style="padding: 5px 10px; background: #dc3545;"
                                                            onclick="return confirm('Are you sure you want to delete <?php echo addslashes($meal['name']); ?>?')">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p style="text-align: center; padding: 20px; color: #666;">No meals found.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
