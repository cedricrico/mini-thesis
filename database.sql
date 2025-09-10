-- Altiora Flight Booking System Database Schema
-- Create database
CREATE DATABASE IF NOT EXISTS altiora_flights;
USE altiora_flights;

-- Users table for authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    birthday DATE NOT NULL,
    password VARCHAR(255) NOT NULL,
    reset_token VARCHAR(64) NULL,
    reset_token_expires DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Airlines table
CREATE TABLE IF NOT EXISTS airlines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    airline_code VARCHAR(10) UNIQUE NOT NULL,
    airline_name VARCHAR(100) NOT NULL,
    logo_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Airports table
CREATE TABLE IF NOT EXISTS airports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    airport_code VARCHAR(10) UNIQUE NOT NULL,
    airport_name VARCHAR(100) NOT NULL,
    city VARCHAR(50) NOT NULL,
    country VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Flights table
CREATE TABLE IF NOT EXISTS flights (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flight_number VARCHAR(20) NOT NULL,
    airline_id INT NOT NULL,
    departure_airport_id INT NOT NULL,
    arrival_airport_id INT NOT NULL,
    departure_date DATE NOT NULL,
    departure_time TIME NOT NULL,
    arrival_date DATE NOT NULL,
    arrival_time TIME NOT NULL,
    duration_minutes INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    available_seats INT NOT NULL,
    total_seats INT NOT NULL,
    aircraft_type VARCHAR(50),
    status ENUM('scheduled', 'delayed', 'cancelled', 'completed') DEFAULT 'scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (airline_id) REFERENCES airlines(id),
    FOREIGN KEY (departure_airport_id) REFERENCES airports(id),
    FOREIGN KEY (arrival_airport_id) REFERENCES airports(id)
);

-- Bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    flight_id INT NOT NULL,
    booking_reference VARCHAR(20) UNIQUE NOT NULL,
    passenger_count INT NOT NULL DEFAULT 1,
    total_price DECIMAL(10,2) NOT NULL,
    booking_status ENUM('confirmed', 'cancelled', 'completed') DEFAULT 'confirmed',
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (flight_id) REFERENCES flights(id)
);

-- Insert sample airlines
INSERT INTO airlines (airline_code, airline_name, logo_url) VALUES
('AA', 'American Airlines', 'https://logos.com/american-airlines'),
('DL', 'Delta Air Lines', 'https://logos.com/delta'),
('UA', 'United Airlines', 'https://logos.com/united'),
('SW', 'Southwest Airlines', 'https://logos.com/southwest'),
('JB', 'JetBlue Airways', 'https://logos.com/jetblue'),
('AS', 'Alaska Airlines', 'https://logos.com/alaska');

-- Insert sample airports
INSERT INTO airports (airport_code, airport_name, city, country) VALUES
('JFK', 'John F. Kennedy International Airport', 'New York', 'USA'),
('LAX', 'Los Angeles International Airport', 'Los Angeles', 'USA'),
('ORD', 'O\'Hare International Airport', 'Chicago', 'USA'),
('MIA', 'Miami International Airport', 'Miami', 'USA'),
('DFW', 'Dallas/Fort Worth International Airport', 'Dallas', 'USA'),
('ATL', 'Hartsfield-Jackson Atlanta International Airport', 'Atlanta', 'USA'),
('SEA', 'Seattle-Tacoma International Airport', 'Seattle', 'USA'),
('BOS', 'Logan International Airport', 'Boston', 'USA'),
('SFO', 'San Francisco International Airport', 'San Francisco', 'USA'),
('LAS', 'McCarran International Airport', 'Las Vegas', 'USA');

-- Insert sample flights
INSERT INTO flights (flight_number, airline_id, departure_airport_id, arrival_airport_id, departure_date, departure_time, arrival_date, arrival_time, duration_minutes, price, available_seats, total_seats, aircraft_type) VALUES
('AA101', 1, 1, 2, '2024-02-15', '08:00:00', '2024-02-15', '11:30:00', 330, 299.99, 150, 180, 'Boeing 737'),
('DL205', 2, 2, 1, '2024-02-15', '14:00:00', '2024-02-15', '22:30:00', 330, 319.99, 120, 160, 'Airbus A320'),
('UA303', 3, 3, 4, '2024-02-16', '09:15:00', '2024-02-16', '12:45:00', 210, 249.99, 90, 140, 'Boeing 757'),
('SW404', 4, 4, 5, '2024-02-16', '16:30:00', '2024-02-16', '18:15:00', 105, 179.99, 110, 130, 'Boeing 737'),
('JB505', 5, 5, 6, '2024-02-17', '07:45:00', '2024-02-17', '09:30:00', 105, 199.99, 80, 100, 'Airbus A321'),
('AS606', 6, 6, 7, '2024-02-17', '11:00:00', '2024-02-17', '13:45:00', 165, 229.99, 70, 90, 'Boeing 737'),
('AA707', 1, 7, 8, '2024-02-18', '15:20:00', '2024-02-18', '20:10:00', 290, 279.99, 100, 120, 'Boeing 767'),
('DL808', 2, 8, 9, '2024-02-18', '06:30:00', '2024-02-18', '09:45:00', 195, 339.99, 60, 80, 'Airbus A330'),
('UA909', 3, 9, 10, '2024-02-19', '12:15:00', '2024-02-19', '13:30:00', 75, 159.99, 130, 150, 'Boeing 737'),
('SW010', 4, 10, 1, '2024-02-19', '18:45:00', '2024-02-19', '23:15:00', 270, 219.99, 95, 110, 'Boeing 737');

-- Create indexes for better performance
CREATE INDEX idx_flights_departure ON flights(departure_airport_id, departure_date);
CREATE INDEX idx_flights_arrival ON flights(arrival_airport_id, arrival_date);
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_bookings_user ON bookings(user_id);
CREATE INDEX idx_bookings_flight ON bookings(flight_id);