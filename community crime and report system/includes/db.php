<?php
require_once __DIR__ . '/config.php';

function db(): PDO {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $host = (string) env('DB_HOST', 'localhost');
    $dbName = (string) env('DB_NAME', 'watchline_db');
    $user = (string) env('DB_USER', 'root');
    $pass = (string) env('DB_PASS', '');
    $charset = (string) env('DB_CHARSET', 'utf8mb4');
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO("mysql:host={$host};dbname={$dbName};charset={$charset}", $user, $pass, $options);
    } catch (PDOException $e) {
        if ((int) $e->getCode() !== 1049) {
            throw $e;
        }

        $adminPdo = new PDO("mysql:host={$host};charset={$charset}", $user, $pass, $options);
        $adminPdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo = new PDO("mysql:host={$host};dbname={$dbName};charset={$charset}", $user, $pass, $options);
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        neighborhood VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS reports (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        title VARCHAR(255) NOT NULL,
        incident_type VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        severity VARCHAR(50) DEFAULT 'medium',
        latitude DOUBLE,
        longitude DOUBLE,
        neighborhood VARCHAR(255),
        anonymous TINYINT(1) DEFAULT 0,
        status VARCHAR(100) DEFAULT 'Submitted',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        report_id INT,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (report_id) REFERENCES reports(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS sus_responses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        score DOUBLE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS password_resets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        code VARCHAR(10) NOT NULL,
        expires_at DATETIME NOT NULL,
        used_at DATETIME NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");

    return $pdo;
}

function generatePasswordResetCode(): string {
    return str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
}

function sendPasswordResetEmail(string $email, string $code): bool {
    $mailerEnabled = strtolower((string) env('MAILER_ENABLED', 'false')) === 'true';

    if (!$mailerEnabled) {
        $_SESSION['password_reset_debug_code'] = $code;
        $_SESSION['password_reset_debug_email'] = $email;
        return true;
    }

    $to = $email;
    $from = env('MAIL_FROM', 'no-reply@watchline.local');
    $subject = 'WatchLine password reset code';
    $message = "Your WatchLine password reset code is: {$code}\n\nThis code expires in 15 minutes.\n";
    $headers = [
        'From: ' . $from,
        'Reply-To: ' . $from,
        'X-Mailer: PHP/' . phpversion(),
        'Content-Type: text/plain; charset=UTF-8',
    ];

    $sent = @mail($to, $subject, $message, implode("\r\n", $headers));
    if ($sent) {
        return true;
    }

    if (strtolower((string) env('APP_ENV', 'local')) !== 'production') {
        $_SESSION['password_reset_debug_code'] = $code;
        $_SESSION['password_reset_debug_email'] = $email;
        return true;
    }

    return false;
}

function createPasswordResetRecord(int $userId, string $email): ?string {
    $code = generatePasswordResetCode();
    $pdo = db();

    $pdo->prepare('UPDATE password_resets SET used_at = NOW() WHERE user_id = :user_id AND used_at IS NULL')->execute([
        ':user_id' => $userId,
    ]);

    $stmt = $pdo->prepare('INSERT INTO password_resets (user_id, code, expires_at) VALUES (:user_id, :code, DATE_ADD(NOW(), INTERVAL 15 MINUTE))');
    $stmt->execute([
        ':user_id' => $userId,
        ':code' => $code,
    ]);

    if (!sendPasswordResetEmail($email, $code)) {
        return null;
    }

    return $code;
}

function getValidPasswordReset(int $userId, string $code): ?array {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT * FROM password_resets WHERE user_id = :user_id AND code = :code AND used_at IS NULL AND expires_at > NOW() ORDER BY created_at DESC LIMIT 1');
    $stmt->execute([
        ':user_id' => $userId,
        ':code' => $code,
    ]);

    return $stmt->fetch() ?: null;
}

function resolvePasswordReset(string $email, string $code): ?array {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT u.id, u.email FROM users u WHERE LOWER(u.email) = LOWER(:email) LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if (!$user) {
        return null;
    }

    return getValidPasswordReset((int) $user['id'], $code) ? ['user_id' => (int) $user['id'], 'email' => $user['email']] : null;
}

function currentUser(): ?array {
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $pdo = db();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => (int) $_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}

function requireLogin(): void {
    if (!currentUser()) {
        header('Location: login.php');
        exit;
    }
}
