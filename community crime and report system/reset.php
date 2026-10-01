<?php
require_once __DIR__ . '/includes/db.php';

$error = '';
$success = '';
$email = strtolower(trim((string) ($_GET['email'] ?? ($_SESSION['reset_email'] ?? ''))));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $code = trim((string) ($_POST['code'] ?? ''));
    $newPassword = (string) ($_POST['new_password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please provide a valid email address.';
    } elseif ($code === '' || !preg_match('/^\d{6}$/', $code)) {
        $error = 'The reset code must be a 6-digit number.';
    } elseif ($newPassword === '' || $confirmPassword === '') {
        $error = 'Please enter and confirm your new password.';
    } elseif (strlen($newPassword) < 8) {
        $error = 'New password must be at least 8 characters long.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'The new passwords do not match.';
    } else {
        $resolved = resolvePasswordReset($email, $code);
        if ($resolved === null) {
            $error = 'The reset code is invalid or has expired. Please request a new one.';
        } else {
            $pdo = db();
            $stmt = $pdo->prepare('UPDATE users SET password_hash = :password_hash WHERE id = :user_id');
            $stmt->execute([
                ':password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
                ':user_id' => $resolved['user_id'],
            ]);

            $markUsed = $pdo->prepare('UPDATE password_resets SET used_at = NOW() WHERE user_id = :user_id AND code = :code');
            $markUsed->execute([
                ':user_id' => $resolved['user_id'],
                ':code' => $code,
            ]);

            unset($_SESSION['reset_email']);
            unset($_SESSION['password_reset_debug_code']);
            unset($_SESSION['password_reset_debug_email']);

            header('Location: login.php?password_reset=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | WatchLine</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <video class="video-bg" autoplay muted loop playsinline>
        <source src="crime and report animated video.mp4" type="video/mp4">
    </video>
    <div class="auth-shell">
        <div class="auth-card">
            <h1>Verify code</h1>
            <p class="muted">Enter the code sent to your email and create a new password.</p>
            <?php if (!empty($_GET['sent'])): ?>
                <div class="alert success">A reset code has been sent to your email.</div>
            <?php endif; ?>
            <?php if (!empty($_SESSION['password_reset_debug_code']) && !empty($_SESSION['password_reset_debug_email'])): ?>
                <div class="alert success">
                    Development mode: reset code for <?php echo htmlspecialchars($_SESSION['password_reset_debug_email']); ?> is <?php echo htmlspecialchars($_SESSION['password_reset_debug_code']); ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="post" class="auth-form">
                <label>
                    Email address
                    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                </label>
                <label>
                    6-digit code
                    <input type="text" name="code" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" placeholder="123456" required>
                </label>
                <label>
                    New password
                    <input type="password" name="new_password" required>
                </label>
                <label>
                    Confirm new password
                    <input type="password" name="confirm_password" required>
                </label>
                <button type="submit" class="btn btn-primary full-width">Change password</button>
            </form>
            <p class="switch-link"><a href="forgot.php">Request another code</a></p>
        </div>
    </div>
</body>
</html>
