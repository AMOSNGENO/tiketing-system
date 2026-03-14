<?php
$host = '127.0.0.1';
$port = 3306;
$user = 'root';
$pass = '';
$db   = 'ticketing';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass);
    echo "Connection successful!";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}