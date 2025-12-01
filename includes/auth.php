<?php
require_once 'config.php';

class Auth {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function register($username, $email, $password, $full_name, $phone = '', $address = '', $role = 'customer') {
        // Check if user exists
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->rowCount() > 0) {
            return false; // User already exists
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert user
        $stmt = $this->pdo->prepare("INSERT INTO users (username, email, password, full_name, phone, address, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$username, $email, $hashed_password, $full_name, $phone, $address, $role]);
    }
    
    public function login($username, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE (username = ? OR email = ?) AND is_active = 1");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            return true;
        }
        
        return false;
    }
    
    public function logout() {
        session_destroy();
        header("Location: ../index.php");
        exit;
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public function getUserRole() {
        return $_SESSION['role'] ?? null;
    }
    
    public function requireAuth() {
        if (!$this->isLoggedIn()) {
            header("Location: ../customer/login.php");
            exit;
        }
    }
    
    public function requireRole($allowed_roles) {
        $this->requireAuth();
        
        $user_role = $this->getUserRole();
        
        if (!in_array($user_role, $allowed_roles)) {
            // Show proper error message based on user role
            $role_names = [
                'admin' => 'Administrator',
                'manager' => 'Manager', 
                'staff' => 'Staff',
                'customer' => 'Customer'
            ];
            
            $user_role_name = $role_names[$user_role] ?? 'User';
            $allowed_roles_names = array_map(function($role) use ($role_names) {
                return $role_names[$role] ?? $role;
            }, $allowed_roles);
            
            $allowed_text = implode(', ', $allowed_roles_names) . ' access';
            
            echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Access Denied - Aunt Joy's Restaurant</title>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>
    <link rel='stylesheet' href='../css/style.css'>
</head>
<body>
    <header id='header'>
        <div class='container header-container'>
            <a href='../index.php' class='logo'>
                <i class='fas fa-utensils'></i>
                Aunt Joy's<span>Restaurant</span>
            </a>
        </div>
    </header>
    <section class='featured-menu' style='padding: 120px 0 80px;'>
        <div class='container'>
            <div style='max-width: 500px; margin: 0 auto; text-align: center;'>
                <h1 style='color: var(--primary); margin-bottom: 20px;'>Access Denied</h1>
                <p style='font-size: 18px; margin-bottom: 15px;'>Hello {$user_role_name}, you don't have permission to access this page.</p>
                <p style='font-size: 16px; color: #666; margin-bottom: 30px;'>This page requires: <strong>{$allowed_text}</strong></p>
                <a href='../index.php' class='btn'>Return to Home</a>
            </div>
        </div>
    </section>
</body>
</html>";
            exit;
        }
    }
}

$auth = new Auth($pdo);
