<?php
// Backwards-compatible student registration URL.
// The actual student account creation form lives in signup.php.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Location: /student/signup.php', true, 302);
exit;
