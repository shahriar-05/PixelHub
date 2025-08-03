<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'PixelHub'); // Adjust credentials as needed

if (isset($_GET['game_id'])) {
    $game_id = intval($_GET['game_id']);

    // Fetch game details
    $sql = "SELECT * FROM games WHERE game_id = $game_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $game = $result->fetch_assoc();
    } else {
        echo "Game not found.";
        exit();
    }
} else {
    echo "No game selected.";
    exit();
}

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $rating = intval($_POST['rating']);
    $comment = $conn->real_escape_string($_POST['comment']);

    // Insert review into the database
    $sql = "INSERT INTO reviews (user_id, game_id, rating, comment) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iiis', $user_id, $game_id, $rating, $comment);

    if ($stmt->execute()) {
        echo "<p>Review submitted successfully!</p>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1><?php echo $game['title']; ?></h1>
    <p><strong>Description:</strong> <?php echo $game['description']; ?></p>
    <p><strong>Category:</strong> <?php echo $game['category']; ?></p>
    <p><strong>Platform:</strong> <?php echo $game['platform']; ?></p>
    
    <!-- Display the profile picture (thumbnail2) -->
    <?php if (!empty($game['thumbnail2'])): ?>
        <img src="<?php echo $game['thumbnail2']; ?>" alt="Game Profile Picture" style="max-width: 300px;">
    <?php else: ?>
        <p>No profile picture available for this game.</p>
    <?php endif; ?>

    <!-- You can also show the game file thumbnail if needed -->
    <?php if (!empty($game['thumbnail'])): ?>
        <p><strong>Game File:</strong> <a href="<?php echo $game['thumbnail']; ?>" download>Download Game</a></p>
    <?php endif; ?>

    <h2>Reviews</h2>
    <?php
    // Fetch reviews for the game
    $reviewSql = "SELECT r.rating, r.comment, u.username FROM reviews r JOIN users u ON r.user_id = u.user_id WHERE r.game_id = $game_id";
    $reviewResult = $conn->query($reviewSql);

    if ($reviewResult->num_rows > 0) {
        while ($review = $reviewResult->fetch_assoc()) {
            echo "<div>";
            echo "<strong>" . htmlspecialchars($review['username']) . "</strong> rated it " . htmlspecialchars($review['rating']) . "/5<br>";
            echo "<p>" . htmlspecialchars($review['comment']) . "</p>";
            echo "</div><hr>";
        }
    } else {
        echo "<p>No reviews yet. Be the first to review!</p>";
    }
    ?>

    <!-- Review submission form -->
    <?php if (isset($_SESSION['user_id'])): ?>
        <h3>Submit Your Review</h3>
        <form action="" method="POST">
            <label for="rating">Rating (1-5):</label>
            <input type="number" name="rating" min="1" max="5" required>
            <br>
            <label for="comment">Comment:</label>
            <textarea name="comment" required></textarea>
            <br>
            <button type="submit">Submit Review</button>
        </form>
    <?php else: ?>
        <p>Please <a href="login.php">log in</a> to submit a review.</p>
    <?php endif; ?>

    <p><a href="view_games.php">Back to Games List</a></p>
</body>
</html>

<?php $conn->close(); ?>
