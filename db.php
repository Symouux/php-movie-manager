<?php
$host = "localhost";
$dbname = "movie_review";
$username = "root"; 
$password = "1111"; 

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "connexion avec succes!";
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
