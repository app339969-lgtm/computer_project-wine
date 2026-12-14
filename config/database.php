<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Load simple .env file if present (for local development).
 */
function loadLocalEnv(string $envPath): void
{
    if (!is_file($envPath) || !is_readable($envPath)) {
        return;
    }
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
            continue;
        }
        [$name, $value] = explode('=', $trimmed, 2);
        $name = trim($name);
        $value = trim($value, " \t\n\r\0\x0B\"'");
        if ($name !== '' && getenv($name) === false) {
            putenv("$name=$value");
            $_ENV[$name] = $value;
        }
    }
}

loadLocalEnv(ROOT_PATH . '/.env');

$GLOBALS['__db_error'] = null;

/**
 * Returns a shared PDO connection or null if database is unavailable.
 */
function getDB(): ?PDO
{
    static $pdo = null;
    static $attempted = false;

    if ($attempted) {
        return $pdo;
    }
    $attempted = true;

    $host = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? '');
    $port = getenv('DB_PORT') ?: ($_ENV['DB_PORT'] ?? '3306');
    $name = getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? '');
    $user = getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? '');
    $pass = getenv('DB_PASS') ?: ($_ENV['DB_PASS'] ?? '');

    if ($host === '' || $name === '' || $user === '') {
        $GLOBALS['__db_error'] = 'ยังไม่ได้ตั้งค่า Environment Variables สำหรับเชื่อมต่อ MySQL (DB_HOST, DB_NAME, DB_USER, DB_PASS)';
        return null;
    }

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name);
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $sslCa = getenv('DB_SSL_CA') ?: ($_ENV['DB_SSL_CA'] ?? '');
    if ($sslCa !== '' && is_file($sslCa)) {
        $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
    }

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
    } catch (PDOException $e) {
        $GLOBALS['__db_error'] = 'ไม่สามารถเชื่อมต่อฐานข้อมูล MySQL ได้ในขณะนี้';
        $pdo = null;
    }

    return $pdo;
}

function isDbConnected(): bool
{
    return getDB() !== null;
}

function getDbError(): ?string
{
    getDB();
    return $GLOBALS['__db_error'];
}
