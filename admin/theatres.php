<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Handle Delete
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM theatres WHERE id = ?");
    $stmt->execute([$id]);
    redirect('theatres.php?msg=deleted');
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

.page-actions {
    display: flex;
    gap: 15px;
    align-items: center;
}

.btn-add-new {
    background: linear-gradient(135deg, var(--primary-color), #8b0000);
    color: white;
    border: none;
    font-weight: 700;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-add-new:hover {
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

.btn-manage {
    background: rgba(40, 167, 69, 0.15);
    color: #28a745;
    border: 1.5px solid #28a745;
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    font-size: 0.85rem;
}

.btn-manage:hover {
    background: rgba(40, 167, 69, 0.25);
    color: #20c997;
    border-color: #20c997;
}

.btn-edit {
    background: rgba(23, 162, 184, 0.15);
    color: #17a2b8;
    border: 1.5px solid #17a2b8;
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-edit:hover {
    background: rgba(23, 162, 184, 0.25);
    color: #20c997;
    border-color: #20c997;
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

.badge-screens {
    background: rgba(230, 126, 34, 0.2);
    color: #e67e22;
    border: 1px solid #e67e22;
    padding: 4px 8px;
    border-radius: 4px;
    font-weight: 600;
}

@media (max-width: 768px) {
    .admin-page-table {
        font-size: 0.85rem;
    }
    
    .admin-page-table thead th,
    .admin-page-table tbody td {
        padding: 12px 10px !important;
    }
    
    .page-actions {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>

<div class="admin-page-header">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1 class="admin-page-title"><i class="fas fa-building me-3"></i>Manage Theatres</h1>
            <a href="theatre_form.php" class="btn-add-new"><i class="fas fa-plus me-2"></i>Add New Theatre</a>
        </div>
    </div>
</div>

<div class="container">
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Theatre deleted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="admin-page-card">
        <div class="card-body">
            <table class="table table-bordered table-striped admin-page-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Screens</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT t.*, (SELECT COUNT(*) FROM screens WHERE theatre_id = t.id) as screen_count FROM theatres t ORDER BY id DESC");
                    while ($theatre = $stmt->fetch()):
                    ?>
                        <tr>
                            <td style="color: var(--primary-color); font-weight: 700;"><?php echo $theatre['id']; ?></td>
                            <td><?php echo htmlspecialchars($theatre['name']); ?></td>
                            <td><?php echo htmlspecialchars($theatre['location']); ?></td>
                            <td>
                                <span class="badge-screens"><i class="fas fa-th me-1"></i><?php echo $theatre['screen_count']; ?> Screens</span>
                                <a href="screens.php?theatre_id=<?php echo $theatre['id']; ?>" class="btn-manage ms-2"><i class="fas fa-cog me-1"></i>Manage Screens</a>
                            </td>
                            <td>
                                <a href="theatre_form.php?id=<?php echo $theatre['id']; ?>" class="btn-edit"><i class="fas fa-edit me-1"></i>Edit</a>
                                <a href="theatres.php?delete_id=<?php echo $theatre['id']; ?>" class="btn-delete ms-2" onclick="return confirm('Are you sure?')"><i class="fas fa-trash me-1"></i>Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>