CREATE DATABASE IF NOT EXISTS demo_project;
USE demo_project;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    name VARCHAR(100),
    gender VARCHAR(10),
    email VARCHAR(100),
    can_view TINYINT(1) DEFAULT 0,
    can_edit TINYINT(1) DEFAULT 0
);

INSERT INTO users (username, password, role, name, gender, email, can_view, can_edit) VALUES
('admin', 'admin123', 'admin', 'Super Admin', 'Male', 'admin@demo.com', 1, 1),
('user1', 'user123', 'user', 'John Doe', 'Male', 'john@demo.com', 1, 0),
('user2', 'user123', 'user', 'Jane Smith', 'Female', 'jane@demo.com', 0, 0);