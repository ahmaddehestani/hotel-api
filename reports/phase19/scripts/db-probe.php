<?php

declare(strict_types=1);

/**
 * Phase 19 audit probe — read-only DB connectivity check.
 * Outputs only non-secret connection metadata.
 */

$root = dirname(__DIR__, 3);
$envPath = $root.'/.env';

if (! is_file($envPath)) {
    fwrite(STDERR, "BLOCKED: .env missing\n");
    exit(2);
}

$vars = [];
foreach (file($envPath, FILE_IGNORE_NEW_LINES) ?: [] as $line) {
    $line = trim($line);
    if ($line === '' || str_starts_with($line, '#') || ! str_contains($line, '=')) {
        continue;
    }
    [$key, $value] = explode('=', $line, 2);
    $vars[trim($key)] = trim($value, " \t\"'");
}

$connection = $vars['DB_CONNECTION'] ?? 'mysql';
$host = $vars['DB_HOST'] ?? '127.0.0.1';
$port = (int) ($vars['DB_PORT'] ?? 3306);
$database = $vars['DB_DATABASE'] ?? '';
$username = $vars['DB_USERNAME'] ?? '';

if ($database === '' || $username === '') {
    fwrite(STDERR, "BLOCKED: DB_DATABASE or DB_USERNAME empty\n");
    exit(2);
}

$password = $vars['DB_PASSWORD'] ?? '';

try {
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $database);
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $effectiveDb = (string) $pdo->query('SELECT DATABASE()')->fetchColumn();
    $version = (string) $pdo->query('SELECT VERSION()')->fetchColumn();

    echo json_encode([
        'status' => 'connected',
        'connection' => $connection,
        'configured_database' => $database,
        'effective_database' => $effectiveDb,
        'host' => $host,
        'port' => $port,
        'username' => $username,
        'server_version' => $version,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE).PHP_EOL;

    exit(0);
} catch (Throwable $e) {
    echo json_encode([
        'status' => 'failed',
        'connection' => $connection,
        'configured_database' => $database,
        'host' => $host,
        'port' => $port,
        'username' => $username,
        'error_class' => $e::class,
        'error_message' => $e->getMessage(),
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE).PHP_EOL;

    exit(1);
}