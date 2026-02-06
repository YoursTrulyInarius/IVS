<?php
$host = "localhost";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = file_get_contents(__DIR__ . "/../database.sql");

    $pdo->exec($sql);
    echo "Database and tables created successfully.";
} catch (PDOException $e) {
    die("DB ERROR: " . $e->getMessage());
}
?>