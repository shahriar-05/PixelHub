<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'PixelHub');

// Check if user is logged in
$loggedIn = isset($_SESSION['user_id']);

$sql = "SELECT * FROM games";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Games</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php if ($loggedIn): ?>
    <a href="logout.php">Logout</a>
<?php endif; ?>

    <h1>Game Store</h1>
    
    <?php if ($loggedIn): ?>
        <a href="upload_game.php">Upload Game</a>
    <?php else: ?>
        <p>Please <a href="login.php">log in</a> to upload games.</p>
    <?php endif; ?>

    <?php
    if ($result->num_rows > 0) {
        while ($game = $result->fetch_assoc()) {
            echo "<div>";
            echo "<h2>" . htmlspecialchars($game['title']) . "</h2>";
            echo "<p>Description: " . htmlspecialchars($game['description']) . "</p>";

            // Display profile picture
            $thumbnail2 = !empty($game['thumbnail2']) ? $game['thumbnail2'] : 'default_profile_pic.png';
            echo "<img src='" . htmlspecialchars($thumbnail2) . "' alt='Game Profile Picture' width='150'><br>";

            // Fetch average rating
            $game_id = $game['game_id'];
            $reviewSql = "SELECT AVG(rating) as avg_rating FROM reviews WHERE game_id = $game_id";
            $reviewResult = $conn->query($reviewSql);
            $avgRating = $reviewResult->fetch_assoc()['avg_rating'] ?: "No rating yet";
            echo "<p>Rating: " . htmlspecialchars($avgRating) . "/5</p>";

            if ($loggedIn) {
                echo "<a href='" . htmlspecialchars($game['thumbnail']) . "' download>Download Game</a><br>";
                echo "<a href='game_details.php?game_id=$game_id'>View Details</a><br>";
                // Add delete button
                echo "<a href='delete_game.php?game_id=$game_id' onclick=\"return confirm('Are you sure you want to delete this game?');\">Delete Game</a><br>";
            } else {
                echo "<p>Please <a href='login.php'>log in</a> to download or review games.</p>";
            }

            echo "</div><hr>";
        }
    } else {
        echo "No games available.";
    }
    ?>

</body>
</html>

<?php $conn->close(); ?>
