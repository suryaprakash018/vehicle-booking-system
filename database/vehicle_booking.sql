CREATE DATABASE IF NOT EXISTS vehicle_booking;
USE vehicle_booking;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS vehicles;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    vehicle_no VARCHAR(50) NOT NULL UNIQUE,
    type VARCHAR(80) NOT NULL,
    seats INT NOT NULL,
    price_per_day INT NOT NULL,
    availability_status VARCHAR(30) NOT NULL DEFAULT 'Available',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_vehicles_type_status_price (type, availability_status, price_per_day)
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    vehicle_id INT NOT NULL,
    pickup_date DATE NOT NULL,
    return_date DATE NOT NULL,
    pickup_location VARCHAR(150) NOT NULL,
    total_days INT NOT NULL,
    total_amount INT NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_bookings_vehicle_schedule (vehicle_id, status, pickup_date, return_date),
    INDEX idx_bookings_user_status (user_id, status),
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_vehicle FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
);

INSERT INTO admins (name, username, password) VALUES
('System Admin', 'admin', '$2y$10$B70as9rkCjhJqAgFm7.d4OPEFDYEt8BtA0tRiWxaF4fJ.yO1wTb3.');

INSERT INTO vehicles (name, brand, vehicle_no, type, seats, price_per_day, availability_status, description) VALUES
('Swift Dzire', 'Maruti Suzuki', 'WB-24A-1001', 'Sedan', 5, 2200, 'Available', 'Comfortable sedan for city rides and family trips.'),
('Innova Crysta', 'Toyota', 'WB-24B-2202', 'SUV', 7, 4200, 'Available', 'Spacious SUV ideal for group travel and long routes.'),
('Activa 6G', 'Honda', 'WB-24C-3030', 'Scooter', 2, 900, 'Available', 'Fuel-efficient scooter for local travel and quick bookings.');
