CREATE DATABASE IF NOT EXISTS food_ordering CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE food_ordering;

CREATE TABLE users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer', 'staff', 'admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE food_items (
    food_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(500) NOT NULL,
    price DECIMAL(8, 2) NOT NULL,
    is_available TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE orders (
    order_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    order_date DATETIME NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Preparing', 'Ready', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'Pending',
    INDEX (status),
    FOREIGN KEY (user_id) REFERENCES users (user_id)
) ENGINE=InnoDB;

CREATE TABLE order_items (
    order_item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    food_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    unit_price DECIMAL(8, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders (order_id),
    FOREIGN KEY (food_id) REFERENCES food_items (food_id)
) ENGINE=InnoDB;

INSERT INTO users (name, email, password_hash, role) VALUES
    ('Restaurant Staff', 'staff@example.com', '$2y$10$ozgLANijYCYziRKwtnF/o.HVmRdf9ixsQZN7Vjx8Ja6T350aoZszS', 'staff'),
    ('Administrator', 'admin@example.com', '$2y$10$zWL1XOO64BgQsn/kena9R.H5M/xzDExP4cjPcTXLsj4MsSJSZ0hQG', 'admin');

INSERT INTO food_items (name, description, price, is_available) VALUES
    ('Chicken Shawarma', 'Grilled chicken with garlic sauce and pickles in thin bread.', 4.50, 1),
    ('Falafel Plate', 'Crispy falafel with hummus, salad, and fresh bread.', 3.25, 1),
    ('Beef Burger', 'Beef patty with cheese, lettuce, tomato, and fries.', 6.75, 1),
    ('Margherita Pizza', 'Tomato sauce, mozzarella, and basil.', 7.50, 1),
    ('Lentil Soup', 'Warm lentil soup served with lemon.', 2.50, 1),
    ('Fattoush Salad', 'Fresh vegetables with toasted bread and sumac dressing.', 3.00, 1),
    ('Kunafa', 'Sweet cheese pastry with syrup and pistachio.', 3.75, 1),
    ('Fresh Lemonade', 'Lemon and mint drink served cold.', 1.75, 1),
    ('Grilled Fish', 'Seasonal fish with rice and tahini sauce.', 9.00, 0);
