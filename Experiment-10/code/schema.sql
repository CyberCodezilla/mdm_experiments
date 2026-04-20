CREATE DATABASE IF NOT EXISTS mini_project_db;
USE mini_project_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  city VARCHAR(120) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO users (id, name, email, city) VALUES
(1, 'Sahil Rane', 'sahil@example.com', 'Pune'),
(2, 'Aditi Sharma', 'aditi@example.com', 'Mumbai'),
(3, 'Rohan Patil', 'rohan@example.com', 'Nashik');
