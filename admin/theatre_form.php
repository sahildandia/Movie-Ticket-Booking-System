<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$id = isset($_GET['id']) ? $_GET['id'] : null;
$theatre = null;
$error = '';

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM theatres WHERE id = ?");
    $stmt->execute([$id]);
    $theatre = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $location = sanitizeInput($_POST['location']);

    if ($id) {
        $stmt = $pdo->prepare("UPDATE theatres SET name=?, location=? WHERE id=?");
        $res = $stmt->execute([$name, $location, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO theatres (name, location) VALUES (?, ?)");
        $res = $stmt->execute([$name, $location]);
    }

    if ($res) {
        redirect('theatres.php');
    } else {
        $error = "Failed to save theatre.";
    }
}
?>

<?php require_once '../includes/header.php'; ?>

<div class="container mt-4">
    <h2><?php echo $id ? 'Edit Theatre' : 'Add New Theatre'; ?></h2>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Theatre Name</label>
                    <input type="text" name="name" class="form-control" required value="<?php echo $theatre['name'] ?? ''; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" required value="<?php echo $theatre['location'] ?? ''; ?>">
                </div>
                <button type="submit" class="btn btn-success">Save Theatre</button>
                <a href="theatres.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>