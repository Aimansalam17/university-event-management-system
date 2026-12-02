<?php
session_start();

$error = '';
$adminUsername = getenv('ADMIN_USERNAME');
$adminPassword = getenv('ADMIN_PASSWORD');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (
        is_string($adminUsername) && $adminUsername !== '' &&
        is_string($adminPassword) && $adminPassword !== '' &&
        hash_equals($adminUsername, $username) &&
        hash_equals($adminPassword, $password)
    ) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Incorrect username or password, or admin login is not configured.';
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin Login | UniEvents</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../style.css"></head><body class="admin-body"><div class="form-card admin-card"><a class="navbar-brand fw-bold" href="../index.php">Uni<span>Events</span></a><h2 class="mt-4">Admin Login</h2><p class="text-muted">Sign in to view student registrations.</p><?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?><form method="POST" action="/admin/login.php" autocomplete="on"><div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" autocomplete="username" required></div><div class="mb-4"><label class="form-label">Password</label><input type="password" class="form-control" name="password" autocomplete="current-password" required></div><button class="btn btn-primary-custom w-100">Login</button></form><a href="../index.php" class="text-link">Back to website</a></div></body></html>
