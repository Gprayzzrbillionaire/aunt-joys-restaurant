-- Create database
CREATE DATABASE IF NOT EXISTS aunt_joys_restaurant;
USE aunt_joys_restaurant;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('customer', 'staff', 'admin', 'manager') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Categories table
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Meals table
CREATE TABLE meals (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(500),
    category_id INT,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Orders table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'preparing', 'out_for_delivery', 'delivered', 'cancelled') DEFAULT 'pending',
    delivery_address TEXT NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    special_instructions TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id)
);

-- Order items table
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    meal_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (meal_id) REFERENCES meals(id)
);

-- Insert sample data
INSERT INTO categories (name, description) VALUES 
('Main Dishes', 'Traditional Malawian main courses'),
('Sides', 'Complementary side dishes'),
('Drinks', 'Refreshing beverages'),
('Desserts', 'Sweet treats and desserts');

INSERT INTO meals (name, description, price, category_id, image_url) VALUES 
('Nsima with Beef Stew', 'Traditional Malawian staple served with tender beef in rich tomato sauce', 4500.00, 1, 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80'),
('Chambo Fish', 'Fresh Lake Malawi tilapia grilled to perfection with local spices', 5500.00, 1, 'https://images.unsplash.com/photo-1621996346565-e3dbc353d2e5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80'),
('Rice with Chicken Curry', 'Fragrant rice served with flavorful chicken curry', 4000.00, 1, 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1116&q=80'),
('Vegetable Relish', 'Fresh local vegetables cooked with peanut flour and tomatoes', 2000.00, 2, 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80'),
('Mandasi', 'Traditional Malawian doughnuts, perfect with tea or coffee', 1500.00, 4, 'https://images.unsplash.com/photo-1606755962773-d324e3833245?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80'),
('Mtedza Drink', 'Refreshing traditional peanut drink', 1200.00, 3, 'https://images.unsplash.com/photo-1544145945-f90425340c7e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=686&q=80');

-- Insert admin user (password: admin123)
INSERT INTO users (username, email, password, full_name, role) VALUES 
('admin', 'admin@auntjoys.com', '$2y$10$2hl4vlXneN..51h470Yv/.xXlEBAGYB1hA.RHY8qhuTI0k.x73b8G', 'System Administrator', 'admin');

-- Add manager user (password: manager123)
INSERT INTO users (username, email, password, full_name, phone, address, role) VALUES 
('manager', 'manager@auntjoys.com', '$2y$10$fEsnM8.nWtqIWfQ9YBT9auwj9JDoEmn4LZTQSmf6XtEWVeLcd0uTq', 'Restaurant Manager', '+265 987 6543', 'Manager Office, Aunt Joy''s Restaurant', 'manager');

-- Add staff user (password: staff123)
INSERT INTO users (username, email, password, full_name, phone, address, role) VALUES 
('staff', 'staff@auntjoys.com', '$2y$10$m0WmGrA8zxHRX5SR4RIZEOkpSfC/ZbTwMNFuvmIzUpfSpIDkvz4ia', 'Kitchen Staff', '+265 123 4567', 'Kitchen Area, Aunt Joy''s Restaurant', 'staff');

-- Add customer user (password: customer123)
INSERT INTO users (username, email, password, full_name, phone, address, role) VALUES 
('customer1', 'customer1@example.com', '$2y$10$V9j.bTY6D6IKmygl4Vj75eeVgQIGbBBPiOWMr.r67R1AKVRsMpF/C', 'John Customer', '+265 111 2233', '123 Customer Street, Mzuzu', 'customer');