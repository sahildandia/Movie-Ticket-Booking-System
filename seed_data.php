<?php
require_once 'config/database.php';

// Check if data already exists to avoid duplicates
$check = $pdo->query("SELECT COUNT(*) FROM movies")->fetchColumn();
if ($check > 0) {
    echo "<h1>Data already initialized.</h1>";
    echo "<a href='index.php'>Go to Homepage</a>";
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Add Theatres
    $theatres = [
        ['Grand Cinema', '123 Main St, New York'],
        ['Starlight Multiplex', '456 Broadway, New York'],
        ['IMAX City Center', '789 5th Ave, New York'],
        ['PVR Cinemas Downtown', '321 Park Avenue, New York'],
        ['Regal Premium Plaza', '654 Madison Ave, New York']
    ];

    $theatre_ids = [];
    $stmt = $pdo->prepare("INSERT INTO theatres (name, location) VALUES (?, ?)");
    foreach ($theatres as $t) {
        $stmt->execute($t);
        $theatre_ids[] = $pdo->lastInsertId();
    }

    // 2. Add Screens
    $screen_ids = [];
    $stmt = $pdo->prepare("INSERT INTO screens (theatre_id, screen_name, total_seats) VALUES (?, ?, ?)");
    foreach ($theatre_ids as $tid) {
        // Add 2 screens per theatre
        $stmt->execute([$tid, 'Screen 1 (Dolby)', 60]);
        $screen_ids[] = $pdo->lastInsertId();
        $stmt->execute([$tid, 'Screen 2 (Standard)', 50]);
        $screen_ids[] = $pdo->lastInsertId();
    }

    // 3. Add Movies (Using external placeholders for posters)
    $movies = [
        [
            'Dune: Part Two', 
            'Paul Atreides unites with Chani and the Fremen while on a warpath of revenge against the conspirators who destroyed his family.', 
            'Sci-Fi', 'English', 166, '2024-03-01', 
            'https://image.tmdb.org/t/p/w500/1pdfLvkbY9ohJlCjQH2CZjjYVvJ.jpg'
        ],
        [
            'Oppenheimer', 
            'The story of American scientist J. Robert Oppenheimer and his role in the development of the atomic bomb.', 
            'Drama', 'English', 180, '2023-07-21', 
            'https://image.tmdb.org/t/p/w500/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg'
        ],
        [
            'Kung Fu Panda 4', 
            'Po is gearing up to become the spiritual leader of his Valley of Peace, but also needs someone to take his place as Dragon Warrior.', 
            'Animation', 'English', 94, '2024-03-08', 
            'https://image.tmdb.org/t/p/w500/kDp1vUBnMpe8ak4rjgl3cLELqjU.jpg'
        ],
        [
            'Godzilla x Kong: The New Empire', 
            'Two ancient titans, Godzilla and Kong, clash in an epic battle as humans unravel their intertwined origins and connection to Skull Island\'s mysteries.', 
            'Action', 'English', 115, '2024-03-29', 
            'https://image.tmdb.org/t/p/w500/tMefBSflR6PGQLv7WvFPpKLZkyk.jpg'
        ]
    ];

    $movie_ids = [];
    $stmt = $pdo->prepare("INSERT INTO movies (title, description, genre, language, duration, release_date, poster) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($movies as $m) {
        $stmt->execute($m);
        $movie_ids[] = $pdo->lastInsertId();
    }

    // 4. Add Showtimes
    // For next 3 days
    $stmt = $pdo->prepare("INSERT INTO showtimes (movie_id, screen_id, show_date, show_time, ticket_price) VALUES (?, ?, ?, ?, ?)");
    
    $dates = [date('Y-m-d'), date('Y-m-d', strtotime('+1 day')), date('Y-m-d', strtotime('+2 days'))];
    $times = ['10:00:00', '14:00:00', '19:00:00'];
    
    foreach ($movie_ids as $mid) {
        foreach ($dates as $date) {
            // Randomly assign to a screen and time
            $sid = $screen_ids[array_rand($screen_ids)];
            $time = $times[array_rand($times)];
            $price = ($time == '19:00:00') ? 15.00 : 12.00; // Expensive evening shows
            
            $stmt->execute([$mid, $sid, $date, $time, $price]);
        }
    }

    $pdo->commit();
    echo "<h1>Platform Seeded Successfully!</h1>";
    echo "<p>Added professional sample data.</p>";
    echo "<a href='index.php'>Go to Homepage</a>";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "Error seeding data: " . $e->getMessage();
}
?>