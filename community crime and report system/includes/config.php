<?php

function loadDotEnv(): void {
    $envFile = dirname(__DIR__) . '/.env';
    if (!is_file($envFile)) {
        return;
    }

    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }

        [$name, $value] = array_pad(explode('=', $trimmed, 2), 2, null);
        $name = trim((string) $name);
        if ($name === '') {
            continue;
        }

        $value = trim((string) ($value ?? ''));
        if ((str_starts_with($value, '"') && str_ends_with($value, '"')) || (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
            $value = substr($value, 1, -1);
        }

        if (!array_key_exists($name, $_ENV) && getenv($name) === false) {
            $_ENV[$name] = $value;
            putenv("{$name}={$value}");
        }
    }
}

loadDotEnv();

function env(string $key, $default = null) {
    $value = $_ENV[$key] ?? getenv($key);
    if ($value === false || $value === null || $value === '') {
        return $default;
    }

    return $value;
}

function isProduction(): bool {
    return strtolower((string) env('APP_ENV', 'local')) === 'production';
}

function appBaseUrl(): string {
    return rtrim((string) env('APP_URL', 'http://localhost'), '/');
}

function configureSession(): void {
    $lifetime = (int) env('SESSION_LIFETIME', 3600);
    session_set_cookie_params([
        'lifetime' => $lifetime,
        'path' => '/',
        'domain' => '',
        'secure' => isProduction(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

configureSession();
