<?php

$host = "localhost";
$dbname = "studyhub";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

} catch (PDOException $e) {
    die("Database fout: " . $e->getMessage());
}
