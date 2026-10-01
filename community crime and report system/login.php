<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Email and password are required.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } else {
        $pdo = db();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_neighborhood'] = $user['neighborhood'];

            header('Location: dashboard.php');
            exit;
        }

        $error = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | WatchLine</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <video class="video-bg" autoplay muted loop playsinline>
        <source src="crime and report animated video.mp4" type="video/mp4">
    </video>
    <div class="auth-shell">
        <div class="auth-card">
            <h1>Welcome back</h1>
            <p class="muted">Access your neighbourhood dashboard.</p>
            <?php if (isset($_GET['registered'])): ?>
                <div class="alert success">Registration successful. Please sign in.</div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if (isset($_GET['password_reset'])): ?>
                <div class="alert success">Your password has been reset successfully. Please sign in.</div>
            <?php endif; ?>
            <form method="post" class="auth-form">
                <label>
                    Email address
                    <input type="email" name="email" required>
                </label>
                <label>
                    Password
                    <input type="password" name="password" required>
                </label>
                <button type="submit" class="btn btn-primary full-width">Login</button>
            </form>
            <p class="switch-link"><a href="forgot.php">Forgot password?</a></p>
            <p class="switch-link">Need an account? <a href="register.php">Register</a></p>
        </div>
    </div>
</body>
</html>
