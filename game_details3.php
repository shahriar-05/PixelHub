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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Details</title>
    <!-- <link rel="stylesheet" href="style.css"> -->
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

    <p><a href="view_games.php">Back to Games List</a></p>
</body>
</html>

<?php $conn->close(); ?>
