<?php

$host = 'localhost';
$database = 'hospitale2n';
$username = 'root';
$password = '';

try {
    $db = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );
} catch (PDOException $error) {
    error_log($error->getMessage());
    exit('Impossible de se connecter à la base de données.');
}