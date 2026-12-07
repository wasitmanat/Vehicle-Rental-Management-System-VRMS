-- VRMS database. Import in phpMyAdmin (Import tab) or run the SQL tab.
CREATE DATABASE IF NOT EXISTS vehicle_rental_db;
USE vehicle_rental_db;

DROP TABLE IF EXISTS returns;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS vehicles;

CREATE TABLE vehicles (
  vehicle_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  category ENUM('car','motorcycle') NOT NULL,
  brand VARCHAR(50) NOT NULL,
  model VARCHAR(50) NOT NULL,
  registration_no VARCHAR(30) NOT NULL UNIQUE,
  rent_per_day DECIMAL(10,2) NOT NULL,
  status ENUM('available','unavailable') NOT NULL DEFAULT 'available',
  image VARCHAR(255) DEFAULT NULL,
  description TEXT
) ENGINE=InnoDB;

CREATE TABLE customers (
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE bookings (
  booking_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  vehicle_id INT NOT NULL,
  pickup_date DATE NOT NULL,
  return_date DATE NOT NULL,
  total_days INT NOT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  status ENUM('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(customer_id),
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(vehicle_id)
) ENGINE=InnoDB;

CREATE TABLE payments (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL,
  transaction_id VARCHAR(50) NOT NULL UNIQUE,
  amount DECIMAL(10,2) NOT NULL,
  payment_method ENUM('bKash','Nagad','Card') NOT NULL,
  payment_status ENUM('paid','pending','failed') NOT NULL DEFAULT 'pending',
  payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id) REFERENCES bookings(booking_id)
) ENGINE=InnoDB;

CREATE TABLE returns (
  return_id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL UNIQUE,
  actual_return_date DATE NOT NULL,
  vehicle_condition ENUM('good','minor damage','major damage') NOT NULL DEFAULT 'good',
  remarks VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (booking_id) REFERENCES bookings(booking_id)
) ENGINE=InnoDB;

INSERT INTO vehicles (name, category, brand, model, registration_no, rent_per_day, image, description) VALUES
('Toyota Axio', 'car', 'Toyota', '2018', 'DHAKA-METRO-GA-11-1001', 4500.00, '', 'Comfortable sedan, great for city trips and small families.'),
('Toyota Noah', 'car', 'Toyota', '2017', 'DHAKA-METRO-GA-12-2002', 6500.00, '', '7-seater microbus, ideal for family outings.'),
('Honda Civic', 'car', 'Honda', '2019', 'DHAKA-METRO-GA-13-3003', 6000.00, '', 'Sporty sedan with a smooth ride and good mileage.'),
('Toyota Premio', 'car', 'Toyota', '2016', 'DHAKA-METRO-GA-14-4004', 5000.00, '', 'Spacious sedan with premium interior.'),
('Yamaha FZS V3', 'motorcycle', 'Yamaha', '2022', 'DHAKA-METRO-LA-15-5005', 1500.00, '', 'Stylish 150cc street bike, easy to ride.'),
('Honda CB Hornet', 'motorcycle', 'Honda', '2021', 'DHAKA-METRO-LA-16-6006', 1600.00, '', 'Powerful 160cc bike for city and highway.'),
('Suzuki Gixxer', 'motorcycle', 'Suzuki', '2022', 'DHAKA-METRO-LA-17-7007', 1400.00, '', 'Lightweight 155cc bike with great fuel economy.'),
('Bajaj Pulsar 150', 'motorcycle', 'Bajaj', '2020', 'DHAKA-METRO-LA-18-8008', 1200.00, '', 'Reliable everyday commuter motorcycle.');
