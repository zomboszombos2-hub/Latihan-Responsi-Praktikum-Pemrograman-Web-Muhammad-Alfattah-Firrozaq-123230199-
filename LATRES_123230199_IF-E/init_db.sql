-- Run this SQL to create database and tables
CREATE DATABASE IF NOT EXISTS airline_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE airline_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS flights (
  id INT AUTO_INCREMENT PRIMARY KEY,
  flight_code VARCHAR(50) NOT NULL,
  origin VARCHAR(100) NOT NULL,
  destination VARCHAR(100) NOT NULL,
  departure DATETIME NOT NULL,
  seats INT NOT NULL DEFAULT 100,
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  flight_id INT NOT NULL,
  seats_booked INT NOT NULL DEFAULT 1,
  booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (flight_id) REFERENCES flights(id) ON DELETE CASCADE
);

/* create a default admin user:
   username: admin
   password: admin123
*/
INSERT INTO users (username, password, role)
SELECT 'admin', '$2y$10$wH0X2Q3Tlq2Y/3gk0r1QFe9W6YgQ2L6J7s6S5vU5nE0s7gq8K1Z6G', 'admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username='admin');