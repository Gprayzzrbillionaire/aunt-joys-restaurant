<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
$auth->requireRole(['admin']);

// Handle user management
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_role'])) {
        $user_id = $_POST['user_id'];
        $role = $_POST['role'];
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        $stmt = $pdo->prepare("UPDATE users SET role = ?, is_active = ? WHERE id = ?");
        if ($stmt->execute([$role, $is_active, $user_id])) {
            $success = "User updated successfully!";
        } else {
            $error = "Failed to update user!";
        }
    }
    
    // Handle create new user
    if (isset($_POST['create_user'])) {
        $username = $_POST['new_username'];
        $email = $_POST['new_email'];
        $password = $_POST['new_password'];
        $full_name = $_POST['new_full_name'];
        $phone = $_POST['new_phone'];
        $address = $_POST['new_address'];
        $role = $_POST['new_role'];
        
        if ($auth->register($username, $email, $password, $full_name, $phone, $address, $role)) {
            $success = "User created successfully!";
        } else {
            $error = "Failed to create user - username or email already exists!";
        }
    }
}

// Get all users
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Aunt Joy's Restaurant</title>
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
                    <li><a href="meals.php">Meals</a></li>
                    <li><a href="order.php">Orders</a></li>
                    <li><a href="user.php" class="active">Users</a></li>
                    <li><a href="../includes/logout.php">Logout (<?php echo $_SESSION['full_name']; ?>)</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="featured-menu">
        <div class="container">
            <h1>Manage Users</h1>
            <p style="color: #666; margin-block-end: 30px;">Manage user accounts and permissions.</p>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">User updated successfully!</div>
            <?php endif; ?>
            
            <!-- Create New User Form -->
            <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-block-end: 30px;">
                <h3>Create New User</h3>
                <form method="POST">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-block-end: 15px;">
                        <div class="form-group">
                            <label for="new_username">Username</label>
                            <input type="text" id="new_username" name="new_username" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="new_email">Email</label>
                            <input type="email" id="new_email" name="new_email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="new_password">Password</label>
                            <input type="password" id="new_password" name="new_password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="new_full_name">Full Name</label>
                            <input type="text" id="new_full_name" name="new_full_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="new_phone">Phone</label>
                            <input type="text" id="new_phone" name="new_phone" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="new_role">Role</label>
                            <select id="new_role" name="new_role" class="form-control" required>
                                <option value="customer">Customer</option>
                                <option value="staff">Staff</option>
                                <option value="manager">Manager</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="new_address">Address</label>
                        <textarea id="new_address" name="new_address" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" name="create_user" class="btn">
                        <i class="fas fa-user-plus"></i> Create User
                    </button>
                </form>
            </div>
            
            <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <h3>Existing Users (<?php echo count($users); ?>)</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Full Name</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <select name="role" style="padding: 6px 10px; border-radius: 3px; border: 1px solid #ddd; font-size: 13px;">
                                        <option value="customer" <?php echo $user['role'] == 'customer' ? 'selected' : ''; ?>>Customer</option>
                                        <option value="staff" <?php echo $user['role'] == 'staff' ? 'selected' : ''; ?>>Staff</option>
                                        <option value="manager" <?php echo $user['role'] == 'manager' ? 'selected' : ''; ?>>Manager</option>
                                        <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                            </td>
                            <td>
                                    <label style="display: flex; align-items: center; gap: 5px;">
                                        <input type="checkbox" name="is_active" <?php echo $user['is_active'] ? 'checked' : ''; ?>> Active
                                    </label>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                    <button type="submit" name="update_role" class="btn" style="padding: 6px 12px; font-size: 13px;">
                                        <i class="fas fa-save"></i> Update
                                    </button>
                                </form>
                                <a href="edit_user.php?id=<?php echo $user['id']; ?>" 
                                   class="btn" style="padding: 6px 12px; font-size: 13px; background: var(--secondary); margin-left: 5px;">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</body>
</html>