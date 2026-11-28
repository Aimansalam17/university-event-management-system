<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../database/db.php';
if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        http_response_code(403); exit('Invalid request. Please go back and try again.');
    }
    $delete = $conn->prepare('DELETE FROM registrations WHERE id = :id');
    $delete->execute([':id' => (int)$_POST['delete_id']]);
    $message = $delete->rowCount() ? 'Registration deleted successfully.' : 'Registration was not found.';
}
$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $stmt = $conn->prepare('SELECT * FROM registrations WHERE student_name LIKE :q OR roll_number LIKE :q OR email LIKE :q OR event_name LIKE :q ORDER BY id DESC');
    $stmt->execute([':q' => '%' . $search . '%']);
    $rows = $stmt->fetchAll();
} else {
    $rows = $conn->query('SELECT * FROM registrations ORDER BY id DESC')->fetchAll();
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>All Registrations</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../style.css"></head><body><nav class="site-navbar navbar navbar-dark"><div class="container"><a class="navbar-brand fw-bold" href="dashboard.php">Uni<span>Events</span> Admin</a><a class="btn btn-nav" href="logout.php">Logout</a></div></nav><div class="container section"><h1>Student Registrations</h1><p class="text-muted">Search by student name, roll number, email or event.</p><?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?><form class="row g-2 mb-4" method="get"><div class="col-sm-9"><input class="form-control" type="search" name="search" placeholder="Enter name, roll number, email or event" value="<?= htmlspecialchars($search) ?>"></div><div class="col-sm-3 d-grid"><button class="btn btn-primary-custom" type="submit">Search</button></div></form><?php if ($search !== ''): ?><p>Search results for: <strong><?= htmlspecialchars($search) ?></strong> — <?= count($rows) ?> found. <a href="registrations.php">Clear search</a></p><?php endif; ?><div class="table-responsive"><table class="table table-striped table-bordered align-middle"><thead><tr><th>ID</th><th>Student Name</th><th>Email</th><th>Roll Number</th><th>Department</th><th>Event</th><th>Registration Date</th><th>Action</th></tr></thead><tbody><?php if (!$rows): ?><tr><td colspan="8">No registrations found.</td></tr><?php else: foreach ($rows as $r): ?><tr><td><?= (int)$r['id'] ?></td><td><?= htmlspecialchars($r['student_name']) ?></td><td><?= htmlspecialchars($r['email']) ?></td><td><?= htmlspecialchars($r['roll_number']) ?></td><td><?= htmlspecialchars($r['department']) ?></td><td><?= htmlspecialchars($r['event_name']) ?></td><td><?= htmlspecialchars($r['registration_date']) ?></td><td><form method="post" onsubmit="return confirm('Are you sure you want to delete this registration?');"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"><input type="hidden" name="delete_id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm btn-danger" type="submit">Delete</button></form></td></tr><?php endforeach; endif; ?></tbody></table></div><a class="btn btn-primary-custom" href="dashboard.php">Back to Dashboard</a></div></body></html>
