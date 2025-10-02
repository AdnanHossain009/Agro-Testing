CREATE DATABASE IF NOT EXISTS agro_robin;
USE agro_robin;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    stock_quantity DECIMAL(10,2) NOT NULL DEFAULT 0,
    price_per_kg DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) DEFAULT 'kg',
    image_url VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'confirmed', 'delivered', 'cancelled') DEFAULT 'pending',
    delivery_address TEXT,
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Transactions table
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    payment_date TIMESTAMP NULL,
    transaction_id VARCHAR(100),
    amount DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Insert default admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@agrorobin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample products
INSERT INTO products (category, name, description, stock_quantity, price_per_kg, unit, status) VALUES
('Chicken', 'Broiler Chicken', 'Fresh broiler chicken meat', 50.00, 250.00, 'kg', 'active'),
('Chicken', 'Desi Chicken', 'Free-range desi chicken', 30.00, 400.00, 'kg', 'active'),
('Cow', 'Beef Meat', 'Fresh beef from grass-fed cattle', 100.00, 600.00, 'kg', 'active'),
('Fish', 'Rui Fish', 'Fresh river fish (Rui)', 80.00, 300.00, 'kg', 'active'),
('Fish', 'Katla Fish', 'Fresh Katla fish', 60.00, 320.00, 'kg', 'active'),
('Crops', 'Rice (Basmati)', 'Premium quality basmati rice', 500.00, 80.00, 'kg', 'active'),
('Crops', 'Wheat', 'High quality wheat grains', 300.00, 45.00, 'kg', 'active'),
('Dairy', 'Fresh Milk', 'Pure cow milk', 200.00, 60.00, 'liter', 'active'),
('Vegetables', 'Tomatoes', 'Fresh organic tomatoes', 100.00, 40.00, 'kg', 'active'),
('Vegetables', 'Potatoes', 'Fresh potatoes', 200.00, 25.00, 'kg', 'active');