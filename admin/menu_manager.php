<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Handle form submissions
if ($_POST) {
    if (isset($_POST['update_meal'])) {
        $stmt = $pdo->prepare("UPDATE meals SET name = ?, description = ?, price = ?, image_url = ?, is_available = ? WHERE id = ?");
        $stmt->execute([$_POST['name'], $_POST['description'], $_POST['price'], $_POST['image_url'], $_POST['is_available'], $_POST['meal_id']]);
        $success = "Meal updated successfully!";
    }
    
    if (isset($_POST['add_meal'])) {
        $stmt = $pdo->prepare("INSERT INTO meals (name, description, price, category_id, image_url, is_available) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_POST['name'], $_POST['description'], $_POST['price'], $_POST['category_id'], $_POST['image_url'], $_POST['is_available']]);
        $success = "New meal added successfully!";
    }
    
    if (isset($_POST['delete_meal'])) {
        $stmt = $pdo->prepare("DELETE FROM meals WHERE id = ?");
        $stmt->execute([$_POST['meal_id']]);
        $success = "Meal deleted successfully!";
    }
}

// Get all meals and categories
$meals = $pdo->query("SELECT m.*, c.name as category_name FROM meals m LEFT JOIN categories c ON m.category_id = c.id ORDER BY c.name, m.name")->fetchAll(PDO::FETCH_ASSOC);
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Manager - Aunt Joy's Restaurant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="content_manager.php">Content Manager</a></li>
                    <li><a href="menu_manager.php" class="active">Menu Manager</a></li>
                    <li><a href="order.php">Orders</a></li>
                    <li><a href="../includes/logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="featured-menu">
        <div class="container">
            <h1>Menu Manager</h1>
            <p style="color: #666; margin-bottom: 30px;">Manage restaurant menu items and categories.</p>
            
            <?php if (isset($success)): ?>
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <!-- Add New Meal -->
            <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 30px;">
                <h3>Add New Meal</h3>
                <form method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                        <div class="form-group">
                            <label>Meal Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category_id" class="form-control" required>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>"><?php echo $category['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                        <div class="form-group">
                            <label>Price (MK)</label>
                            <input type="number" step="0.01" name="price" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Available</label>
                            <select name="is_available" class="form-control">
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Image URL</label>
                        <input type="url" name="image_url" class="form-control" required>
                    </div>
                    <button type="submit" name="add_meal" class="btn">Add Meal</button>
                </form>
            </div>

            <!-- Existing Meals -->
            <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <h3>Existing Meals</h3>
                <?php foreach ($meals as $meal): ?>
                    <div style="border: 1px solid #eee; padding: 20px; margin-bottom: 20px; border-radius: 8px;">
                        <form method="POST" style="display: grid; grid-template-columns: 100px 1fr; gap: 20px; align-items: start;">
                            <img src="<?php echo $meal['image_url']; ?>" alt="<?php echo $meal['name']; ?>" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                            
                            <div>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                                    <div class="form-group">
                                        <label>Meal Name</label>
                                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($meal['name']); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Price (MK)</label>
                                        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $meal['price']; ?>" required>
                                    </div>
                                </div>
                                
                                <div class="form-group" style="margin-bottom: 15px;">
                                    <label>Description</label>
                                    <textarea name="description" class="form-control" rows="2" required><?php echo htmlspecialchars($meal['description']); ?></textarea>
                                </div>
                                
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                                    <div class="form-group">
                                        <label>Image URL</label>
                                        <input type="url" name="image_url" class="form-control" value="<?php echo $meal['image_url']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Available</label>
                                        <select name="is_available" class="form-control">
                                            <option value="1" <?php echo $meal['is_available'] ? 'selected' : ''; ?>>Yes</option>
                                            <option value="0" <?php echo !$meal['is_available'] ? 'selected' : ''; ?>>No</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div style="display: flex; gap: 10px;">
                                    <input type="hidden" name="meal_id" value="<?php echo $meal['id']; ?>">
                                    <button type="submit" name="update_meal" class="btn" style="background: #28a745;">Update</button>
                                    <button type="submit" name="delete_meal" class="btn" style="background: #dc3545;" onclick="return confirm('Are you sure you want to delete this meal?')">Delete</button>
                                </div>
                            </div>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</body>
</html>