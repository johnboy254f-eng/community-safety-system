<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $neighborhood = trim((string) ($_POST['neighborhood'] ?? ''));

    if ($name === '' || $email === '' || $password === '' || $neighborhood === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } else {
        $pdo = db();
        $exists = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $exists->execute([':email' => $email]);
        if ($exists->fetch()) {
            $error = 'This email is already registered.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, neighborhood) VALUES (:name, :email, :password_hash, :neighborhood)');
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
                ':neighborhood' => $neighborhood,
            ]);
            header('Location: login.php?registered=1');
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
    <title>Register | WatchLine</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <video class="video-bg" autoplay muted loop playsinline>
        <source src="crime and report animated video.mp4" type="video/mp4">
    </video>
    <div class="auth-shell">
        <div class="auth-card">
            <h1>Create WatchLine account</h1>
            <p class="muted">Join your neighbourhood safety network.</p>
            <?php if (!empty($error)): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="post" class="auth-form">
                <label>
                    Full name
                    <input type="text" name="name" required>
                </label>
                <label>
                    Email address
                    <input type="email" name="email" required>
                </label>
                <label>
                    Neighborhood
                    <input type="text" name="neighborhood" required>
                </label>
                <label>
                    Password
                    <input type="password" name="password" required>
                </label>
                <button type="submit" class="btn btn-primary full-width">Register</button>
            </form>
            <p class="switch-link">Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
</body>
</html>
