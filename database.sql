-- Employee Management System Database Schema
-- Run this script to create the database and table

-- Create database
CREATE DATABASE IF NOT EXISTS employee_management;

-- Use the database
USE employee_management;

-- Create employees table
CREATE TABLE IF NOT EXISTS employees (
    employee_id INT AUTO_INCREMENT PRIMARY KEY,
    employee_name VARCHAR(255) NOT NULL,
    employee_phone VARCHAR(20) NOT NULL,
    employee_email VARCHAR(255),
    employee_department VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert some sample data
INSERT INTO employees (employee_name, employee_phone, employee_email, employee_department) VALUES
('John Doe', '+233501234567', 'john.doe@company.com', 'IT'),
('Jane Smith', '+233502345678', 'jane.smith@company.com', 'HR'),
('Michael Johnson', '+233503456789', 'michael.j@company.com', 'Finance'),
('Sarah Williams', '+233504567890', 'sarah.w@company.com', 'Marketing'),
('David Brown', '+233505678901', 'david.b@company.com', 'Operations');

-- Create index for faster searches
CREATE INDEX idx_employee_name ON employees(employee_name);
CREATE INDEX idx_employee_department ON employees(employee_department);