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
            
            die("<div style='text-align: center; padding: 50px;'>
                    <h2>Access Denied</h2>
                    <p>Hello <strong>{$user_role_name}</strong>, you don't have permission to access this page.</p>
                    <p>This page requires: <strong>" . implode(', ', $allowed_roles_names) . " access</strong></p>
                    <a href='../index.php' class='btn'>Return to Home</a>
                 </div>");
        }
    }
}

$auth = new Auth($pdo);
