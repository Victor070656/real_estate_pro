-- Real Estate Management System Database Schema
-- Database: real_estate_db

CREATE DATABASE IF NOT EXISTS real_estate_db;
USE real_estate_db;

-- Users Table (Admin, Agent, Buyer)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('admin', 'agent', 'buyer') DEFAULT 'buyer',
    profile_image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Property Categories Table
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Properties Table
CREATE TABLE properties (
    id INT PRIMARY KEY AUTO_INCREMENT,
    agent_id INT NOT NULL,
    category_id INT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    property_type ENUM('sale', 'rent') DEFAULT 'sale',
    price DECIMAL(12, 2) NOT NULL,
    bedrooms INT DEFAULT 0,
    bathrooms INT DEFAULT 0,
    sqft INT,
    location VARCHAR(200),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    zip VARCHAR(20),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    status ENUM('available', 'pending', 'sold', 'rented') DEFAULT 'available',
    featured BOOLEAN DEFAULT FALSE,
    views INT DEFAULT 0,
    year_built INT,
    parking_spaces INT DEFAULT 0,
    amenities TEXT, -- JSON format: ["Pool", "Gym", "Garden"]
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (agent_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_agent (agent_id),
    INDEX idx_category (category_id),
    INDEX idx_status (status),
    INDEX idx_featured (featured),
    INDEX idx_price (price),
    INDEX idx_city (city),
    INDEX idx_property_type (property_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Property Images Table
CREATE TABLE property_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    property_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    INDEX idx_property (property_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Inquiries Table
CREATE TABLE inquiries (
    id INT PRIMARY KEY AUTO_INCREMENT,
    property_id INT NOT NULL,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'responded', 'closed') DEFAULT 'new',
    agent_response TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_property (property_id),
    INDEX idx_user (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bookings Table (Property Viewings)
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    property_id INT NOT NULL,
    buyer_id INT NOT NULL,
    booking_date DATE NOT NULL,
    visit_time TIME NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'completed', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    agent_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_property (property_id),
    INDEX idx_buyer (buyer_id),
    INDEX idx_status (status),
    INDEX idx_booking_date (booking_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Favorites Table
CREATE TABLE favorites (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    property_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favorite (user_id, property_id),
    INDEX idx_user (user_id),
    INDEX idx_property (property_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Reviews Table (Optional - for future enhancement)
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    property_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review_text TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_property (property_id),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Default Categories
INSERT INTO categories (name, slug, description) VALUES
('Apartment', 'apartment', 'Modern apartments and flats'),
('House', 'house', 'Single and multi-family houses'),
('Villa', 'villa', 'Luxury villas and estates'),
('Commercial', 'commercial', 'Commercial properties and offices'),
('Land', 'land', 'Plots and land for development'),
('Condo', 'condo', 'Condominiums');

-- Insert Default Admin User
-- Password: admin123
INSERT INTO users (name, email, password, role, phone) VALUES
('Admin User', 'admin@realestate.com', 'admin123', 'admin', '+1234567890');

-- Insert Sample Agent
-- Password: agent123
INSERT INTO users (name, email, password, role, phone) VALUES
('John Smith', 'agent@realestate.com', 'agent123', 'agent', '+1234567891');

-- Insert Sample Buyer
-- Password: buyer123
INSERT INTO users (name, email, password, role, phone) VALUES
('Jane Doe', 'buyer@realestate.com', 'buyer123', 'buyer', '+1234567892');

-- Insert Sample Properties
INSERT INTO properties (agent_id, category_id, title, description, property_type, price, bedrooms, bathrooms, sqft, location, address, city, state, zip, status, featured, year_built, parking_spaces, amenities) VALUES
(2, 1, 'Modern Downtown Apartment', 'Stunning modern apartment in the heart of downtown with panoramic city views. Features high-end finishes and smart home technology.', 'sale', 450000.00, 2, 2, 1200, 'Downtown', '123 Main Street', 'New York', 'NY', '10001', 'available', TRUE, 2020, 1, '["Gym", "Pool", "Concierge", "Balcony"]'),
(2, 2, 'Luxury Family Home', 'Beautiful 4-bedroom family home with spacious backyard, modern kitchen, and close to top-rated schools.', 'sale', 750000.00, 4, 3, 2800, 'Suburbs', '456 Oak Avenue', 'Los Angeles', 'CA', '90001', 'available', TRUE, 2018, 2, '["Garden", "Garage", "Fireplace", "Patio"]'),
(2, 3, 'Beachfront Villa', 'Exclusive beachfront villa with private beach access, infinity pool, and breathtaking ocean views.', 'sale', 2500000.00, 5, 4, 4500, 'Beachfront', '789 Beach Road', 'Miami', 'FL', '33101', 'available', TRUE, 2021, 3, '["Pool", "Beach Access", "Wine Cellar", "Home Theater"]'),
(2, 4, 'Prime Commercial Space', 'Modern commercial office space in business district. Perfect for startups and established companies.', 'rent', 8000.00, 0, 2, 3000, 'Business District', '321 Business Plaza', 'Chicago', 'IL', '60601', 'available', FALSE, 2019, 10, '["Elevator", "Security", "Conference Rooms", "Cafeteria"]'),
(2, 1, 'Cozy Studio Apartment', 'Affordable studio apartment perfect for students or young professionals. Recently renovated.', 'rent', 1500.00, 1, 1, 600, 'University District', '555 College Street', 'Boston', 'MA', '02101', 'available', FALSE, 2015, 0, '["Laundry", "Internet", "Furnished"]');

-- Insert Sample Property Images (you'll need to add actual images to uploads/properties/)
INSERT INTO property_images (property_id, image_path, is_primary, display_order) VALUES
(1, 'uploads/properties/apartment1-1.jpg', TRUE, 1),
(1, 'uploads/properties/apartment1-2.jpg', FALSE, 2),
(2, 'uploads/properties/house1-1.jpg', TRUE, 1),
(2, 'uploads/properties/house1-2.jpg', FALSE, 2),
(3, 'uploads/properties/villa1-1.jpg', TRUE, 1),
(4, 'uploads/properties/commercial1-1.jpg', TRUE, 1),
(5, 'uploads/properties/studio1-1.jpg', TRUE, 1);

-- Insert Sample Inquiry
INSERT INTO inquiries (property_id, user_id, name, email, phone, message, status) VALUES
(1, 3, 'Jane Doe', 'buyer@realestate.com', '+1234567892', 'I am interested in viewing this property. Is it still available?', 'new');

-- Insert Sample Booking
INSERT INTO bookings (property_id, buyer_id, booking_date, visit_time, status, notes) VALUES
(1, 3, '2025-10-05', '14:00:00', 'pending', 'Please confirm availability for viewing');

-- Insert Sample Favorite
INSERT INTO favorites (user_id, property_id) VALUES
(3, 1),
(3, 2);
