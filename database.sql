-- ============================================================
-- Employee Leave Management System - Database Setup
-- Database: MySQL
-- Created for: Final Year BCA Project
-- ============================================================

CREATE DATABASE IF NOT EXISTS leave_management;
USE leave_management;

-- ============================================================
-- TABLE: admin
-- Stores admin login credentials
-- ============================================================
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: employees
-- Stores all employee information
-- ============================================================
CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15),
    department VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    join_date DATE NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    annual_leave_balance INT DEFAULT 12,
    sick_leave_balance INT DEFAULT 8,
    casual_leave_balance INT DEFAULT 6,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: leaves
-- Stores all leave applications
-- ============================================================
CREATE TABLE IF NOT EXISTS leaves (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    leave_type ENUM('annual', 'sick', 'casual', 'maternity', 'paternity', 'unpaid') NOT NULL,
    from_date DATE NOT NULL,
    to_date DATE NOT NULL,
    total_days INT NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    admin_comment TEXT,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

-- ============================================================
-- TABLE: notifications
-- Stores employee notifications
-- ============================================================
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

-- ============================================================
-- DEFAULT ADMIN ACCOUNT
-- Username: admin | Password: admin123
-- (Password is MD5 hashed for simplicity in student projects)
-- ============================================================
INSERT INTO admin (username, email, password, full_name) VALUES
('admin', 'admin@leavemanager.com', MD5('admin123'), 'System Administrator');

-- ============================================================
-- SAMPLE EMPLOYEE DATA (password: emp123 for all)
-- ============================================================
INSERT INTO employees (employee_id, full_name, email, phone, department, position, password, join_date, annual_leave_balance, sick_leave_balance, casual_leave_balance) VALUES
('EMP001', 'Rahul Sharma', 'rahul@company.com', '9876543210', 'Information Technology', 'Software Developer', MD5('emp123'), '2022-01-15', 12, 8, 6),
('EMP002', 'Priya Patel', 'priya@company.com', '9876543211', 'Human Resources', 'HR Executive', MD5('emp123'), '2021-06-01', 10, 8, 4),
('EMP003', 'Amit Kumar', 'amit@company.com', '9876543212', 'Finance', 'Accountant', MD5('emp123'), '2023-03-20', 12, 8, 6),
('EMP004', 'Sneha Joshi', 'sneha@company.com', '9876543213', 'Marketing', 'Marketing Executive', MD5('emp123'), '2022-08-10', 11, 7, 5);

-- ============================================================
-- SAMPLE LEAVE DATA
-- ============================================================
INSERT INTO leaves (employee_id, leave_type, from_date, to_date, total_days, reason, status, admin_comment) VALUES
(1, 'annual', '2026-04-05', '2026-04-07', 3, 'Family vacation planned during festival.', 'pending', NULL),
(2, 'sick', '2026-03-20', '2026-03-21', 2, 'Fever and cold, doctor advised rest.', 'approved', 'Get well soon!'),
(3, 'casual', '2026-03-10', '2026-03-10', 1, 'Personal work at home.', 'rejected', 'Too many absences this month.'),
(4, 'annual', '2026-05-01', '2026-05-03', 3, 'Travelling to hometown for wedding.', 'pending', NULL);
