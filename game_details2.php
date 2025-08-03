<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'PixelHub'); // Adjust credentials as needed

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$game_id = $_GET['game_id'];

// Fetch game details
$gameSql = "SELECT * FROM games WHERE game_id = ?";
$stmt = $conn->prepare($gameSql);
$stmt->bind_param('i', $game_id);
$stmt->execute();
$game = $stmt->get_result()->fetch_assoc();

// Fetch reviews
$reviewSql = "SELECT users.username, reviews.rating, reviews.comment FROM reviews JOIN users ON reviews.user_id = users.user_id WHERE game_id = ?";
$stmt = $conn->prepare($reviewSql);
$stmt->bind_param('i', $game_id);
$stmt->execute();
$reviews = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Details</title>
</head>
<body>
    <h1><?= $game['title'] ?></h1>
    <p><?= $game['description'] ?></p>

    <h3>Reviews</h3>
    <?php while ($review = $reviews->fetch_assoc()): ?>
        <p><strong><?= $review['username'] ?></strong> rated: <?= $review['rating'] ?>/5</p>
        <p><?= $review['comment'] ?></p>
        <hr>
    <?php endwhile; ?>

    <h3>Submit Your Review</h3>
    <form action="submit_review.php" method="POST">
        <input type="hidden" name="game_id" value="<?= $game_id ?>">
        <label for="rating">Rating:</label>
        <select name="rating" required>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select>

        <label for="comment">Comment:</label>
        <textarea name="comment" required></textarea>

        <button type="submit">Submit Review</button>
    </form>
</body>
</html>

<?php $conn->close(); ?>
