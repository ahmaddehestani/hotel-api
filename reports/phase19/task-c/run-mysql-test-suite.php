<?php

declare(strict_types=1);

$root = dirname(__DIR__, 3);
$testDatabase = 'hotel_api_phase19_test';

chdir($root);

$vars = [];
foreach (file($root.'/.env', FILE_IGNORE_NEW_LINES) ?: [] as $line) {
    $line = trim($line);
    if ($line === '' || str_starts_with($line, '#') || ! str_contains($line, '=')) {
        continue;
    }
    [$key, $value] = explode('=', $line, 2);
    $vars[trim($key)] = trim($value, " \t\"'");
}

$host = $vars['DB_HOST'] ?? '127.0.0.1';
$port = (int) ($vars['DB_PORT'] ?? 3306);
$user = $vars['DB_USERNAME'] ?? 'root';
$password = $vars['DB_PASSWORD'] ?? '';

$admin = new PDO(
    sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $host, $port),
    $user,
    $password,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$admin->exec('CREATE DATABASE IF NOT EXISTS `'.$testDatabase.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

$probe = new PDO(
    sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $testDatabase),
    $user,
    $password,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$effective = (string) $probe->query('SELECT DATABASE()')->fetchColumn();
$version = (string) $probe->query('SELECT VERSION()')->fetchColumn();

if ($effective !== $testDatabase || $effective === ($vars['DB_DATABASE'] ?? '')) {
    fwrite(STDERR, "Isolation failed\n");
    exit(2);
}

foreach ([
    'APP_ENV' => 'testing',
    'APP_DEBUG' => 'false',
    'DB_CONNECTION' => 'mysql',
    'DB_HOST' => $host,
    'DB_PORT' => (string) $port,
    'DB_DATABASE' => $testDatabase,
    'DB_USERNAME' => $user,
    'DB_PASSWORD' => $password,
    'CACHE_STORE' => 'array',
    'FILESYSTEM_DISK' => 'local',
] as $key => $value) {
    putenv($key.'='.$value);
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

echo "MySQL isolation OK: {$effective} ({$version})".PHP_EOL;

$run = static function (array $command): int {
    $process = proc_open(
        $command,
        [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']],
        $pipes,
        getcwd(),
        null,
        ['bypass_shell' => true]
    );

    if (! is_resource($process)) {
        return 1;
    }

    fclose($pipes[0]);
    echo stream_get_contents($pipes[1]);
    echo stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);

    return proc_close($process);
};

echo ">> migrate:fresh on {$testDatabase}".PHP_EOL;
if ($run([PHP_BINARY, 'artisan', 'migrate:fresh', '--force', '--no-interaction']) !== 0) {
    exit(1);
}

echo '>> phpunit (mysql)'.PHP_EOL;
exit($run([
    PHP_BINARY,
    $root.DIRECTORY_SEPARATOR.'vendor'.DIRECTORY_SEPARATOR.'phpunit'.DIRECTORY_SEPARATOR.'phpunit'.DIRECTORY_SEPARATOR.'phpunit',
    '-c',
    $root.DIRECTORY_SEPARATOR.'reports'.DIRECTORY_SEPARATOR.'phase19'.DIRECTORY_SEPARATOR.'task-c'.DIRECTORY_SEPARATOR.'phpunit.mysql.xml',
    '--log-junit',
    $root.DIRECTORY_SEPARATOR.'reports'.DIRECTORY_SEPARATOR.'phase19'.DIRECTORY_SEPARATOR.'task-c'.DIRECTORY_SEPARATOR.'phpunit-results-mysql.xml',
]));