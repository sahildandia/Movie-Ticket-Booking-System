<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Fetch movies (assuming you want to show all movies initially, or filter by 'now showing')
// For now, let's fetch all movies
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$genre = isset($_GET['genre']) ? sanitizeInput($_GET['genre']) : '';

try {
    $sql = "SELECT * FROM movies WHERE 1=1";
    $params = [];

    if (!empty($search)) {
        $sql .= " AND title LIKE ?";
        $params[] = "%$search%";
    }

    if (!empty($genre)) {
        $sql .= " AND genre = ?";
        $params[] = $genre;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $movies = $stmt->fetchAll();
} catch (PDOException $e) {
    if ($e->getCode() == '42S02') { // Table not found
        header("Location: setup_database.php");
        exit();
    }
    throw $e;
}
?>

<div class="container mt-5">
    <!-- Hero Banner (Optional, could use a carousel here) -->
    <div class="p-5 mb-5 bg-dark rounded-3 jumbotron-custom" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('assets/images/hero-bg.jpg'); background-size: cover; background-position: center;">
        <div class="container-fluid py-5 text-white">
            <h1 class="display-4 fw-bold">Experience Movies Like Never Before</h1>
            <p class="col-md-8 fs-4">Book your tickets for the latest blockbusters from the comfort of your home.</p>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="border-start border-4 border-danger ps-3">Now Showing</h2>
        
        <form action="" method="GET" class="d-flex gap-2">
            <select name="genre" class="form-select bg-dark text-white border-secondary">
                <option value="">All Genres</option>
                <option value="Action" <?php echo $genre == 'Action' ? 'selected' : ''; ?>>Action</option>
                <option value="Comedy" <?php echo $genre == 'Comedy' ? 'selected' : ''; ?>>Comedy</option>
                <option value="Drama" <?php echo $genre == 'Drama' ? 'selected' : ''; ?>>Drama</option>
                <option value="Sci-Fi" <?php echo $genre == 'Sci-Fi' ? 'selected' : ''; ?>>Sci-Fi</option>
            </select>
            <input class="form-control bg-dark text-white border-secondary" type="search" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
            <button class="btn btn-outline-danger" type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        <?php if (count($movies) > 0): ?>
            <?php foreach ($movies as $movie): ?>
                <div class="col">
                    <div class="card h-100 movie-card shadow-sm">
                        <div style="height: 400px; overflow: hidden; position: relative;">
                            <img src="<?php echo !empty($movie['poster']) ? htmlspecialchars($movie['poster']) : 'assets/images/default-movie.jpg'; ?>" class="card-img-top h-100 w-100" alt="<?php echo htmlspecialchars($movie['title']); ?>" style="object-fit: cover;">
                            <div class="movie-overlay position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);">
                                <span class="badge bg-warning text-dark"><?php echo htmlspecialchars($movie['genre']); ?></span>
                                <span class="badge bg-secondary"><i class="fas fa-clock"></i> <?php echo htmlspecialchars($movie['duration']); ?>m</span>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-truncate"><?php echo htmlspecialchars($movie['title']); ?></h5>
                            <p class="card-text text-muted small flex-grow-1"><?php echo substr(htmlspecialchars($movie['description']), 0, 80) . '...'; ?></p>
                            <a href="movie_details.php?id=<?php echo $movie['id']; ?>" class="btn btn-primary w-100 mt-2">Book Tickets</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">No movies found matching your criteria.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>