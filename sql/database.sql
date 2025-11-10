-- Create database
CREATE DATABASE IF NOT EXISTS employee_mgmt CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;


-- Departments table
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

-- Employees table
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100),
    email VARCHAR(150),
    phone VARCHAR(10),
    department_id INT NULL,
    position VARCHAR(100),
    hire_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

-- Admins table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default departments
INSERT INTO departments (name) VALUES ('HR'), ('Engineering'), ('Sales'), ('Finance');

-- Insert default admin user
-- Username: admin
-- Password: Pranita123
INSERT INTO admins (username, password_hash)
VALUES ('admin', '$2y$10$Yj1gkrXl6GtlyQSjPtMmp.EVde2N1fiHLnSwnmR47/0RXnBRGwmgm');
