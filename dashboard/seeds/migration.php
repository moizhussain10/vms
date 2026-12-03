<?php
// Database connection without selecting DB first
$conn = mysqli_connect("localhost", "root", "");

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

// 1. Create Database
$create_db = "CREATE DATABASE IF NOT EXISTS vms CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
mysqli_query($conn, $create_db);

// Select Database
mysqli_select_db($conn, "vms");

// 2. Create Tables
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS adminlogin (
  email varchar(50) DEFAULT NULL,
  PASSWORD varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS bookings (
  id int(11) NOT NULL AUTO_INCREMENT,
  parent_name varchar(100) NOT NULL,
  child_name varchar(100) NOT NULL,
  vaccine_name varchar(120) NOT NULL,
  hospital_name varchar(150) NOT NULL,
  date date NOT NULL,
  status varchar(50) DEFAULT 'Pending',
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS children (
  id int(11) NOT NULL AUTO_INCREMENT,
  parent_id int(11) NOT NULL,
  child_name varchar(100) NOT NULL,
  date_of_birth date NOT NULL,
  gender varchar(20) NOT NULL,
  blood_group varchar(10) DEFAULT NULL,
  weight_kg decimal(5,2) DEFAULT NULL,
  notes_allergies text DEFAULT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS hospitals (
  id int(11) NOT NULL AUTO_INCREMENT,
  hospital_name varchar(150) NOT NULL,
  address varchar(255) NOT NULL,
  location_link text DEFAULT NULL,
  email varchar(100) NOT NULL,
  password varchar(255) NOT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS parents (
  id int(11) NOT NULL AUTO_INCREMENT,
  full_name varchar(100) NOT NULL,
  email varchar(100) NOT NULL,
  phone varchar(20) DEFAULT NULL,
  address varchar(255) DEFAULT NULL,
  password varchar(255) NOT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS vaccines (
  id int(11) NOT NULL AUTO_INCREMENT,
  vaccine_name varchar(120) NOT NULL,
  quantity_doses int(11) NOT NULL DEFAULT 0,
  vaccine_status varchar(50) NOT NULL DEFAULT 'available',
  hospital_id int(11) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

// 3. Seed Default Data (password '123456' -> sha1: 7c4a8d09ca3762af61e59520943dc26494f8941b)
mysqli_query($conn, "INSERT IGNORE INTO adminlogin (email, PASSWORD) VALUES
('admin@gmail.com', 'admin123')");

mysqli_query($conn, "INSERT IGNORE INTO hospitals (id, hospital_name, address, location_link, email, password) VALUES
(1, 'agah khan', 'National Stadium Rd, Dawood Society Dawood CHS, Karachi, 74800', 'https://maps.app.goo.gl/GqnfRz6TqEysT9hG9', 'aghakhan@gmail.com', '7c4a8d09ca3762af61e59520943dc26494f8941b'),
(7, 'jinnah', 'Rafiqui, Sarwar Shaheed Rd, Karachi Cantonment, Karachi, 75510', 'https://maps.app.goo.gl/S87jM3nmhr6V4dW96', 'jinnah@gmail.com', '7c4a8d09ca3762af61e59520943dc26494f8941b'),
(8, 'liaquat national', 'National Stadium Rd, Liaquat National Hospital, Karachi, 74800', 'https://maps.app.goo.gl/mg1qpNrZc6UXQpZeA', 'liaquat@gmail.com', '7c4a8d09ca3762af61e59520943dc26494f8941b')");

mysqli_query($conn, "INSERT IGNORE INTO parents (id, full_name, email, phone, address, password) VALUES
(1, 'Moiz Hussain', 'moizh6000@gmail.com', '03142971773', 'tauheed comercial', '7c4a8d09ca3762af61e59520943dc26494f8941b'),
(3, 'ammar hussain', 'ammarhussain@gmail.com', '0354654164', 'ndiorehfowjepjwe', '7c4a8d09ca3762af61e59520943dc26494f8941b'),
(5, 'abc', 'abc@gmail.com', '03142971773', 'tauheed comercial', '7c4a8d09ca3762af61e59520943dc26494f8941b')");

mysqli_query($conn, "INSERT IGNORE INTO children (id, parent_id, child_name, date_of_birth, gender, blood_group, weight_kg, notes_allergies) VALUES
(2, 1, 'Moiz Hussain', '2016-01-23', 'Male', 'b positive', 40.00, 'ovnnviojpqjflnwvlwe'),
(3, 1, 'shahaza', '2006-05-24', 'Male', 'a positive', 50.00, 'headache'),
(4, 1, 'ali raza', '2013-02-24', 'Male', 'o positive', 80.00, 'alkjvwjfhiweaigu'),
(5, 5, 'ali raza', '2017-06-01', 'Male', 'b positive', 40.00, 'fyryiiyti')");

mysqli_query($conn, "INSERT IGNORE INTO vaccines (id, vaccine_name, quantity_doses, vaccine_status, hospital_id) VALUES
(1, 'Polio (OPV)', 120, 'available', 1),
(2, 'Hepatitis B', 8, 'low stock', 1),
(3, 'Measles', 0, 'unavailable', 1),
(4, 'BCG', 50, 'available', 1),
(5, 'Polio (OPV)', 85, 'available', 7),
(6, 'Hepatitis B', 6, 'low stock', 7),
(7, 'Typhoid', 30, 'available', 7),
(8, 'Polio (OPV)', 95, 'available', 8),
(9, 'Measles', 5, 'low stock', 8),
(10, 'BCG', 0, 'unavailable', 8)");

mysqli_query($conn, "INSERT IGNORE INTO bookings (id, parent_name, child_name, vaccine_name, hospital_name, date, status) VALUES
(1, 'Moiz Hussain', 'ali raza', 'Polio', 'agah khan', '2026-12-01', 'Pending'),
(2, 'abc', 'ali raza', 'Polio (OPV)', 'agah khan', '2026-12-09', 'Pending'),
(3, 'Moiz Hussain', 'shahaza', 'Polio (OPV)', 'agah khan', '2026-12-23', 'Pending')");

echo "Database, tables, and default data created successfully!";
?>