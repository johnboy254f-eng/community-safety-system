<?php
require_once __DIR__ . '/includes/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $pdo = db();
        $stmt = $pdo->prepare('SELECT id, name, email FROM users WHERE LOWER(email) = LOWER(:email) LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            $error = 'No account exists with that email address.';
        } else {
            $code = createPasswordResetRecord((int) $user['id'], $user['email']);
            if ($code === null) {
                $error = 'We could not send the reset code. Please try again or contact support.';
            } else {
                $_SESSION['reset_email'] = $user['email'];
                $_SESSION['password_reset_debug_code'] = $code;
                header('Location: reset.php?email=' . urlencode($user['email']) . '&sent=1');
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | WatchLine</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <video class="video-bg" autoplay muted loop playsinline>
        <source src="crime and report animated video.mp4" type="video/mp4">
    </video>
    <div class="auth-shell">
        <div class="auth-card">
            <h1>Reset your password</h1>
            <p class="muted">We will send a six-digit code to your email.</p>
            <?php if (!empty($error)): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <form method="post" class="auth-form">
                <label>
                    Email address
                    <input type="email" name="email" placeholder="you@example.com" required>
                </label>
                <button type="submit" class="btn btn-primary full-width">Send reset code</button>
            </form>
            <p class="switch-link"><a href="login.php">Back to login</a></p>
        </div>
    </div>
</body>
</html>
