<?php
// Db connection with PDO
$host = 'localhost';
$db = 'radicados';
$user = 'root';
$pass = '';

$options = [
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass, $options);
} catch (PDOException $e) {
    throw new Exception("Connection failed: " . $e->getMessage());
}
