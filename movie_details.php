<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->execute([$id]);
$movie = $stmt->fetch();

if (!$movie) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Movie not found.</div></div>";
    require_once 'includes/footer.php'; 
    exit;
}

// Fetch showtimes for this movie
// Group by Date, then Theatre
$sql = "SELECT st.*, t.name as theatre_name, s.screen_name 
        FROM showtimes st 
        JOIN screens s ON st.screen_id = s.id 
        JOIN theatres t ON s.theatre_id = t.id 
        WHERE st.movie_id = ? AND st.show_date >= CURDATE()
        ORDER BY st.show_date, st.show_time";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$showtimes = $stmt->fetchAll();

$grouped_showtimes = [];
foreach ($showtimes as $st) {
    // Hide past showtimes for today
    if ($st['show_date'] == date('Y-m-d') && $st['show_time'] < date('H:i:s')) continue;
    
    $date = $st['show_date'];
    $theatre = $st['theatre_name'];
    $grouped_showtimes[$date][$theatre][] = $st;
}
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <img src="<?php echo !empty($movie['poster']) ? htmlspecialchars($movie['poster']) : 'assets/images/default-movie.jpg'; ?>" class="img-fluid rounded shadow" alt="<?php echo htmlspecialchars($movie['title']); ?>">
        </div>
        <div class="col-md-8">
            <h1 class="mb-3"><?php echo htmlspecialchars($movie['title']); ?></h1>
            <p><strong>Genre:</strong> <?php echo htmlspecialchars($movie['genre']); ?></p>
            <p><strong>Language:</strong> <?php echo htmlspecialchars($movie['language']); ?></p>
            <p><strong>Duration:</strong> <?php echo htmlspecialchars($movie['duration']); ?> mins</p>
            <p><strong>Release Date:</strong> <?php echo date('d M Y', strtotime($movie['release_date'])); ?></p>
            <p class="mt-3"><?php echo nl2br(htmlspecialchars($movie['description'])); ?></p>

            <hr>
            <h3>Showtimes</h3>
            <?php if (empty($grouped_showtimes)): ?>
                <div class="alert alert-info">No upcoming showtimes available.</div>
            <?php else: ?>
                <?php foreach ($grouped_showtimes as $date => $theatres): ?>
                    <h5 class="mt-4 text-primary"><?php echo date('l, d F Y', strtotime($date)); ?></h5>
                    <?php foreach ($theatres as $theatre_name => $shows): ?>
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <strong><?php echo htmlspecialchars($theatre_name); ?></strong>
                            </div>
                            <div class="card-body">
                                <?php foreach ($shows as $show): ?>
                                    <a href="book_ticket.php?showtime_id=<?php echo $show['id']; ?>" class="btn btn-outline-success m-1">
                                        <?php echo date('h:i A', strtotime($show['show_time'])); ?> 
                                        <br>
                                        <small><?php echo htmlspecialchars($show['screen_name']); ?></small>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>