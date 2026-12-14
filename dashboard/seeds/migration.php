<?php
$conn = mysqli_connect("localhost", "root", "");

mysqli_query($conn, "DROP DATABASE IF EXISTS vms");
mysqli_query($conn, "CREATE DATABASE vms CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
mysqli_select_db($conn, "vms");

mysqli_query($conn, "CREATE TABLE adminlogin (
  id int PRIMARY KEY AUTO_INCREMENT,
  email varchar(50) UNIQUE,
  PASSWORD varchar(50)
)");

mysqli_query($conn, "CREATE TABLE parents (
  id int PRIMARY KEY AUTO_INCREMENT,
  full_name varchar(100) NOT NULL,
  email varchar(100) NOT NULL UNIQUE,
  phone varchar(20),
  address varchar(255),
  password varchar(255) NOT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp()
)");

mysqli_query($conn, "CREATE TABLE children (
  id int PRIMARY KEY AUTO_INCREMENT,
  parent_id int NOT NULL,
  child_name varchar(100) NOT NULL,
  date_of_birth date NOT NULL,
  gender varchar(20) NOT NULL,
  blood_group varchar(10),
  weight_kg decimal(5,2),
  notes_allergies text,
  created_at timestamp NOT NULL DEFAULT current_timestamp()
)");

mysqli_query($conn, "CREATE TABLE hospitals (
  id int PRIMARY KEY AUTO_INCREMENT,
  hospital_name varchar(150) NOT NULL,
  address varchar(255) NOT NULL,
  location_link text,
  email varchar(100) NOT NULL UNIQUE,
  password varchar(255) NOT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp()
)");

mysqli_query($conn, "CREATE TABLE vaccines (
  id int PRIMARY KEY AUTO_INCREMENT,
  vaccine_name varchar(120) NOT NULL,
  quantity_doses int NOT NULL DEFAULT 0,
  vaccine_status varchar(50) NOT NULL DEFAULT 'available',
  hospital_id int NOT NULL
)");

mysqli_query($conn, "CREATE TABLE bookings (
  id int PRIMARY KEY AUTO_INCREMENT,
  parent_name varchar(100) NOT NULL,
  child_name varchar(100) NOT NULL,
  vaccine_name varchar(120) NOT NULL,
  hospital_name varchar(150) NOT NULL,
  date date NOT NULL,
  status varchar(50) DEFAULT 'Pending'
)");

$admin_pass = sha1("admin123");
$user_pass = sha1("123456");

mysqli_query($conn, "INSERT INTO adminlogin (email, PASSWORD) VALUES
('admin@gmail.com', '$admin_pass')");

mysqli_query($conn, "INSERT INTO parents (id, full_name, email, phone, address, password) VALUES
(1, 'Parent A', 'parent.a@test.com', '03000000001', 'Test Address A', '$user_pass'),
(2, 'Parent B', 'parent.b@test.com', '03000000002', 'Test Address B', '$user_pass')");

mysqli_query($conn, "INSERT INTO children (id, parent_id, child_name, date_of_birth, gender, blood_group, weight_kg, notes_allergies) VALUES
(1, 1, 'Ali', CURDATE() - INTERVAL 2 YEAR, 'Male', 'B+', 12.50, 'None'),
(2, 1, 'Sara', CURDATE() - INTERVAL 3 MONTH, 'Female', 'A+', 6.00, 'None'),
(3, 2, 'Hamza', CURDATE() - INTERVAL 5 YEAR, 'Male', 'O+', 18.00, 'Egg allergy')");

mysqli_query($conn, "INSERT INTO hospitals (id, hospital_name, address, location_link, email, password) VALUES
(1, 'Aga Khan', 'National Stadium Rd, Karachi', 'https://maps.app.goo.gl/GqnfRz6TqEysT9hG9', 'aghakhan@gmail.com', '$user_pass'),
(2, 'Jinnah', 'Rafiqui Shaheed Rd, Karachi', 'https://maps.app.goo.gl/S87jM3nmhr6V4dW96', 'jinnah@gmail.com', '$user_pass'),
(3, 'Empty Test Hospital', 'Safe to edit or delete', NULL, 'empty@test.com', '$user_pass')");

mysqli_query($conn, "INSERT INTO vaccines (vaccine_name, quantity_doses, vaccine_status, hospital_id) VALUES
('Polio (OPV)', 120, 'available', 1),
('Hepatitis B', 8, 'low stock', 1),
('Measles', 0, 'unavailable', 1),
('BCG', 50, 'available', 1),
('Polio (OPV)', 85, 'available', 2),
('Typhoid', 30, 'available', 2)");

mysqli_query($conn, "INSERT INTO bookings (parent_name, child_name, vaccine_name, hospital_name, date, status) VALUES
('Parent A', 'Ali', 'BCG', 'Aga Khan', CURDATE() - INTERVAL 30 DAY, 'Vaccinated'),
('Parent A', 'Ali', 'Hepatitis B', 'Aga Khan', CURDATE() - INTERVAL 15 DAY, 'Not Vaccinated'),
('Parent B', 'Hamza', 'Typhoid', 'Jinnah', CURDATE() - INTERVAL 1 DAY, 'Vaccinated'),
('Parent A', 'Sara', 'Polio (OPV)', 'Aga Khan', CURDATE() + INTERVAL 7 DAY, 'Pending'),
('Parent A', 'Ali', 'Polio (OPV)', 'Jinnah', CURDATE() + INTERVAL 10 DAY, 'Approved'),
('Parent B', 'Hamza', 'Polio (OPV)', 'Aga Khan', CURDATE() + INTERVAL 14 DAY, 'Rejected')");

echo "Database setup completed.";
?>