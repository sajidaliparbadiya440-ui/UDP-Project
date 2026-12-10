-- ============================================
-- SEED: 50 Additional Movies for Ticket Booking System
-- Run this after setup.sql and migrate_movies.sql
-- ============================================

USE ticket_booking_db;

-- ============================================
-- INSERT 50 Movie Events (category_id = 1 = Movies)
-- Using different venues: 1=Grand Auditorium, 5=Mini Auditorium
-- ============================================

INSERT INTO events (title, description, category_id, venue_id, event_date, event_time, price, total_seats, available_seats, image, status, featured) VALUES
-- 1
('Dune: Part Three', 'The epic conclusion of the Dune saga. Paul Atreides faces his ultimate destiny as war engulfs the known universe in this breathtaking sci-fi spectacle.', 1, 1, '2026-11-01', '18:00:00', 350.00, 500, 480, 'https://images.unsplash.com/photo-1534447677768-be436bb09401?w=600', 'active', 1),
-- 2
('Pushpa 3: The Rampage', 'Pushpa Raj returns with more power, more drama, and a story that will shake the foundations. The most anticipated Indian action film of the year.', 1, 1, '2026-11-02', '19:30:00', 280.00, 500, 470, 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=600', 'active', 1),
-- 3
('Oppenheimer: Director\'s Cut', 'Christopher Nolan\'s Academy Award-winning masterpiece returns with 30 minutes of unseen footage. Experience the birth of the atomic age like never before.', 1, 1, '2026-11-03', '20:00:00', 400.00, 500, 490, 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=600', 'active', 1),
-- 4
('KGF Chapter 3', 'Rocky Bhai is back! The king of the Kolar Gold Fields faces new enemies in this massive Kannada action blockbuster that redefined Indian cinema.', 1, 1, '2026-11-04', '18:30:00', 300.00, 500, 460, 'https://images.unsplash.com/photo-1535016120-3b7f89391bde?w=600', 'active', 1),
-- 5
('The Marvels: Endgame', 'Captain Marvel, Ms. Marvel, and Monica Rambeau unite for the biggest cosmic adventure yet. The fate of the multiverse hangs in the balance.', 1, 5, '2026-11-05', '17:00:00', 250.00, 150, 140, 'https://images.unsplash.com/photo-1612036782180-6f0b6cd846fe?w=600', 'active', 0),
-- 6
('Jawan 2', 'Shah Rukh Khan returns in this high-octane action thriller. A vigilante father fights against corruption with style, emotion, and explosive stunts.', 1, 1, '2026-11-06', '19:00:00', 300.00, 500, 485, 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=600', 'active', 1),
-- 7
('Deadpool vs Wolverine: Round 2', 'The merc with a mouth and the adamantium-clawed mutant are back for another hilarious, action-packed team-up across the multiverse.', 1, 1, '2026-11-07', '21:00:00', 320.00, 500, 475, 'https://images.unsplash.com/photo-1635805737707-575885ab0820?w=600', 'active', 0),
-- 8
('Stree 3', 'The horror-comedy franchise returns! The residents of Chanderi face a new supernatural threat that is more terrifying and hilarious than ever before.', 1, 5, '2026-11-08', '20:30:00', 200.00, 150, 130, 'https://images.unsplash.com/photo-1509281373149-e957c6296406?w=600', 'active', 0),
-- 9
('Avatar 3: The Seed Bearer', 'James Cameron takes us deeper into Pandora. Explore new biomes, meet new clans, and witness the most visually stunning film experience ever created.', 1, 1, '2026-11-09', '18:00:00', 450.00, 500, 500, 'https://images.unsplash.com/photo-1534447677768-be436bb09401?w=600', 'active', 1),
-- 10
('Baahubali 3: The Legend Continues', 'S.S. Rajamouli returns to the world of Mahishmati. A new chapter in the legendary saga that captivated millions worldwide.', 1, 1, '2026-11-10', '17:30:00', 350.00, 500, 495, 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=600', 'active', 1),
-- 11
('John Wick: Chapter 5', 'Keanu Reeves returns as the legendary hitman. Baba Yaga faces his most dangerous adversaries yet in this adrenaline-fueled action masterpiece.', 1, 1, '2026-11-11', '21:30:00', 300.00, 500, 480, 'https://images.unsplash.com/photo-1509281373149-e957c6296406?w=600', 'active', 0),
-- 12
('Kantara 2: The Return', 'Rishab Shetty returns with the sequel to the cultural phenomenon. Deeper mythology, breathtaking visuals, and the spirit of Panjurli rises again.', 1, 1, '2026-11-12', '18:00:00', 280.00, 500, 470, 'https://images.unsplash.com/photo-1535016120-3b7f89391bde?w=600', 'active', 1),
-- 13
('Inception 2: Dreamscape', 'Christopher Nolan revisits the world of dreams. New dreamers, deeper levels, and a mind-bending story that will leave you questioning reality.', 1, 1, '2026-11-13', '20:00:00', 380.00, 500, 490, 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=600', 'active', 1),
-- 14
('War 2', 'Hrithik Roshan and Tiger Shroff collide again in the most explosive action sequel Bollywood has ever seen. Stunts, speed, and spectacle redefined.', 1, 5, '2026-11-14', '19:30:00', 250.00, 150, 145, 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=600', 'active', 0),
-- 15
('Gladiator II', 'Ridley Scott\'s epic sequel. A new hero rises in the Colosseum to challenge the might of Rome in this sweeping historical action drama.', 1, 1, '2026-11-15', '18:30:00', 320.00, 500, 485, 'https://images.unsplash.com/photo-1534447677768-be436bb09401?w=600', 'active', 0),
-- 16
('Animal Park', 'Ranbir Kapoor returns in the explosive sequel to Animal. More intense, more dramatic, and more controversial than the original.', 1, 1, '2026-11-16', '19:00:00', 300.00, 500, 475, 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=600', 'active', 0),
-- 17
('Mission Impossible: Final Reckoning Part 2', 'Tom Cruise performs his most dangerous stunts yet in the epic conclusion to the MI saga. Edge-of-your-seat action guaranteed.', 1, 1, '2026-11-17', '20:30:00', 350.00, 500, 490, 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=600', 'active', 1),
-- 18
('Dangal 2', 'Aamir Khan returns with the inspiring sequel. A new generation of wrestlers, new challenges, and the same fighting spirit that won hearts worldwide.', 1, 5, '2026-11-18', '17:00:00', 220.00, 150, 140, 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=600', 'active', 0),
-- 19
('The Dark Knight Returns', 'A reimagining of Frank Miller\'s legendary Batman story. An aging Bruce Wayne dons the cape one last time to save Gotham from total destruction.', 1, 1, '2026-11-19', '21:00:00', 380.00, 500, 495, 'https://images.unsplash.com/photo-1531259683007-016a7b628fc3?w=600', 'active', 1),
-- 20
('Vikram 2', 'Kamal Haasan returns as the deadly agent. The Lokesh Cinematic Universe expands with more thrills, twists, and a stellar ensemble cast.', 1, 1, '2026-11-20', '18:00:00', 260.00, 500, 480, 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=600', 'active', 0),
-- 21
('Jurassic World: Extinction', 'Dinosaurs and humans coexist in chaos. The final chapter of the Jurassic saga delivers heart-pounding thrills and jaw-dropping visual effects.', 1, 1, '2026-11-21', '19:30:00', 300.00, 500, 470, 'https://images.unsplash.com/photo-1534447677768-be436bb09401?w=600', 'active', 0),
-- 22
('Brahmastra Part 2: Dev', 'The Astraverse saga continues. Ranbir Kapoor returns as Shiva to face an ancient evil that threatens to destroy all of creation.', 1, 1, '2026-11-22', '18:30:00', 280.00, 500, 490, 'https://images.unsplash.com/photo-1535016120-3b7f89391bde?w=600', 'active', 1),
-- 23
('Fast & Furious 11', 'The Toretto family embarks on their most global adventure yet. Fast cars, impossible heists, and the power of family drive this action extravaganza.', 1, 5, '2026-11-23', '20:00:00', 250.00, 150, 135, 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=600', 'active', 0),
-- 24
('Singham Again: The Roar', 'Ajay Devgn returns as the fearless cop Bajirao Singham. The Cop Universe grows bigger with explosive action and patriotic fervor.', 1, 1, '2026-11-24', '19:00:00', 260.00, 500, 480, 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=600', 'active', 0),
-- 25
('Blade Runner 2099', 'A new replicant hunter emerges in a dystopian future Los Angeles. Stunning visuals meet thought-provoking storytelling in this sci-fi noir masterpiece.', 1, 1, '2026-11-25', '21:30:00', 350.00, 500, 495, 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=600', 'active', 1),
-- 26
('Laal Singh Chaddha 2', 'The heartwarming journey continues. Aamir Khan takes us through more pivotal moments in Indian history through the eyes of a simple, kind man.', 1, 5, '2026-11-26', '17:30:00', 200.00, 150, 140, 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=600', 'active', 0),
-- 27
('Godzilla x Kong: The New Empire 2', 'The titans return! Godzilla and Kong face a prehistoric threat that could end all life on Earth. Monster action at its absolute finest.', 1, 1, '2026-11-27', '18:00:00', 320.00, 500, 485, 'https://images.unsplash.com/photo-1534447677768-be436bb09401?w=600', 'active', 0),
-- 28
('3 Idiots 2: The Reunion', 'Aamir Khan, R. Madhavan, and Sharman Joshi reunite for the long-awaited sequel. Rancho, Farhan, and Raju face life\'s new challenges with humor and heart.', 1, 1, '2026-11-28', '19:00:00', 280.00, 500, 470, 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=600', 'active', 1),
-- 29
('Harry Potter: The Cursed Child Part 1', 'The wizarding world returns to the big screen. Albus Potter\'s story begins in this spectacular adaptation of the beloved stage play.', 1, 1, '2026-11-29', '18:30:00', 400.00, 500, 500, 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=600', 'active', 1),
-- 30
('Salaar 2: Shouryanga Parvam', 'Prabhas returns as the fierce Deva in this pan-Indian action saga. Blood, brotherhood, and war define this epic conclusion.', 1, 1, '2026-11-30', '20:00:00', 300.00, 500, 490, 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=600', 'active', 0),
-- 31
('Toy Story 5', 'Woody, Buzz, and the gang are back! A heartwarming new adventure about growing up, letting go, and the magic of childhood memories.', 1, 5, '2026-12-01', '15:00:00', 200.00, 150, 145, 'https://images.unsplash.com/photo-1535016120-3b7f89391bde?w=600', 'active', 0),
-- 32
('Fighter 2', 'Hrithik Roshan soars back into the skies. India\'s bravest Air Force pilots face a new threat in this patriotic aerial action spectacular.', 1, 1, '2026-12-02', '19:30:00', 280.00, 500, 480, 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=600', 'active', 0),
-- 33
('The Matrix: Resurrections 2', 'Neo discovers deeper layers of the Matrix. Reality bends, agents evolve, and the war for human consciousness reaches its climax.', 1, 1, '2026-12-03', '21:00:00', 350.00, 500, 495, 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=600', 'active', 0),
-- 34
('Bhool Bhulaiyaa 3', 'Kartik Aaryan returns as Rooh Baba. More ghosts, more comedy, and more Manjulika madness in this blockbuster horror-comedy franchise.', 1, 5, '2026-12-04', '20:30:00', 220.00, 150, 130, 'https://images.unsplash.com/photo-1509281373149-e957c6296406?w=600', 'active', 0),
-- 35
('Star Wars: A New Dawn', 'A new era begins in the Star Wars galaxy. Fresh heroes, ancient Sith threats, and the Force awakens in ways never seen before.', 1, 1, '2026-12-05', '18:00:00', 380.00, 500, 490, 'https://images.unsplash.com/photo-1534447677768-be436bb09401?w=600', 'active', 1),
-- 36
('Dhoom 4', 'The heist franchise returns with bigger bikes, faster chases, and an impossible robbery that will keep you on the edge of your seat.', 1, 1, '2026-12-06', '19:00:00', 260.00, 500, 475, 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=600', 'active', 0),
-- 37
('Wonka 2: The Chocolate Kingdom', 'Timothée Chalamet returns as the young Willy Wonka. A magical, musical adventure into the enchanted world of chocolate and imagination.', 1, 5, '2026-12-07', '16:00:00', 200.00, 150, 145, 'https://images.unsplash.com/photo-1535016120-3b7f89391bde?w=600', 'active', 0),
-- 38
('Don 3', 'Ranveer Singh takes over the Don legacy. Style, swagger, and a criminal mastermind plot that spans continents in this slick action thriller.', 1, 1, '2026-12-08', '20:00:00', 300.00, 500, 485, 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=600', 'active', 0),
-- 39
('Inside Out 3', 'Riley is now in college! New emotions, new challenges, and a deeply moving story about growing up and finding your place in the world.', 1, 5, '2026-12-09', '15:30:00', 180.00, 150, 140, 'https://images.unsplash.com/photo-1535016120-3b7f89391bde?w=600', 'active', 0),
-- 40
('Kabir Singh 2', 'Shahid Kapoor returns in the controversial sequel. A story of redemption, second chances, and the thin line between love and obsession.', 1, 1, '2026-12-10', '19:30:00', 250.00, 500, 480, 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=600', 'active', 0),
-- 41
('Tenet 2: Inversion', 'Christopher Nolan bends time once more. The Protagonist discovers a new temporal threat that could unravel the fabric of spacetime itself.', 1, 1, '2026-12-11', '21:00:00', 380.00, 500, 495, 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=600', 'active', 1),
-- 42
('Hera Pheri 3', 'Akshay Kumar, Suniel Shetty, and Paresh Rawal reunite for the comedy event of the decade. Baburao, Raju, and Shyam are back with more chaos!', 1, 5, '2026-12-12', '18:00:00', 220.00, 150, 150, 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=600', 'active', 1),
-- 43
('Black Panther 3: Kingdom\'s Rise', 'Wakanda faces its greatest challenge yet. New heroes emerge, vibranium secrets are unveiled, and the legacy of T\'Challa lives on.', 1, 1, '2026-12-13', '18:30:00', 300.00, 500, 490, 'https://images.unsplash.com/photo-1612036782180-6f0b6cd846fe?w=600', 'active', 0),
-- 44
('Gadar 3', 'Tara Singh\'s legacy continues. A new generation fights for love and country in this patriotic action drama that will move you to tears.', 1, 1, '2026-12-14', '19:00:00', 250.00, 500, 480, 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=600', 'active', 0),
-- 45
('Spider-Man: Multiverse Saga', 'Tom Holland swings into the multiverse. Multiple Spider-People, epic villains, and a story that ties together everything in the MCU.', 1, 1, '2026-12-15', '20:00:00', 350.00, 500, 495, 'https://images.unsplash.com/photo-1635805737707-575885ab0820?w=600', 'active', 1),
-- 46
('PK 2', 'Aamir Khan returns as the lovable alien. This time, PK explores modern social media culture, misinformation, and humanity\'s obsession with technology.', 1, 5, '2026-12-16', '17:00:00', 220.00, 150, 145, 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=600', 'active', 0),
-- 47
('Guardians of the Galaxy 4', 'A new team of misfits forms to protect the galaxy. Cosmic adventures, killer soundtracks, and the heart that made the franchise beloved worldwide.', 1, 1, '2026-12-17', '19:30:00', 300.00, 500, 490, 'https://images.unsplash.com/photo-1612036782180-6f0b6cd846fe?w=600', 'active', 0),
-- 48
('Thugs of Hindostan 2: Redemption', 'Aamir Khan and Amitabh Bachchan return with a completely reimagined storyline. Pirates, adventure, and redemption on the high seas of India.', 1, 1, '2026-12-18', '18:00:00', 260.00, 500, 485, 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=600', 'active', 0),
-- 49
('The Conjuring 4: Last Rites', 'Ed and Lorraine Warren face their most terrifying case yet. Based on true events, this horror film will make you sleep with the lights on.', 1, 5, '2026-12-19', '22:00:00', 220.00, 150, 140, 'https://images.unsplash.com/photo-1509281373149-e957c6296406?w=600', 'active', 0),
-- 50
('Bahubali: Before the Beginning', 'The prequel to the Bahubali saga. Witness the rise of the Mahishmati empire, the origin of Sivagami, and the events that shaped history forever.', 1, 1, '2026-12-20', '18:30:00', 320.00, 500, 500, 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=600', 'active', 1);

-- ============================================
-- Now insert movie_details for all 50 new movies
-- We'll reference them by title match to get event_id
-- ============================================

-- We need the IDs of the newly inserted events. Using a procedure approach with variables.
-- Since direct title-to-id referencing isn't trivial in pure SQL inserts, 
-- we'll use INSERT...SELECT pattern

INSERT INTO movie_details (event_id, genre, language, duration_mins, director, cast_info, rating, imdb_score, trailer_url)
SELECT e.id, md.genre, md.language, md.duration_mins, md.director, md.cast_info, md.rating, md.imdb_score, md.trailer_url
FROM events e
JOIN (
    SELECT 'Dune: Part Three' AS title, 'Sci-Fi, Adventure, Drama' AS genre, 'English, Hindi' AS language, 170 AS duration_mins, 'Denis Villeneuve' AS director, 'Timothée Chalamet, Zendaya, Florence Pugh, Austin Butler' AS cast_info, 'U/A' AS rating, 8.9 AS imdb_score, '' AS trailer_url
    UNION ALL SELECT 'Pushpa 3: The Rampage', 'Action, Drama, Thriller', 'Telugu, Hindi, Tamil, Malayalam', 175, 'Sukumar', 'Allu Arjun, Rashmika Mandanna, Fahadh Faasil', 'U/A', 8.2, ''
    UNION ALL SELECT 'Oppenheimer: Director''s Cut', 'Drama, Biography, History', 'English', 210, 'Christopher Nolan', 'Cillian Murphy, Emily Blunt, Robert Downey Jr., Matt Damon', 'A', 8.6, ''
    UNION ALL SELECT 'KGF Chapter 3', 'Action, Drama, Thriller', 'Kannada, Hindi, Telugu, Tamil', 165, 'Prashanth Neel', 'Yash, Srinidhi Shetty, Raveena Tandon', 'U/A', 8.5, ''
    UNION ALL SELECT 'The Marvels: Endgame', 'Action, Sci-Fi, Adventure', 'English, Hindi', 148, 'Nia DaCosta', 'Brie Larson, Iman Vellani, Teyonah Parris', 'U/A', 7.5, ''
    UNION ALL SELECT 'Jawan 2', 'Action, Thriller, Drama', 'Hindi, Tamil, Telugu', 162, 'Atlee Kumar', 'Shah Rukh Khan, Nayanthara, Vijay Sethupathi', 'U/A', 8.0, ''
    UNION ALL SELECT 'Deadpool vs Wolverine: Round 2', 'Action, Comedy, Sci-Fi', 'English, Hindi', 135, 'Shawn Levy', 'Ryan Reynolds, Hugh Jackman, Emma Corrin', 'A', 8.3, ''
    UNION ALL SELECT 'Stree 3', 'Horror, Comedy', 'Hindi', 140, 'Amar Kaushik', 'Rajkummar Rao, Shraddha Kapoor, Pankaj Tripathi, Aparshakti Khurana', 'U/A', 7.8, ''
    UNION ALL SELECT 'Avatar 3: The Seed Bearer', 'Sci-Fi, Adventure, Fantasy', 'English, Hindi, Tamil, Telugu', 195, 'James Cameron', 'Sam Worthington, Zoe Saldaña, Sigourney Weaver', 'U/A', 8.8, ''
    UNION ALL SELECT 'Baahubali 3: The Legend Continues', 'Action, Drama, Fantasy', 'Telugu, Hindi, Tamil, Malayalam', 180, 'S.S. Rajamouli', 'Prabhas, Rana Daggubati, Anushka Shetty, Tamannaah', 'U/A', 8.7, ''
    UNION ALL SELECT 'John Wick: Chapter 5', 'Action, Thriller, Crime', 'English', 145, 'Chad Stahelski', 'Keanu Reeves, Donnie Yen, Laurence Fishburne', 'A', 8.1, ''
    UNION ALL SELECT 'Kantara 2: The Return', 'Action, Drama, Mythology', 'Kannada, Hindi, Telugu, Tamil', 160, 'Rishab Shetty', 'Rishab Shetty, Sapthami Gowda', 'U/A', 8.4, ''
    UNION ALL SELECT 'Inception 2: Dreamscape', 'Sci-Fi, Thriller, Action', 'English, Hindi', 165, 'Christopher Nolan', 'Leonardo DiCaprio, Tom Hardy, Elliot Page', 'U/A', 9.0, ''
    UNION ALL SELECT 'War 2', 'Action, Thriller', 'Hindi', 155, 'Siddharth Anand', 'Hrithik Roshan, Tiger Shroff, Kiara Advani', 'U/A', 7.6, ''
    UNION ALL SELECT 'Gladiator II', 'Action, Drama, History', 'English, Hindi', 158, 'Ridley Scott', 'Paul Mescal, Pedro Pascal, Denzel Washington, Connie Nielsen', 'U/A', 8.2, ''
    UNION ALL SELECT 'Animal Park', 'Action, Crime, Drama', 'Hindi', 185, 'Sandeep Reddy Vanga', 'Ranbir Kapoor, Anil Kapoor, Bobby Deol, Triptii Dimri', 'A', 7.4, ''
    UNION ALL SELECT 'Mission Impossible: Final Reckoning Part 2', 'Action, Adventure, Thriller', 'English, Hindi', 163, 'Christopher McQuarrie', 'Tom Cruise, Hayley Atwell, Simon Pegg, Ving Rhames', 'U/A', 8.5, ''
    UNION ALL SELECT 'Dangal 2', 'Drama, Sports, Biography', 'Hindi', 155, 'Nitesh Tiwari', 'Aamir Khan, Fatima Sana Shaikh, Sanya Malhotra', 'U', 8.0, ''
    UNION ALL SELECT 'The Dark Knight Returns', 'Action, Crime, Drama', 'English, Hindi', 170, 'Matt Reeves', 'Robert Pattinson, Bryan Cranston, Jeffrey Wright', 'U/A', 9.1, ''
    UNION ALL SELECT 'Vikram 2', 'Action, Thriller, Crime', 'Tamil, Hindi, Telugu', 165, 'Lokesh Kanagaraj', 'Kamal Haasan, Vijay Sethupathi, Fahadh Faasil', 'U/A', 8.3, ''
    UNION ALL SELECT 'Jurassic World: Extinction', 'Sci-Fi, Action, Adventure', 'English, Hindi', 142, 'Colin Trevorrow', 'Chris Pratt, Bryce Dallas Howard, Sam Neill', 'U/A', 7.2, ''
    UNION ALL SELECT 'Brahmastra Part 2: Dev', 'Action, Fantasy, Adventure', 'Hindi', 170, 'Ayan Mukerji', 'Ranbir Kapoor, Alia Bhatt, Ranveer Singh, Deepika Padukone', 'U/A', 7.8, ''
    UNION ALL SELECT 'Fast & Furious 11', 'Action, Crime, Thriller', 'English, Hindi', 138, 'Louis Leterrier', 'Vin Diesel, Jason Momoa, Brie Larson', 'U/A', 7.0, ''
    UNION ALL SELECT 'Singham Again: The Roar', 'Action, Drama', 'Hindi', 155, 'Rohit Shetty', 'Ajay Devgn, Deepika Padukone, Akshay Kumar, Ranveer Singh', 'U/A', 7.5, ''
    UNION ALL SELECT 'Blade Runner 2099', 'Sci-Fi, Thriller, Drama', 'English', 162, 'Denis Villeneuve', 'Ana de Armas, Ryan Gosling, Jared Leto', 'A', 8.6, ''
    UNION ALL SELECT 'Laal Singh Chaddha 2', 'Drama, Comedy, Romance', 'Hindi', 148, 'Advait Chandan', 'Aamir Khan, Kareena Kapoor Khan', 'U', 7.2, ''
    UNION ALL SELECT 'Godzilla x Kong: The New Empire 2', 'Sci-Fi, Action, Fantasy', 'English, Hindi', 125, 'Adam Wingard', 'Rebecca Hall, Brian Tyree Henry, Dan Stevens', 'U/A', 7.3, ''
    UNION ALL SELECT '3 Idiots 2: The Reunion', 'Comedy, Drama', 'Hindi', 160, 'Rajkumar Hirani', 'Aamir Khan, R. Madhavan, Sharman Joshi, Kareena Kapoor Khan', 'U', 8.8, ''
    UNION ALL SELECT 'Harry Potter: The Cursed Child Part 1', 'Fantasy, Adventure, Drama', 'English, Hindi', 155, 'David Yates', 'Daniel Radcliffe, Emma Watson, Rupert Grint', 'U/A', 9.0, ''
    UNION ALL SELECT 'Salaar 2: Shouryanga Parvam', 'Action, Thriller, Drama', 'Telugu, Hindi, Kannada, Tamil', 172, 'Prashanth Neel', 'Prabhas, Prithviraj Sukumaran, Shruti Haasan', 'U/A', 7.9, ''
    UNION ALL SELECT 'Toy Story 5', 'Animation, Comedy, Family', 'English, Hindi', 100, 'Pete Docter', 'Tom Hanks, Tim Allen, Annie Potts', 'U', 8.5, ''
    UNION ALL SELECT 'Fighter 2', 'Action, Drama, Patriotic', 'Hindi', 150, 'Siddharth Anand', 'Hrithik Roshan, Deepika Padukone, Anil Kapoor', 'U/A', 7.6, ''
    UNION ALL SELECT 'The Matrix: Resurrections 2', 'Sci-Fi, Action, Thriller', 'English', 148, 'Lana Wachowski', 'Keanu Reeves, Carrie-Anne Moss, Yahya Abdul-Mateen II', 'U/A', 7.8, ''
    UNION ALL SELECT 'Bhool Bhulaiyaa 3', 'Horror, Comedy', 'Hindi', 142, 'Anees Bazmee', 'Kartik Aaryan, Vidya Balan, Madhuri Dixit, Triptii Dimri', 'U/A', 7.5, ''
    UNION ALL SELECT 'Star Wars: A New Dawn', 'Sci-Fi, Action, Adventure', 'English, Hindi', 158, 'Taika Waititi', 'Daisy Ridley, Adam Driver, Oscar Isaac', 'U/A', 8.4, ''
    UNION ALL SELECT 'Dhoom 4', 'Action, Thriller, Crime', 'Hindi', 150, 'Vijay Krishna Acharya', 'Ranveer Singh, Hrithik Roshan, Katrina Kaif', 'U/A', 7.3, ''
    UNION ALL SELECT 'Wonka 2: The Chocolate Kingdom', 'Fantasy, Musical, Family', 'English, Hindi', 118, 'Paul King', 'Timothée Chalamet, Hugh Grant, Keegan-Michael Key', 'U', 7.8, ''
    UNION ALL SELECT 'Don 3', 'Action, Thriller, Crime', 'Hindi', 155, 'Farhan Akhtar', 'Ranveer Singh, Deepika Padukone, Priyanka Chopra', 'U/A', 7.9, ''
    UNION ALL SELECT 'Inside Out 3', 'Animation, Comedy, Drama', 'English, Hindi', 105, 'Kelsey Mann', 'Amy Poehler, Maya Hawke, Lewis Black', 'U', 8.6, ''
    UNION ALL SELECT 'Kabir Singh 2', 'Drama, Romance', 'Hindi', 158, 'Sandeep Reddy Vanga', 'Shahid Kapoor, Kiara Advani', 'A', 7.1, ''
    UNION ALL SELECT 'Tenet 2: Inversion', 'Sci-Fi, Action, Thriller', 'English, Hindi', 160, 'Christopher Nolan', 'John David Washington, Robert Pattinson, Elizabeth Debicki', 'U/A', 8.7, ''
    UNION ALL SELECT 'Hera Pheri 3', 'Comedy, Drama', 'Hindi', 145, 'Priyadarshan', 'Akshay Kumar, Suniel Shetty, Paresh Rawal, John Abraham', 'U', 8.2, ''
    UNION ALL SELECT 'Black Panther 3: Kingdom''s Rise', 'Action, Sci-Fi, Adventure', 'English, Hindi', 148, 'Ryan Coogler', 'Letitia Wright, Tenoch Huerta, Lupita Nyong''o', 'U/A', 7.9, ''
    UNION ALL SELECT 'Gadar 3', 'Action, Drama, Romance', 'Hindi', 155, 'Anil Sharma', 'Sunny Deol, Ameesha Patel, Utkarsh Sharma', 'U/A', 7.0, ''
    UNION ALL SELECT 'Spider-Man: Multiverse Saga', 'Action, Sci-Fi, Adventure', 'English, Hindi', 152, 'Jon Watts', 'Tom Holland, Tobey Maguire, Andrew Garfield, Zendaya', 'U/A', 9.1, ''
    UNION ALL SELECT 'PK 2', 'Comedy, Drama, Sci-Fi', 'Hindi', 148, 'Rajkumar Hirani', 'Aamir Khan, Anushka Sharma, Sanjay Dutt', 'U', 8.0, ''
    UNION ALL SELECT 'Guardians of the Galaxy 4', 'Action, Comedy, Sci-Fi', 'English, Hindi', 135, 'James Gunn', 'Chris Pratt, Dave Bautista, Zoe Saldaña, Karen Gillan', 'U/A', 8.3, ''
    UNION ALL SELECT 'Thugs of Hindostan 2: Redemption', 'Action, Adventure', 'Hindi', 160, 'Vijay Krishna Acharya', 'Aamir Khan, Amitabh Bachchan, Katrina Kaif', 'U/A', 7.2, ''
    UNION ALL SELECT 'The Conjuring 4: Last Rites', 'Horror, Thriller, Mystery', 'English, Hindi', 125, 'James Wan', 'Patrick Wilson, Vera Farmiga', 'A', 7.8, ''
    UNION ALL SELECT 'Bahubali: Before the Beginning', 'Action, Drama, Fantasy', 'Telugu, Hindi, Tamil, Malayalam', 175, 'S.S. Rajamouli', 'Prabhas, Anushka Shetty, Rana Daggubati', 'U/A', 8.9, ''
) AS md ON e.title = md.title
WHERE e.category_id = 1
AND e.id NOT IN (SELECT event_id FROM movie_details);

