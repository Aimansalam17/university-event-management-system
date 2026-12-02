<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$pageTitle = $pageTitle ?? 'UniEvents';
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$isStudent = !empty($_SESSION['student_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> | UniEvents</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/style.css?v=20261202">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-navbar">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/index.php">Uni<span>Events</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <div class="navbar-nav ms-auto align-items-lg-center">
        <a class="nav-link" href="/index.php">Home</a>
        <a class="nav-link" href="/events.php">Events</a>
        <a class="nav-link" href="/about.php">About</a>
        <a class="nav-link" href="/contact.php">Contact</a>
        <?php if ($isStudent): ?>
          <a class="nav-link" href="/student/explore_events.php">Explore Events</a>
          <a class="nav-link" href="/student/dashboard.php">My Account</a>
          <a class="btn btn-nav ms-lg-2" href="/student/logout.php">Student Logout</a>
        <?php else: ?>
          <a class="nav-link" href="/student/login.php">Student Login</a>
          <a class="btn btn-nav ms-lg-2" href="/student/signup.php">Student Sign Up</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main>
