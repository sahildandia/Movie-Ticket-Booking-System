<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Handle Add Showtime
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_showtime'])) {
    $movie_id = $_POST['movie_id'];
    $screen_id = $_POST['screen_id'];
    $show_date = $_POST['show_date'];
    $show_time = $_POST['show_time'];
    $ticket_price = $_POST['ticket_price'];

    // Basic validation: Check for conflicts (optional but good)
    // For now, just insert
    $stmt = $pdo->prepare("INSERT INTO showtimes (movie_id, screen_id, show_date, show_time, ticket_price) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$movie_id, $screen_id, $show_date, $show_time, $ticket_price])) {
        $msg = "Showtime added successfully!";
    } else {
        $error = "Failed to add showtime.";
    }
}

// Handle Delete
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $pdo->prepare("DELETE FROM showtimes WHERE id = ?")->execute([$id]);
    redirect('showtimes.php');
}

// Fetch Data for Dropdowns
$movies = $pdo->query("SELECT id, title FROM movies")->fetchAll();
$screens_query = "SELECT s.id, s.screen_name, t.name as theatre_name FROM screens s JOIN theatres t ON s.theatre_id = t.id ORDER BY t.name, s.screen_name";
$screens = $pdo->query($screens_query)->fetchAll();

require_once '../includes/header.php'; 
?>

<style>
.admin-page-header {
    background: linear-gradient(135deg, var(--primary-color) 0%, #8b0000 100%);
    padding: 50px 0;
    color: white;
    margin-bottom: 40px;
}

.admin-page-title {
    font-size: 2.2rem;
    font-weight: 700;
    margin: 0;
}

.admin-page-card {
    background: linear-gradient(135deg, #1a1a1a 0%, #141414 100%);
    border: 1px solid #2a2a2a;
    border-radius: 12px;
    margin-bottom: 30px;
}

.admin-page-card .card-body {
    padding: 30px;
}

.admin-page-card-header {
    background: #0a0a0a;
    border-bottom: 2px solid #2a2a2a;
    padding: 20px 30px;
    font-size: 1.2rem;
    font-weight: 700;
    color: #ffffff;
}

.admin-page-table {
    background: #0a0a0a !important;
    margin: 0 !important;
    border-collapse: separate;
    border-spacing: 0;
}

.admin-page-table thead th {
    background: #0a0a0a !important;
    border: none !important;
    border-bottom: 3px solid var(--primary-color) !important;
    color: var(--primary-color) !important;
    font-weight: 700 !important;
    text-transform: uppercase;
    font-size: 0.95rem !important;
    letter-spacing: 2px;
    padding: 22px 18px !important;
}

.admin-page-table tbody tr {
    border: 1px solid #2a2a2a !important;
    border-bottom: 1px solid #2a2a2a !important;
    transition: all 0.3s ease;
    background-color: #141414 !important;
}

.admin-page-table tbody tr:nth-child(odd) {
    background-color: #141414 !important;
}

.admin-page-table tbody tr:nth-child(even) {
    background-color: #1a1a1a !important;
}

.admin-page-table tbody tr:hover {
    background: rgba(229, 9, 20, 0.15) !important;
    border-left: 4px solid var(--primary-color);
    transform: scale(1.01);
    box-shadow: 0 8px 20px rgba(229, 9, 20, 0.25);
}

.admin-page-table tbody td {
    padding: 22px 18px !important;
    color: #ffffff !important;
    vertical-align: middle;
    font-weight: 500;
    font-size: 0.95rem !important;
    border: none !important;
    background: inherit;
}

.btn-delete-showtime {
    background: rgba(255, 107, 107, 0.15);
    color: #ff6b6b;
    border: 1.5px solid #ff6b6b;
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-delete-showtime:hover {
    background: rgba(255, 107, 107, 0.25);
    color: #ff5252;
    border-color: #ff5252;
}

.form-section-card {
    background: linear-gradient(135deg, #1a1a1a 0%, #141414 100%);
    border: 1px solid #2a2a2a;
    border-radius: 12px;
    padding: 30px;
}

.form-section-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 25px;
}

@media (max-width: 768px) {
    .admin-page-table {
        font-size: 0.85rem;
    }
    
    .admin-page-table thead th,
    .admin-page-table tbody td {
        padding: 12px 10px !important;
    }
}
</style>

<div class="admin-page-header">
    <div class="container">
        <h1 class="admin-page-title"><i class="fas fa-clock me-3"></i>Manage Showtimes</h1>
    </div>
</div>

<div class="container">
    <?php if (isset($msg)) echo "<div class='alert alert-success alert-dismissible fade show'>$msg <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>"; ?>
    <?php if (isset($error)) echo "<div class='alert alert-danger alert-dismissible fade show'>$error <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>"; ?>

    <div class="form-section-card">
        <h3 class="form-section-title">Add New Showtime</h3>
        <form method="POST" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Movie</label>
                <select name="movie_id" class="form-select" required>
                    <option value="">Select Movie</option>
                    <?php foreach($movies as $m): ?>
                        <option value="<?php echo $m['id']; ?>"><?php echo htmlspecialchars($m['title']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Screen</label>
                <select name="screen_id" class="form-select" required>
                    <option value="">Select Screen</option>
                    <?php foreach($screens as $s): ?>
                        <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['theatre_name'] . ' - ' . $s['screen_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Date</label>
                <input type="date" name="show_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Time</label>
                <input type="time" name="show_time" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Price</label>
                <input type="number" name="ticket_price" class="form-control" step="0.01" required>
            </div>
            <div class="col-12">
                <button type="submit" name="add_showtime" class="btn btn-primary" style="background: linear-gradient(135deg, var(--primary-color), #8b0000); border: none; font-weight: 700; padding: 12px 30px;">
                    <i class="fas fa-plus me-2"></i>Add Showtime
                </button>
            </div>
        </form>
    </div>

    <div class="admin-page-card">
        <div class="admin-page-card-header">
            <i class="fas fa-list me-2"></i>Existing Showtimes
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover admin-page-table">
                <thead>
                    <tr>
                        <th>Movie</th>
                        <th>Theatre / Screen</th>
                        <th>Date & Time</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT st.*, m.title, s.screen_name, t.name as theatre_name 
                            FROM showtimes st 
                            JOIN movies m ON st.movie_id = m.id 
                            JOIN screens s ON st.screen_id = s.id 
                            JOIN theatres t ON s.theatre_id = t.id 
                            ORDER BY st.show_date DESC, st.show_time ASC";
                    $stmt = $pdo->query($sql);
                    while($row = $stmt->fetch()):
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['theatre_name'] . ' - ' . $row['screen_name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['show_date'])) . ' • ' . date('h:i A', strtotime($row['show_time'])); ?></td>
                            <td style="color: #4ade80; font-weight: 700;"><?php echo formatPrice($row['ticket_price']); ?></td>
                            <td>
                                <a href="showtimes.php?delete_id=<?php echo $row['id']; ?>" class="btn-delete-showtime" onclick="return confirm('Delete this showtime?')"><i class="fas fa-trash"></i> Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>