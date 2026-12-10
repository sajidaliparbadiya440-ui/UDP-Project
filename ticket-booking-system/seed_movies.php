<?php
// Quick seed script for movie_details - run once then delete
require_once 'config/database.php';

// Seed movie details for all movie events that don't have them yet
$moviesQuery = "SELECT e.id, e.title FROM events e 
                LEFT JOIN movie_details md ON e.id = md.event_id 
                WHERE e.category_id = 1 AND md.id IS NULL";
$moviesResult = $conn->query($moviesQuery);

$movieData = [
    'Spider-Man: Beyond the Spider-Verse' => ['Action, Animation, Sci-Fi', 'English, Hindi', 140, 'Joaquim Dos Santos', 'Shameik Moore, Hailee Steinfeld, Oscar Isaac', 'U/A', 9.0, ''],
    'Interstellar: IMAX Re-Release' => ['Sci-Fi, Drama, Adventure', 'English', 169, 'Christopher Nolan', 'Matthew McConaughey, Anne Hathaway, Jessica Chastain', 'U/A', 8.7, ''],
    'Pathaan 2' => ['Action, Thriller', 'Hindi', 158, 'Siddharth Anand', 'Shah Rukh Khan, Deepika Padukone, John Abraham', 'U/A', 7.8, ''],
    'The Batman: Chapter 2' => ['Action, Crime, Drama', 'English', 175, 'Matt Reeves', 'Robert Pattinson, Zoë Kravitz, Andy Serkis', 'U/A', 8.4, ''],
    "RRR: Collector's Cut" => ['Action, Drama, History', 'Telugu, Hindi, Tamil', 187, 'S.S. Rajamouli', 'N.T. Rama Rao Jr., Ram Charan, Alia Bhatt', 'U/A', 8.0, ''],
    'Avengers: Secret Wars' => ['Action, Sci-Fi, Adventure', 'English, Hindi', 180, 'Anthony & Joe Russo', 'Robert Downey Jr., Chris Evans, Scarlett Johansson', 'U/A', 9.2, ''],
];

$inserted = 0;
if ($moviesResult && $moviesResult->num_rows > 0) {
    while ($movie = $moviesResult->fetch_assoc()) {
        $data = $movieData[$movie['title']] ?? ['Action, Drama', 'Hindi, English', 120, 'TBA', 'TBA', 'U/A', 0.0, ''];
        $stmt = $conn->prepare("INSERT INTO movie_details (event_id, genre, language, duration_mins, director, cast_info, rating, imdb_score, trailer_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ississsds", $movie['id'], $data[0], $data[1], $data[2], $data[3], $data[4], $data[5], $data[6], $data[7]);
        if ($stmt->execute()) $inserted++;
    }
}

echo "Done! Inserted $inserted movie_details rows.\n";

// Count check
$total = $conn->query("SELECT COUNT(*) as c FROM movie_details")->fetch_assoc()['c'];
$events = $conn->query("SELECT COUNT(*) as c FROM events WHERE category_id = 1")->fetch_assoc()['c'];
echo "Total movie events: $events\nTotal movie_details rows: $total\n";
?>
