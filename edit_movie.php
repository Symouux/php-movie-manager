<?php
require 'db.php';
session_start();

// إذا المستخدم ماشي admin، يرجعو للصفحة الرئيسية
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit;
}

// جلب معلومات الفيلم
$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->execute([$id]);
$movie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$movie) {
    echo "Movie not found";
    exit;
}

$title = $movie['title'];
$genre = $movie['genre'];
$release_year = $movie['release_year'];
$description = $movie['description'];
$poster = $movie['poster'];
$rating = $movie['rating'] ?? 0;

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
    } else {
        echo "<p style='color:red;'>Failed to upload image.</p>";
    }
}

    $sql = "UPDATE movies SET title=?, genre=?, release_year=?, description=?, poster=?, rating=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$title, $genre, $release_year, $description, $poster, $rating, $id]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Movie</title>
    <link rel="stylesheet" href="css/add_movie.css">
</head>
<body>
<div class="container">
    <h2>Edit Movie</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <label>Title</label>
        <input type="text" name="title" required value="<?= htmlspecialchars($title) ?>">

        <label>Genre</label>
        <select name="genre" required>
            <option value="">-- Select Genre --</option>
            <option value="Action" <?= $genre=="Action"?"selected":"" ?>>Action</option>
            <option value="Comedy" <?= $genre=="Comedy"?"selected":"" ?>>Comedy</option>
            <option value="Drama" <?= $genre=="Drama"?"selected":"" ?>>Drama</option>
            <option value="Horror" <?= $genre=="Horror"?"selected":"" ?>>Horror</option>
            <option value="Romance" <?= $genre=="Romance"?"selected":"" ?>>Romance</option>
        </select>

        <label>Release Year</label>
        <input type="number" name="release_year" min="1900" max="2099" required value="<?= htmlspecialchars($release_year) ?>">

        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($description) ?></textarea>

        <label>Poster Image</label>
        <?php if($poster): ?>
            <img src="<?= htmlspecialchars($poster) ?>" alt="Current Poster" style="width:100%; height:200px; object-fit:cover; margin-bottom:0.5rem;">
        <?php endif; ?>
        <input type="file" name="poster" accept="image/*">

        <label>Rating (0-10)</label>
        <input type="number" name="rating" min="0" max="10" step="0.1" value="<?= htmlspecialchars($rating) ?>">

        <button type="submit">Update Movie</button>
    </form>
    <a href="index.php" class="back-link">← Back to Movies</a>
</div>
</body>
</html>
