<?php
session_start();
$error = '';
// Demo credentials for this local academic project. Change before any real deployment.
$adminUsername = 'admin';
$adminPassword = 'Admin@123';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (hash_equals($adminUsername, $username) && hash_equals($adminPassword, $password)) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin Login | UniEvents</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../style.css"></head><body class="admin-body"><div class="form-card admin-card"><a class="navbar-brand fw-bold" href="../index.php">Uni<span>Events</span></a><h2 class="mt-4">Admin Login</h2><p class="text-muted">Sign in to view student registrations.</p><?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?><form method="POST"><div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required></div><div class="mb-4"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div><button class="btn btn-primary-custom w-100">Login</button></form><p class="small text-muted mt-3">Demo username: admin | Password: Admin@123</p><a href="../index.php" class="text-link">Back to website</a></div></body></html>