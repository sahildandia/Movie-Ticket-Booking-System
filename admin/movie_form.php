<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$id = isset($_GET['id']) ? $_GET['id'] : null;
$movie = null;
$error = '';

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
    $stmt->execute([$id]);
    $movie = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $genre = sanitizeInput($_POST['genre']);
    $language = sanitizeInput($_POST['language']);
    $duration = (int) $_POST['duration'];
    $release_date = $_POST['release_date'];
    $poster = $movie['poster'] ?? '';

    // Upload poster logic
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $target_dir = "../assets/images/uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . time() . "_" . basename($_FILES["poster"]["name"]);
        if (move_uploaded_file($_FILES["poster"]["tmp_name"], $target_file)) {
            $poster = "assets/images/uploads/" . time() . "_" . basename($_FILES["poster"]["name"]); // Relative path for DB
        }
    }

    if ($id) {
        $sql = "UPDATE movies SET title=?, description=?, genre=?, language=?, duration=?, release_date=?, poster=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $res = $stmt->execute([$title, $description, $genre, $language, $duration, $release_date, $poster, $id]);
    } else {
        $sql = "INSERT INTO movies (title, description, genre, language, duration, release_date, poster) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $res = $stmt->execute([$title, $description, $genre, $language, $duration, $release_date, $poster]);
    }

    if ($res) {
        redirect('movies.php');
    } else {
        $error = "Failed to save movie.";
    }
}
?>

<?php require_once '../includes/header.php'; ?>

<div class="container mt-4">
    <h2><?php echo $id ? 'Edit Movie' : 'Add New Movie'; ?></h2>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required value="<?php echo $movie['title'] ?? ''; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?php echo $movie['description'] ?? ''; ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Genre</label>
                        <select name="genre" class="form-select">
                            <?php 
                            $genres = ['Action', 'Comedy', 'Drama', 'Horror', 'Sci-Fi', 'Romance', 'Thriller', 'Animation'];
                            foreach($genres as $g) {
                                $selected = ($movie['genre'] ?? '') == $g ? 'selected' : '';
                                echo "<option value='$g' $selected>$g</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Language</label>
                        <input type="text" name="language" class="form-control" value="<?php echo $movie['language'] ?? 'English'; ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Duration (minutes)</label>
                        <input type="number" name="duration" class="form-control" required value="<?php echo $movie['duration'] ?? ''; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Release Date</label>
                        <input type="date" name="release_date" class="form-control" required value="<?php echo $movie['release_date'] ?? ''; ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Poster Image</label>
                    <input type="file" name="poster" class="form-control">
                    <?php if (!empty($movie['poster'])): ?>
                        <div class="mt-2">
                            <img src="../<?php echo $movie['poster']; ?>" alt="Current Poster" style="height: 100px;">
                        </div>
                    <?php endif; ?>
                </div>
                <button type="submit" class="btn btn-success">Save Movie</button>
                <a href="movies.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>