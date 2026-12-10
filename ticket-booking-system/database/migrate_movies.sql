-- ============================================
-- MIGRATION: Add Movies & Extra Events Support
-- Run this in phpMyAdmin if DB already exists
-- ============================================

USE ticket_booking_db;

-- Create movie_details table
CREATE TABLE IF NOT EXISTS movie_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL UNIQUE,
    genre VARCHAR(200) DEFAULT 'Drama',
    language VARCHAR(100) DEFAULT 'Hindi',
    duration_mins INT DEFAULT 120,
    director VARCHAR(150),
    cast_info TEXT,
    rating VARCHAR(10) DEFAULT 'U/A',
    imdb_score DECIMAL(3,1) DEFAULT 0.0,
    trailer_url VARCHAR(500),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- More movie events (category_id = 1 = Movies)
INSERT INTO events (title, description, category_id, venue_id, event_date, event_time, price, total_seats, available_seats, image, status, featured) VALUES
('Spider-Man: Beyond the Spider-Verse', 'Miles Morales embarks on an epic adventure that takes him across the Multiverse. This animated masterpiece will leave you breathless.', 1, 1, '2026-11-05', '18:00:00', 300.00, 500, 490, 'https://images.unsplash.com/photo-1635805737707-575885ab0820?w=600', 'active', 1),
('Interstellar: IMAX Re-Release', 'Christopher Nolan\'s space epic returns to the big screen in full IMAX glory. Experience space travel, time dilation and love beyond the stars.', 1, 1, '2026-11-10', '20:00:00', 400.00, 500, 470, 'https://images.unsplash.com/photo-1419242902214-272b3f66ee7a?w=600', 'active', 1),
('Pathaan 2', 'Shah Rukh Khan returns as Pathaan in this high-octane action thriller with jaw-dropping stunts and an explosive storyline.', 1, 1, '2026-11-20', '19:30:00', 280.00, 500, 500, 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=600', 'active', 0),
('The Batman: Chapter 2', 'Robert Pattinson\'s brooding Dark Knight returns to battle a new threat in Gotham City in this gritty, atmospheric sequel.', 1, 1, '2026-12-01', '21:00:00', 350.00, 500, 480, 'https://images.unsplash.com/photo-1531259683007-016a7b628fc3?w=600', 'active', 1),
('RRR: Collector\'s Cut', 'SS Rajamouli\'s magnum opus returns with never-before-seen footage. Witness the legendary tale of Raju and Bheem like never before!', 1, 1, '2026-12-15', '17:00:00', 250.00, 500, 450, 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=600', 'active', 0);

-- More events (concerts, college, sports)
INSERT INTO events (title, description, category_id, venue_id, event_date, event_time, price, total_seats, available_seats, image, status, featured) VALUES
('Shreya Ghoshal Live in Concert', 'The Nightingale of Bollywood performs her greatest hits live. An unforgettable evening of melodies, emotions and magic.', 2, 2, '2026-11-08', '19:00:00', 1200.00, 1000, 600, 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=600', 'active', 1),
('EDM Night: Ultra Campus', 'India\'s biggest electronic music festival hits your campus. 8 hours of non-stop electronic dance music with top DJs from around the world.', 2, 2, '2026-11-22', '20:00:00', 800.00, 1000, 800, 'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=600', 'active', 1),
('Annual Cultural Fest - Rangmanch 2026', 'The grandest college cultural festival with dance, drama, music, fashion show, art exhibition, and food stalls for 3 days.', 5, 1, '2026-11-15', '10:00:00', 200.00, 500, 350, 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=600', 'active', 1),
('Inter-University Basketball Championship', 'Top university teams battle it out for the championship trophy. Fast-paced action, nail-biting moments, and great sportsmanship.', 3, 4, '2026-11-18', '14:00:00', 80.00, 2000, 1600, 'https://images.unsplash.com/photo-1546519638-68e109498ffc?w=600', 'active', 0),
('TEDx Campus 2026', 'Ideas worth spreading! Join us for an inspiring day of talks by thought leaders, entrepreneurs, innovators, and change-makers.', 5, 3, '2026-12-05', '09:30:00', 500.00, 200, 150, 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=600', 'active', 1);

-- Seed movie_details for existing movie (Avengers: Secret Wars = event_id 1)
INSERT IGNORE INTO movie_details (event_id, genre, language, duration_mins, director, cast_info, rating, imdb_score, trailer_url) VALUES
(1, 'Action, Sci-Fi, Adventure', 'English, Hindi', 180, 'Anthony & Joe Russo', 'Robert Downey Jr., Chris Evans, Scarlett Johansson, Benedict Cumberbatch', 'U/A', 9.2, 'https://www.youtube.com/embed/dQw4w9WgXcQ');

-- Note: After running this migration, manually add movie_details for new movie events
-- via Admin Panel > Manage Movies > Edit Movie Details
