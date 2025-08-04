-- database_setup.sql

-- 1. Create the Database
-- Only create if it doesn't already exist to avoid errors
CREATE DATABASE IF NOT EXISTS college_db;

-- 2. Select the Database to work with
USE college_db;

-- 3. Create the `users` Table
-- Drop the table if it already exists to allow for clean re-creation
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL
);

-- 4. Insert the 'HOD' Admin User
INSERT INTO users (username, password, role) VALUES ('HOD', '123', 'admin');