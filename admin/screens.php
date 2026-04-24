<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$theatre_id = isset($_GET['theatre_id']) ? $_GET['theatre_id'] : null;
if (!$theatre_id) {
    redirect('theatres.php');
}

// Fetch Theatre Info
$stmt = $pdo->prepare("SELECT * FROM theatres WHERE id = ?");
$stmt->execute([$theatre_id]);
$theatre = $stmt->fetch();

// Handle Add Screen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_screen'])) {
    $screen_name = sanitizeInput($_POST['screen_name']);
    $total_seats = (int) $_POST['total_seats'];
    
    $stmt = $pdo->prepare("INSERT INTO screens (theatre_id, screen_name, total_seats) VALUES (?, ?, ?)");
    $stmt->execute([$theatre_id, $screen_name, $total_seats]);
    redirect("screens.php?theatre_id=$theatre_id");
}

// Handle Delete Screen
if (isset($_GET['delete_id'])) {
    $screen_id = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM screens WHERE id = ?");
    $stmt->execute([$screen_id]);
    redirect("screens.php?theatre_id=$theatre_id");
}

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

.back-link {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.3s ease;
    font-weight: 600;
}

.back-link:hover {
    background: rgba(255, 255, 255, 0.3);
    color: white;
}

.form-section-card {
    background: linear-gradient(135deg, #1a1a1a 0%, #141414 100%);
    border: 1px solid #2a2a2a;
    border-radius: 12px;
    padding: 30px;
    margin-bottom: 30px;
}

.form-section-title {
    color: var(--primary-color);
    font-weight: 700;
    font-size: 1.3rem;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #2a2a2a;
}

.form-section-card .form-control,
.form-section-card .form-select {
    background: #0a0a0a;
    border: 1px solid #2a2a2a;
    color: #ffffff;
    padding: 12px 15px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.form-section-card .form-control::placeholder {
    color: #666666;
}

.form-section-card .form-control:focus,
.form-section-card .form-select:focus {
    background: #0a0a0a;
    border-color: var(--primary-color);
    color: #ffffff;
    box-shadow: 0 0 0 0.2rem rgba(229, 9, 20, 0.25);
}

.form-section-card .form-label {
    color: #bfbfbf;
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 0.95rem;
}

.btn-submit {
    background: linear-gradient(135deg, var(--primary-color), #8b0000);
    color: white;
    border: none;
    font-weight: 700;
    padding: 12px 30px;
    border-radius: 8px;
    width: 100%;
    transition: all 0.3s ease;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(229, 9, 20, 0.3);
    color: white;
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

.btn-delete {
    background: rgba(255, 107, 107, 0.15);
    color: #ff6b6b;
    border: 1.5px solid #ff6b6b;
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-delete:hover {
    background: rgba(255, 107, 107, 0.25);
    color: #ff5252;
    border-color: #ff5252;
}

.card-header-title {
    color: var(--primary-color);
    font-weight: 700;
    font-size: 1.3rem;
}

@media (max-width: 768px) {
    .admin-page-title {
        font-size: 1.8rem;
    }
    
    .admin-page-table {
        font-size: 0.85rem;
    }
    
    .admin-page-table thead th,
    .admin-page-table tbody td {
        padding: 12px 10px !important;
    }
    
    .form-section-card,
    .admin-page-card {
        margin-bottom: 20px;
    }
}
</style>

<div class="admin-page-header">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1 class="admin-page-title"><i class="fas fa-door-open me-3"></i>Manage Screens - <?php echo htmlspecialchars($theatre['name']); ?></h1>
            <a href="theatres.php" class="back-link"><i class="fas fa-arrow-left me-2"></i>Back to Theatres</a>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-lg-4 col-md-5">
            <div class="form-section-card">
                <h3 class="form-section-title"><i class="fas fa-plus-circle me-2"></i>Add New Screen</h3>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Screen Name (e.g., Screen 1, IMAX)</label>
                        <input type="text" name="screen_name" class="form-control" placeholder="Enter screen name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Seats</label>
                        <input type="number" name="total_seats" class="form-control" value="50" placeholder="Enter number of seats" required>
                    </div>
                    <button type="submit" name="add_screen" class="btn-submit"><i class="fas fa-save me-2"></i>Add Screen</button>
                </form>
            </div>
        </div>
        <div class="col-lg-8 col-md-7">
            <div class="admin-page-card">
                <div class="card-body">
                    <h3 class="card-header-title mb-4"><i class="fas fa-list me-2"></i>Existing Screens</h3>
                    <table class="table table-bordered table-striped admin-page-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Screen Name</th>
                                <th>Total Seats</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->prepare("SELECT * FROM screens WHERE theatre_id = ?");
                            $stmt->execute([$theatre_id]);
                            while ($screen = $stmt->fetch()):
                            ?>
                                <tr>
                                    <td style="color: var(--primary-color); font-weight: 700;"><?php echo $screen['id']; ?></td>
                                    <td><?php echo htmlspecialchars($screen['screen_name']); ?></td>
                                    <td><?php echo $screen['total_seats']; ?></td>
                                    <td>
                                        <a href="screens.php?theatre_id=<?php echo $theatre_id; ?>&delete_id=<?php echo $screen['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')"><i class="fas fa-trash me-1"></i>Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>