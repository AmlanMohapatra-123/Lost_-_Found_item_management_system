-- ===========================================================
-- LOST & FOUND ITEM MANAGEMENT SYSTEM
-- Complete SQL File (5 Tables as per ER Diagram)
-- ===========================================================

-- 1) Create Database
DROP DATABASE IF EXISTS lost_found_db;
CREATE DATABASE lost_found_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lost_found_db;

-- ===========================================================
-- 2) USER TABLE
-- ===========================================================
CREATE TABLE user (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(150),
    role ENUM('student', 'staff', 'admin') DEFAULT 'student'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===========================================================
-- 3) CATEGORY TABLE
-- ===========================================================
CREATE TABLE category (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===========================================================
-- 4) ITEM TABLE
-- ===========================================================
CREATE TABLE item (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(150) NOT NULL,
    description TEXT,
    unique_marks VARCHAR(255),
    status ENUM('lost','found','returned') DEFAULT 'lost',
    category_id INT,

    FOREIGN KEY (category_id) REFERENCES category(category_id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===========================================================
-- 5) LOCATION TABLE
-- ===========================================================
CREATE TABLE location (
    location_id INT AUTO_INCREMENT PRIMARY KEY,
    location_name VARCHAR(150) NOT NULL,
    details VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===========================================================
-- 6) REPORT TABLE
-- ===========================================================
CREATE TABLE report (
    report_id INT AUTO_INCREMENT PRIMARY KEY,
    report_type ENUM('lost','found') NOT NULL,
    report_date DATE NOT NULL,
    status ENUM('open','matched','closed') DEFAULT 'open',

    user_id INT NOT NULL,
    item_id INT NOT NULL,
    location_id INT NULL,        -- <--- ALLOW NULL because of ON DELETE SET NULL

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES user(user_id)
        ON DELETE CASCADE,

    FOREIGN KEY (item_id) REFERENCES item(item_id)
        ON DELETE CASCADE,

    FOREIGN KEY (location_id) REFERENCES location(location_id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===========================================================
-- SAMPLE DATA (Optional - Remove if not needed)
-- ===========================================================

INSERT INTO category (category_name) VALUES
('Electronics'), ('Documents'), ('Accessories'), ('Clothing'), ('Others');

INSERT INTO location (location_name, details) VALUES
('Library', 'Ground floor'),
('Canteen', 'Near counter'),
('Parking', 'North wing');

INSERT INTO user (name, phone, email, role) VALUES
('Amlan Mohapatra', '9876543210', 'amlan@example.com', 'student'),
('Priya Singh', '9123456780', 'priya@example.com', 'student');

INSERT INTO item (item_name, description, unique_marks, status, category_id) VALUES
('Black Wallet', 'Leather wallet with cards', 'small stitch on left', 'lost', 3),
('iPhone 11', 'Blue case, cracked back', 'cracked corner', 'found', 1);

INSERT INTO report (report_type, report_date, status, user_id, item_id, location_id) VALUES
('lost', CURRENT_DATE - INTERVAL 5 DAY, 'open', 1, 1, 1),
('found', CURRENT_DATE - INTERVAL 2 DAY, 'open', 2, 2, 2);

-- ===========================================================
-- END OF FILE
-- ===========================================================
