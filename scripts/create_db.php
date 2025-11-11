<?php
// Simple script to create the database using PDO
// Adjust connection credentials if needed

$host = '127.0.0.1';
$port = 3306;
$user = 'root';
$pass = '';
$dbName = 'programandofuturos_v2';
$charset = 'utf8mb4';
$collation = 'utf8mb4_unicode_ci';

try {
    $dsn = sprintf('mysql:host=%s;port=%d', $host, $port);
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $sql = sprintf(
        'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET %s COLLATE %s',
        $dbName,
        $charset,
        $collation
    );
    $pdo->exec($sql);
    echo "Database '$dbName' created or already exists." . PHP_EOL;
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, 'Error creating database: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}