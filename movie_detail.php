<?php
require 'db.php';
session_start();

if(!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->execute([$id]);
$movie = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$movie){
    echo "Movie not found.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($movie['title']) ?></title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .movie-detail {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            margin-top: 2rem;
        }
        .movie-poster {
            max-width: 300px;
            width: 100%;
            border-radius: 8px;
        }
        .movie-info {
            flex: 1;
            min-width: 250px;
        }
        .rating .star {
            color: gold;
            font-size: 20px;
        }
        .rating .empty {
            color: #555;
        }
    </style>
</head>
<body>
<div class="container">
    <a href="index.php" class="btn">← Back to List</a>

    <div class="movie-detail">
        <img src="<?= htmlspecialchars($movie['poster'] ?: 'assets/img/default.jpg') ?>" alt="Poster" class="movie-poster">
        <div class="movie-info">
            <h1><?= htmlspecialchars($movie['title']) ?></h1>
            <p><strong>Genre:</strong> <?= htmlspecialchars($movie['genre']) ?></p>
            <p><strong>Year:</strong> <?= $movie['release_year'] ?></p>
            <p><strong>Description:</strong> <?= htmlspecialchars($movie['description'] ?: "No description") ?></p>
            <p><strong>Rating:</strong> <?= htmlspecialchars($movie['rating'] ?: "N/A") ?>/10</p>

            <!-- Stars Display -->
            <?php if(isset($movie['rating'])): 
                $rating = $movie['rating'];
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
            <?php endif; ?>

        </div>
    </div>
</div>
</body>
</html>
