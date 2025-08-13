<?php
require 'db.php';
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit;
}

$title = $genre = $release_year = $description = $poster = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $release_year = $_POST['release_year'];
    $description = $_POST['description'];
    $rating = $_POST['rating'] ?? 0;

    if (!empty($_FILES['poster']['name'])) {
        $targetDir = "img/";
        $posterName = time() . "_" . basename($_FILES['poster']['name']);
        $targetFilePath = $targetDir . $posterName;

        if (move_uploaded_file($_FILES['poster']['tmp_name'], $targetFilePath)) {
            $poster = $targetFilePath;
        }
    }

    $sql = "INSERT INTO movies (title, genre, release_year, description, poster, rating) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$title, $genre, $release_year, $description, $poster, $rating]);


    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Movie</title>
    <link rel="stylesheet" href="css/add_movie.css">
</head>
<body>
    <div class="container">
        <h2>Add New Movie</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label>Title</label>
            <input type="text" name="title" required>

            <label>Genre</label>
            <select name="genre" required>
                <option value="">-- Select Genre --</option>
                <option value="Action">Action</option>
                <option value="Comedy">Comedy</option>
                <option value="Drama">Drama</option>
                <option value="Horror">Horror</option>
                <option value="Romance">Romance</option>
            </select>

            <label>Release Year</label>
            <input type="number" name="release_year" min="1900" max="2099" required>

            <label>Description</label>
            <textarea name="description"></textarea>

            <label>Poster Image</label>
            <input type="file" name="poster" accept="image/*">

            <label>Rating (0-10)</label>
            <input type="number" name="rating" min="0" max="10" step="0.1" placeholder="Enter rating" required>


            <button type="submit">Add Movie</button>
        </form>
        <a href="index.php" class="back-link">← Back to Movies</a>
    </div>
</body>
</html>
