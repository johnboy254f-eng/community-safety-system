<?php
require_once __DIR__ . '/includes/db.php';

if (currentUser()) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WatchLine | Sign In</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <video class="video-bg" autoplay muted loop playsinline>
        <source src="crime and report animated video.mp4" type="video/mp4">
    </video>
    <div class="auth-shell">
        <div class="auth-card">
            <h1>WatchLine Access</h1>
            <p class="muted">Secure sign in for residents, officers, and community managers.</p>
            <div class="quick-actions" style="margin-bottom:1rem;">
                <a href="login.php" class="btn btn-primary">Resident Sign In</a>
                <a href="register.php" class="btn btn-secondary">Create Account</a>
            </div>
            <div class="alert success">This page provides access to the WatchLine community safety platform.</div>
        </div>
    </div>
</body>
</html>
