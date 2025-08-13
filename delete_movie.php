<?php
require 'db.php';
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$id = (int)$id; 

if ($id > 0) {
    
    $stmt = $conn->prepare("SELECT poster FROM movies WHERE id = ?");
    $stmt->execute([$id]);
    $movie = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($movie) {
        
        if (!empty($movie['poster']) && file_exists($movie['poster'])) {
            unlink($movie['poster']);
        }

        
        $stmt = $conn->prepare("DELETE FROM movies WHERE id = ?");
        $stmt->execute([$id]);
    }
}


header("Location: index.php");
exit;
