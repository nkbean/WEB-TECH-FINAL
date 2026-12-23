CREATE DATABASE IF NOT EXISTS bhromon_sathi;

USE bhromon_sathi;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role VARCHAR(20) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL DEFAULT '',
    phone VARCHAR(11) NOT NULL DEFAULT '',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS hotels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_id VARCHAR(20) NOT NULL UNIQUE,
    hotel_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(11) NOT NULL,
    address VARCHAR(255) NOT NULL,
    website VARCHAR(255) NOT NULL DEFAULT '',
    license VARCHAR(50) NOT NULL DEFAULT '',
    postal_code VARCHAR(4) NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_id VARCHAR(20) NOT NULL,
    room_name VARCHAR(100) NOT NULL,
    room_type VARCHAR(20) NOT NULL,
    price INT NOT NULL,
    guests INT NOT NULL,
    available INT NOT NULL,
    facilities VARCHAR(200) NOT NULL,
    description TEXT NOT NULL
);

INSERT INTO users (role, username, password, full_name, email, phone) VALUES
('Traveller', 'shahriar', '$2y$10$JrXPYJq1EaMc/tKwYP6VFuCQmkSqJHRoEox4JgWpaez7nWIPJNy/W', 'Shahriar Amin', 'shahriar@aiub.edu', '01712345678'),
('Hotel Manager', 'HTL-1024', '$2y$10$Onvo8XyQMuX8FIqTaK6LWOFbLjNbOw3cNmIBfgnr5tMdcOxeK2Yqq', 'Hotel Sea Pearl', 'info@seapearl.com', '01812345678'),
('Admin', 'admin', '$2y$10$ablHzmJBrQadxKyBHvpZLe1fK4fWAlU2Ny2EuP.UmBKGZhHfNnNKS', 'Admin', 'admin@bhromonsathi.com', '01912345678');

INSERT INTO hotels (hotel_id, hotel_name, email, phone, address, website, license, postal_code) VALUES
('HTL-1024', 'Hotel Sea Pearl', 'info@seapearl.com', '01812345678', 'Kolatoli Road, Cox''s Bazar', 'https://seapearl.com', 'LIC-55021', '4700');

INSERT INTO rooms (hotel_id, room_name, room_type, price, guests, available, facilities, description) VALUES
('HTL-1024', 'Deluxe Sea View', 'Deluxe', 6500, 2, 8, 'AC, WiFi, Sea View', 'Large room with a balcony facing the sea'),
('HTL-1024', 'Family Suite', 'Suite', 9800, 4, 5, 'AC, WiFi, Breakfast', 'Two bedrooms and a sitting area for families'),
('HTL-1024', 'Standard Double', 'Standard', 3800, 2, 12, 'AC, WiFi', 'Simple and clean room with a double bed');
