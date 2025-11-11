<?php
// Lists databases on the configured MySQL server to verify existence

$host = '127.0.0.1';
$port = 3306; // matches your .env
$user = 'root';
$pass = '';

try {
    $dsn = sprintf('mysql:host=%s;port=%d', $host, $port);
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $stmt = $pdo->query('SHOW DATABASES');
    $dbs = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Databases on {$host}:{$port}\n";
    foreach ($dbs as $db) {
        echo "- {$db}\n";
    }
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, 'Error connecting/listing databases: ' . $e->getMessage() . "\n");
    exit(1);
}