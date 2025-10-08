-- Food Ordering System Database Schema
-- Created for XAMPP MySQL
-- Database: food_ordering_system

-- Create database
CREATE DATABASE IF NOT EXISTS food_ordering_system;
USE food_ordering_system;

-- =============================================
-- Table: users
-- Description: Stores user information (admin & customers)
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active TINYINT(1) DEFAULT 1,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: categories
-- Description: Food item categories
-- =============================================
CREATE TABLE IF NOT EXISTS categories (
    category_id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    image_url VARCHAR(255),
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: food_items
-- Description: Menu items/products
-- =============================================
CREATE TABLE IF NOT EXISTS food_items (
    food_id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    food_name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255),
    is_available TINYINT(1) DEFAULT 1,
    is_featured TINYINT(1) DEFAULT 0,
    preparation_time INT DEFAULT 15 COMMENT 'in minutes',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE CASCADE,
    INDEX idx_category (category_id),
    INDEX idx_available (is_available),
    INDEX idx_featured (is_featured)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: orders
-- Description: Customer orders
-- =============================================
CREATE TABLE IF NOT EXISTS orders (
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    delivery_address TEXT NOT NULL,
    delivery_phone VARCHAR(20) NOT NULL,
    payment_method ENUM('cash', 'card', 'online') DEFAULT 'cash',
    order_status ENUM('pending', 'confirmed', 'preparing', 'out_for_delivery', 'delivered', 'cancelled') DEFAULT 'pending',
    special_instructions TEXT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (order_status),
    INDEX idx_date (order_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: order_items
-- Description: Items in each order
-- =============================================
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    food_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL COMMENT 'Price at time of order',
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES food_items(food_id) ON DELETE CASCADE,
    INDEX idx_order (order_id),
    INDEX idx_food (food_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: messages
-- Description: Contact form messages
-- =============================================
CREATE TABLE IF NOT EXISTS messages (
    message_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_read (is_read),
    INDEX idx_date (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: cart (session-based but also stored in DB)
-- Description: Shopping cart items
-- =============================================
CREATE TABLE IF NOT EXISTS cart (
    cart_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    food_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES food_items(food_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_food (user_id, food_id),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Insert Default Admin User
-- Password: admin123 (hashed)
-- Note: Only admin account is created. Customers should register through the website.
-- =============================================
INSERT INTO users (full_name, email, phone, password_hash, role, address) VALUES
('System Admin', 'admin@foodorder.com', '09123456789', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Admin Office, Food Street, Metro Manila');

-- =============================================
-- Insert Sample Categories
-- =============================================
INSERT INTO categories (category_name, description, image_url, display_order) VALUES
('Burgers', 'Delicious burgers made with fresh ingredients', 'assets/images/categories/burgers.jpg', 1),
('Pasta', 'Italian pasta dishes with authentic flavors', 'assets/images/categories/pasta.jpg', 2),
('Drinks', 'Refreshing beverages and specialty drinks', 'assets/images/categories/drinks.jpg', 3),
('Desserts', 'Sweet treats and delectable desserts', 'assets/images/categories/desserts.jpg', 4),
('Pizza', 'Hand-tossed pizza with premium toppings', 'assets/images/categories/pizza.jpg', 5),
('Salads', 'Fresh and healthy salad options', 'assets/images/categories/salads.jpg', 6);

-- =============================================
-- Insert Sample Food Items
-- =============================================
INSERT INTO food_items (category_id, food_name, description, price, image_url, is_available, is_featured, preparation_time) VALUES
-- Burgers
(1, 'Classic Beef Burger', 'Juicy beef patty with lettuce, tomato, and special sauce', 199.00, 'assets/images/food/burger1.jpg', 1, 1, 15),
(1, 'Cheese Bacon Burger', 'Double beef patty with cheddar cheese and crispy bacon', 249.00, 'assets/images/food/burger2.jpg', 1, 1, 20),
(1, 'Chicken Burger', 'Grilled chicken breast with mayo and vegetables', 179.00, 'assets/images/food/burger3.jpg', 1, 0, 15),
(1, 'Mushroom Swiss Burger', 'Beef patty topped with mushrooms and Swiss cheese', 229.00, 'assets/images/food/burger4.jpg', 1, 0, 18),

-- Pasta
(2, 'Spaghetti Carbonara', 'Creamy pasta with bacon and parmesan', 189.00, 'assets/images/food/pasta1.jpg', 1, 1, 20),
(2, 'Penne Arrabbiata', 'Spicy tomato sauce with penne pasta', 169.00, 'assets/images/food/pasta2.jpg', 1, 0, 18),
(2, 'Fettuccine Alfredo', 'Rich and creamy Alfredo sauce with fettuccine', 199.00, 'assets/images/food/pasta3.jpg', 1, 1, 20),
(2, 'Lasagna Bolognese', 'Layered pasta with meat sauce and cheese', 229.00, 'assets/images/food/pasta4.jpg', 1, 0, 30),

-- Drinks
(3, 'Fresh Orange Juice', 'Freshly squeezed orange juice', 69.00, 'assets/images/food/drink1.jpg', 1, 0, 5),
(3, 'Iced Coffee', 'Cold brewed coffee with ice', 89.00, 'assets/images/food/drink2.jpg', 1, 0, 5),
(3, 'Mango Smoothie', 'Fresh mango blended with yogurt', 99.00, 'assets/images/food/drink3.jpg', 1, 1, 7),
(3, 'Strawberry Lemonade', 'Sweet and tangy strawberry lemonade', 79.00, 'assets/images/food/drink4.jpg', 1, 0, 5),

-- Desserts
(4, 'Chocolate Lava Cake', 'Warm chocolate cake with molten center', 149.00, 'assets/images/food/dessert1.jpg', 1, 1, 12),
(4, 'Cheesecake', 'Classic New York style cheesecake', 139.00, 'assets/images/food/dessert2.jpg', 1, 0, 10),
(4, 'Tiramisu', 'Italian coffee-flavored dessert', 159.00, 'assets/images/food/dessert3.jpg', 1, 0, 15),
(4, 'Ice Cream Sundae', 'Three scoops with toppings', 119.00, 'assets/images/food/dessert4.jpg', 1, 0, 8),

-- Pizza
(5, 'Margherita Pizza', 'Classic pizza with tomato sauce, mozzarella, and basil', 299.00, 'assets/images/food/pizza1.jpg', 1, 1, 25),
(5, 'Pepperoni Pizza', 'Loaded with pepperoni and cheese', 349.00, 'assets/images/food/pizza2.jpg', 1, 1, 25),
(5, 'Hawaiian Pizza', 'Ham and pineapple combination', 329.00, 'assets/images/food/pizza3.jpg', 1, 0, 25),
(5, 'Four Cheese Pizza', 'Blend of four premium cheeses', 379.00, 'assets/images/food/pizza4.jpg', 1, 0, 25),

-- Salads
(6, 'Caesar Salad', 'Romaine lettuce with Caesar dressing and croutons', 149.00, 'assets/images/food/salad1.jpg', 1, 0, 10),
(6, 'Greek Salad', 'Fresh vegetables with feta cheese and olives', 159.00, 'assets/images/food/salad2.jpg', 1, 0, 10),
(6, 'Garden Salad', 'Mixed greens with fresh vegetables', 129.00, 'assets/images/food/salad3.jpg', 1, 0, 8),
(6, 'Chicken Caesar Salad', 'Caesar salad topped with grilled chicken', 189.00, 'assets/images/food/salad4.jpg', 1, 0, 15);

-- =============================================
-- Note: No sample customer accounts created
-- Customers should register through the registration page
-- =============================================

-- =============================================
-- Views for reporting
-- =============================================

-- Daily sales summary
CREATE OR REPLACE VIEW daily_sales_summary AS
SELECT 
    DATE(order_date) as sale_date,
    COUNT(order_id) as total_orders,
    SUM(total_amount) as total_revenue,
    AVG(total_amount) as average_order_value
FROM orders
WHERE order_status NOT IN ('cancelled')
GROUP BY DATE(order_date)
ORDER BY sale_date DESC;

-- Popular items
CREATE OR REPLACE VIEW popular_items AS
SELECT 
    f.food_id,
    f.food_name,
    c.category_name,
    COUNT(oi.order_item_id) as times_ordered,
    SUM(oi.quantity) as total_quantity_sold,
    SUM(oi.subtotal) as total_revenue
FROM food_items f
JOIN order_items oi ON f.food_id = oi.food_id
JOIN categories c ON f.category_id = c.category_id
GROUP BY f.food_id, f.food_name, c.category_name
ORDER BY times_ordered DESC;

-- Customer order statistics
CREATE OR REPLACE VIEW customer_statistics AS
SELECT 
    u.user_id,
    u.full_name,
    u.email,
    COUNT(o.order_id) as total_orders,
    SUM(o.total_amount) as total_spent,
    AVG(o.total_amount) as average_order_value,
    MAX(o.order_date) as last_order_date
FROM users u
LEFT JOIN orders o ON u.user_id = o.user_id
WHERE u.role = 'customer'
GROUP BY u.user_id, u.full_name, u.email
ORDER BY total_spent DESC;

-- =============================================
-- End of SQL Schema
-- =============================================