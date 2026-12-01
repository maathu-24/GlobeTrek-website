-- GlobeTrek Adventures Database
-- Import this in phpMyAdmin (WAMP) before running the site

CREATE DATABASE IF NOT EXISTS globetrek;
USE globetrek;

-- ============================
-- USERS (customers, staff, admin)
-- ============================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('customer','staff','admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================
-- TOUR PACKAGES
-- ============================
CREATE TABLE packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    description TEXT,
    activities TEXT,
    price DECIMAL(10,2) NOT NULL,
    duration_days INT NOT NULL,
    image VARCHAR(255) DEFAULT 'default-package.jpg',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- ============================
-- ACCOMMODATION
-- ============================
CREATE TABLE accommodations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    location VARCHAR(100) NOT NULL,
    type VARCHAR(50),
    price_per_night DECIMAL(10,2) NOT NULL,
    description TEXT,
    image VARCHAR(255) DEFAULT 'default-hotel.jpg'
);

-- ============================
-- TRANSPORT
-- ============================
CREATE TABLE transport (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_type VARCHAR(50) NOT NULL,
    provider VARCHAR(100) NOT NULL,
    route VARCHAR(150),
    price DECIMAL(10,2) NOT NULL,
    description TEXT
);

-- ============================
-- TRAVEL GUIDES
-- ============================
CREATE TABLE travel_guides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    destination VARCHAR(100),
    content TEXT,
    image VARCHAR(255) DEFAULT 'default-guide.jpg'
);

-- ============================
-- BOOKINGS
-- ============================
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    package_id INT NOT NULL,
    travel_date DATE NOT NULL,
    num_people INT NOT NULL DEFAULT 1,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Confirmed','Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (package_id) REFERENCES packages(id)
);

-- ============================
-- CUSTOMER QUERIES
-- ============================
CREATE TABLE queries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150),
    message TEXT NOT NULL,
    reply TEXT,
    status ENUM('Open','Answered') DEFAULT 'Open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ============================
-- SAMPLE DATA
-- ============================

-- Default admin account (password: admin123)
INSERT INTO users (full_name, email, password, role) VALUES
('System Admin', 'admin@globetrek.com', '$2y$10$1x1MvfC1v3Q1o0eqR9Yz7uJ8h1kY0m4F1kZ6l1c6z8pQd6ZC0s5G6', 'admin');
-- NOTE: run reset-admin-password.php once (included) to set this hash correctly for your PHP version.

INSERT INTO packages (title, destination, description, activities, price, duration_days) VALUES
('Kandy Cultural Escape', 'Kandy, Sri Lanka', 'Explore the hill capital, sacred temples and lush botanical gardens.', 'Temple of the Tooth, Peradeniya Gardens, Cultural dance show', 150.00, 3),
('Ella Hill Country Adventure', 'Ella, Sri Lanka', 'Trekking and scenic train rides through tea country.', 'Nine Arch Bridge, Little Adam''s Peak, Tea factory visit', 180.00, 4),
('Southern Beach Getaway', 'Mirissa, Sri Lanka', 'Relax on golden beaches and go whale watching.', 'Whale watching, Snorkeling, Beach bonfire', 120.00, 3),
('Sigiriya Heritage Tour', 'Sigiriya, Sri Lanka', 'Climb the ancient rock fortress and explore nearby ruins.', 'Sigiriya Rock, Dambulla Cave Temple, Village tour', 160.00, 2);

INSERT INTO accommodations (name, location, type, price_per_night, description) VALUES
('Hill Green Resort', 'Kandy', 'Resort', 45.00, 'Comfortable resort with mountain views and pool.'),
('Ella Nature Villas', 'Ella', 'Villa', 60.00, 'Boutique villas overlooking the valley.'),
('Mirissa Beach Cabanas', 'Mirissa', 'Cabana', 35.00, 'Beachfront cabanas steps from the ocean.');

INSERT INTO transport (vehicle_type, provider, route, price, description) VALUES
('Air-conditioned Van', 'GlobeTrek Transport', 'Colombo - Kandy - Ella', 80.00, 'Private van with driver for up to 8 passengers.'),
('Tuk Tuk Tour', 'Local Partner Fleet', 'Within city limits', 25.00, 'Half-day tuk tuk hire with guide.'),
('Train Ticket (1st Class)', 'Sri Lanka Railways', 'Kandy - Ella', 15.00, 'Scenic first class observation car seat.');

INSERT INTO travel_guides (title, destination, content) VALUES
('Best Time to Visit Sri Lanka', 'Sri Lanka', 'The best time to visit is from December to March for the west and south coasts, and from May to September for the east coast.'),
('Packing Tips for Hill Country', 'Ella / Kandy', 'Pack light layers, a rain jacket, and comfortable walking shoes as the hill country can be cool and rainy.');
