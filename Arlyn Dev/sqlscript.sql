-- Create database
CREATE DATABASE IF NOT EXISTS activity_db;

-- Use database
USE activity_db;

-- Create table
CREATE TABLE IF NOT EXISTS activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    officer_name VARCHAR(100) NOT NULL,
    activity_name VARCHAR(150) NOT NULL,
    activity_description TEXT NOT NULL,
    date_submitted TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
