<?php
require 'db.php';
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit;
}

$search = $_GET['search'] ?? '';
if ($search) {
    $stmt = $conn->prepare("SELECT * FROM movies WHERE title LIKE ? OR genre LIKE ? ORDER BY created_at DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $conn->query("SELECT * FROM movies ORDER BY created_at DESC");
}
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Movie List</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<!-- Search Bar -->
<div class="search-container">
    <form method="GET">
        <input type="text" name="search" placeholder="Search movies by title or genre..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
    </form>
</div>

<!-- Section Header -->
<div class="section-header">
    <h1>🎬 Latest Movies</h1>
    <p>Discover the newest additions to our collection</p>
</div>

<!-- Movie Cards -->
<div class="card-grid">
    <?php foreach ($movies as $movie): ?>
        <div class="card">
            <a href="movie_detail.php?id=<?= $movie['id'] ?>">
                <img src="<?= htmlspecialchars($movie['poster'] ?: 'assets/img/default.jpg') ?>" alt="Poster">
            </a>
            <div class="card-overlay">
                <h3><?= htmlspecialchars($movie['title']) ?></h3>
                <p><?= htmlspecialchars($movie['genre']) ?> • <?= $movie['release_year'] ?></p>

                <!-- Rating Stars -->
                <?php
                $rating = $movie['rating'] ?? 0;
                $fullStars = floor($rating);
                $halfStar = ($rating - $fullStars) >= 0.5 ? true : false;
                $emptyStars = 10 - $fullStars - ($halfStar ? 1 : 0);
                ?>
                <div class="rating">
                    <?php for($i=0; $i<$fullStars; $i++): ?>
                        <span class="star">&#9733;</span>
                    <?php endfor; ?>
                    <?php if($halfStar): ?>
                        <span class="star">&#9733;</span> 
                    <?php endif; ?>
                    <?php for($i=0; $i<$emptyStars; $i++): ?>
                        <span class="star empty">&#9733;</span>
                    <?php endfor; ?>
                </div>

                <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <div class="card-buttons">
                    <a href="edit_movie.php?id=<?= $movie['id'] ?>">Edit</a>
                    <a href="delete_movie.php?id=<?= $movie['id'] ?>" style="background:#444;">Delete</a>
                </div>
                <?php endif; ?>

            </div>
        </div>
    <?php endforeach; ?>
</div>






</body>
</html>
