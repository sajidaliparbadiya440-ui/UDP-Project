-- ============================================
-- TICKET BOOKING SYSTEM - Database Setup
-- College Project
-- ============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS ticket_booking_db;
USE ticket_booking_db;

-- ============================================
-- Drop existing tables (in correct order)
-- ============================================
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS venues;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS users;

-- ============================================
-- 1. Users Table
-- ============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 2. Categories Table
-- ============================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(50) DEFAULT 'fa-tag',
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 3. Venues Table
-- ============================================
CREATE TABLE venues (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    location VARCHAR(255) NOT NULL,
    capacity INT NOT NULL DEFAULT 100,
    description TEXT,
    image VARCHAR(500),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 4. Events Table
-- ============================================
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    category_id INT,
    venue_id INT,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total_seats INT NOT NULL DEFAULT 100,
    available_seats INT NOT NULL DEFAULT 100,
    image VARCHAR(500),
    status ENUM('active', 'cancelled', 'completed') DEFAULT 'active',
    featured TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (venue_id) REFERENCES venues(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 5. Bookings Table
-- ============================================
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_ref VARCHAR(20) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    num_tickets INT NOT NULL DEFAULT 1,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('confirmed', 'cancelled', 'pending') DEFAULT 'pending',
    booking_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 6. Payments Table
-- ============================================
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    method ENUM('card', 'upi', 'netbanking') NOT NULL,
    status ENUM('success', 'failed', 'pending') DEFAULT 'pending',
    transaction_id VARCHAR(50),
    payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 7. Contact Messages Table
-- ============================================
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- INDEXES for better performance
-- ============================================
CREATE INDEX idx_events_date ON events(event_date);
CREATE INDEX idx_events_status ON events(status);
CREATE INDEX idx_events_category ON events(category_id);
CREATE INDEX idx_bookings_user ON bookings(user_id);
CREATE INDEX idx_bookings_event ON bookings(event_id);
CREATE INDEX idx_bookings_status ON bookings(status);
CREATE INDEX idx_bookings_ref ON bookings(booking_ref);
CREATE INDEX idx_payments_booking ON payments(booking_id);

-- ============================================
-- SEED DATA
-- ============================================

-- Admin User (password: admin123)
INSERT INTO users (name, email, phone, password, role) VALUES
('Admin', 'admin@ticketbook.com', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('John Doe', 'john@example.com', '9876543211', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
('Jane Smith', 'jane@example.com', '9876543212', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Categories
INSERT INTO categories (name, icon, description) VALUES
('Movies', 'fa-film', 'Latest blockbuster movies and premieres'),
('Concerts', 'fa-music', 'Live music performances and concerts'),
('Sports', 'fa-futbol', 'Sports events and tournaments'),
('Theater', 'fa-masks-theater', 'Stage plays and drama performances'),
('College Events', 'fa-graduation-cap', 'College fests, seminars, and workshops');

-- Venues
INSERT INTO venues (name, location, capacity, description) VALUES
('Grand Auditorium', 'Main Campus, Block A', 500, 'The largest auditorium on campus with state-of-the-art sound system and projection facilities.'),
('Open Air Theater', 'Campus Ground, Near Library', 1000, 'Beautiful open-air venue perfect for concerts and large gatherings.'),
('Seminar Hall', 'Academic Block B, 2nd Floor', 200, 'Modern seminar hall equipped with multimedia facilities.'),
('Sports Complex', 'University Sports Ground', 2000, 'Multi-purpose sports complex with indoor and outdoor facilities.'),
('Mini Auditorium', 'Student Center, Ground Floor', 150, 'Cozy auditorium ideal for small performances and presentations.');

-- Events (using dates in the future)
INSERT INTO events (title, description, category_id, venue_id, event_date, event_time, price, total_seats, available_seats, image, status, featured) VALUES
('Avengers: Secret Wars', 'The ultimate Marvel movie experience! Watch the most anticipated superhero movie of the decade on the big screen.', 1, 1, '2026-08-15', '18:30:00', 250.00, 500, 485, 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=600', 'active', 1),
('Arijit Singh Live', 'Experience the magic of Arijit Singh live in concert. An evening of soulful melodies and unforgettable music.', 2, 2, '2026-08-20', '19:00:00', 1500.00, 1000, 750, 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=600', 'active', 1),
('Inter-College Cricket Tournament', 'Annual inter-college cricket championship. Cheer for your favorite team in this exciting tournament.', 3, 4, '2026-08-25', '09:00:00', 100.00, 2000, 1800, 'https://images.unsplash.com/photo-1531415074968-036ba1b575da?w=600', 'active', 1),
('Shakespeare: Hamlet', 'A stunning theatrical performance of Shakespeare\'s masterpiece Hamlet by the college drama club.', 4, 5, '2026-09-01', '17:00:00', 200.00, 150, 120, 'https://images.unsplash.com/photo-1507676184212-d03ab07a01bf?w=600', 'active', 0),
('TechFest 2026', 'Annual technology festival featuring hackathons, workshops, tech talks, and exciting competitions.', 5, 1, '2026-09-10', '10:00:00', 300.00, 500, 400, 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600', 'active', 1),
('Stand-Up Comedy Night', 'A hilarious evening of stand-up comedy featuring the best college comedians and a surprise guest.', 4, 5, '2026-09-15', '20:00:00', 150.00, 150, 130, 'https://images.unsplash.com/photo-1527224857830-43a7acc85260?w=600', 'active', 0),
('Classical Dance Recital', 'An enchanting evening of Bharatanatyam and Kathak performances by renowned dancers.', 4, 1, '2026-09-20', '18:00:00', 350.00, 500, 450, 'https://images.unsplash.com/photo-1508700929628-666bc8bd84ea?w=600', 'active', 1),
('Football Championship', 'Inter-university football championship finals. Witness the clash of titans on the field.', 3, 4, '2026-09-25', '16:00:00', 75.00, 2000, 1500, 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=600', 'active', 0),
('Science Exhibition', 'Annual science exhibition showcasing innovative projects and research by students across departments.', 5, 3, '2026-10-05', '09:00:00', 50.00, 200, 180, 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=600', 'active', 0),
('Rock Band Night', 'An electrifying night of rock music featuring the top college bands and a headliner performance.', 2, 2, '2026-10-10', '19:30:00', 500.00, 1000, 900, 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=600', 'active', 1);

-- Sample Bookings
INSERT INTO bookings (booking_ref, user_id, event_id, num_tickets, total_amount, status) VALUES
('TKT-2026-000001', 2, 1, 2, 500.00, 'confirmed'),
('TKT-2026-000002', 2, 2, 1, 1500.00, 'confirmed'),
('TKT-2026-000003', 3, 1, 3, 750.00, 'confirmed'),
('TKT-2026-000004', 3, 5, 2, 600.00, 'pending');

-- Sample Payments
INSERT INTO payments (booking_id, amount, method, status, transaction_id) VALUES
(1, 500.00, 'upi', 'success', 'TXN-UPI-20260721-001'),
(2, 1500.00, 'card', 'success', 'TXN-CARD-20260721-002'),
(3, 750.00, 'netbanking', 'success', 'TXN-NB-20260721-003'),
(4, 600.00, 'upi', 'pending', 'TXN-UPI-20260721-004');

-- Sample Contact Messages
INSERT INTO contact_messages (name, email, subject, message, is_read) VALUES
('Rahul Kumar', 'rahul@example.com', 'Event Inquiry', 'I wanted to know if there are any discounts available for group bookings for TechFest 2026?', 0),
('Priya Sharma', 'priya@example.com', 'Feedback', 'The website is amazing! Really enjoyed booking tickets for the concert. Great work!', 1);
