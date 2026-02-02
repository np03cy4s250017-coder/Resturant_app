

USE np03cy4s250017;
-- =========================
-- USERS
-- =========================
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================
-- CATEGORIES
-- =========================
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- =========================
-- MENU ITEMS
-- =========================
CREATE TABLE IF NOT EXISTS menu_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  description TEXT DEFAULT NULL,
  price DECIMAL(10,2) NOT NULL,
  is_available TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_menu_category FOREIGN KEY (category_id) REFERENCES categories(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =========================
-- ORDERS
-- =========================
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  status ENUM('pending','preparing','ready','completed') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================
-- ORDER ITEMS
-- =========================
CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  menu_item_id INT NOT NULL,
  item_name VARCHAR(120) NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  quantity INT NOT NULL,
  CONSTRAINT fk_orderitems_order FOREIGN KEY (order_id) REFERENCES orders(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_orderitems_menu FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =========================
-- SEED DATA
-- =========================
INSERT INTO categories (name) VALUES
('Starters'),
('Mains'),
('Drinks'),
('Dessert')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Admin user
INSERT INTO users (name, email, password_hash, role)
VALUES ('Admin', 'admin@restaurant.test', '$2b$12$/LF2piDmdhKTnLO72N1Hf.09JdG/o3Et2CFuWBgORwqjMtUO2mmAq', 'admin')
ON DUPLICATE KEY UPDATE email = VALUES(email);

-- Sample customer
INSERT INTO users (name, email, password_hash, role)
VALUES ('Test Customer', 'customer@test.com', '$2b$12$fnptISoghH07Nn/HYQQWyu8gH3qethxbz8QnbjKQG0RMCEoRvOazK', 'customer')
ON DUPLICATE KEY UPDATE email = VALUES(email);

-- Sample menu items (8-12)
-- NOTE: category_id values assume the insert order above (1..4). If your DB already had categories, re-check ids.
INSERT INTO menu_items (category_id, name, description, price, is_available) VALUES
(1, 'Garlic Bread', 'Toasted bread with garlic butter.', 4.50, 1),
(1, 'Chicken Momos', 'Steamed dumplings served with spicy sauce.', 6.90, 1),
(2, 'Chicken Burger', 'Grilled chicken burger with fries.', 9.90, 1),
(2, 'Veg Chowmein', 'Stir-fried noodles with seasonal vegetables.', 8.50, 1),
(2, 'Paneer Butter Masala', 'Creamy tomato curry with paneer and rice.', 11.50, 1),
(3, 'Lemon Soda', 'Refreshing lemon soda with mint.', 2.50, 1),
(3, 'Iced Coffee', 'Cold coffee with milk and ice.', 3.50, 1),
(4, 'Chocolate Brownie', 'Warm brownie with chocolate sauce.', 5.00, 1),
(4, 'Vanilla Ice Cream', 'Classic vanilla scoop.', 3.20, 1),
(2, 'Grilled Chicken Pizza', '12-inch pizza with chicken and cheese.', 12.90, 1)
;
