<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

// Check if mobile_number column exists
$column_exists = false;
try {
    $result = $pdo->query("SHOW COLUMNS FROM users LIKE 'mobile_number'");
    $column_exists = $result->rowCount() > 0;
} catch (Exception $e) {
    $column_exists = false;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $mobile_number = isset($_POST['mobile_number']) ? sanitizeInput($_POST['mobile_number']) : '';
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'All fields are required.';
    } elseif ($column_exists && empty($mobile_number)) {
        $error = 'Mobile number is required.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (!empty($mobile_number) && !preg_match('/^[0-9]{10}$|^\+?[0-9]{1,3}[0-9]{10}$/', preg_replace('/[^0-9+]/', '', $mobile_number))) {
        $error = 'Please enter a valid 10-digit mobile number.';
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email is already registered.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user'; // Default role

            // Insert with or without mobile_number based on column existence
            if ($column_exists) {
                $stmt = $pdo->prepare("INSERT INTO users (name, email, mobile_number, password, role) VALUES (?, ?, ?, ?, ?)");
                $success_flag = $stmt->execute([$name, $email, $mobile_number, $hashed_password, $role]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                $success_flag = $stmt->execute([$name, $email, $hashed_password, $role]);
            }
            
            if ($success_flag) {
                $success = 'Registration successful! You can now <a href="login.php">login</a>.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>

<?php require_once 'includes/header.php'; ?>

<div class="row justify-content-center mt-5">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Register</h3>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <?php if ($column_exists): ?>
                    <div class="mb-3">
                        <label for="mobile_number" class="form-label">Mobile Number <small class="text-muted">(10 digits)</small></label>
                        <input type="tel" class="form-control" id="mobile_number" name="mobile_number" placeholder="9876543210" pattern="[0-9]{10}" required>
                    </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
                <div class="mt-3 text-center">
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>