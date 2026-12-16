<?php
// config.php : The ONLY file that knows where the database is
date_default_timezone_set('Europe/Istanbul');

$serverName = $_SERVER['SERVER_NAME'] ?? '';
$isLocal = ($serverName === 'localhost' || $serverName === '127.0.0.1');

$host = $isLocal ? '127.0.0.1' : 'sql107.infinityfree.com';
$name = $isLocal ? 'topkapivote' : 'if0_43710154_topkapivote';
$user = $isLocal ? 'root' : 'if0_43710154';
$pass = $isLocal ? '' : '***';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$name};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Veritabani baglantisi kurulamadi.');
}