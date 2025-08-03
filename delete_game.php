<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'PixelHub');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "You do not have permission to perform this action.";
    exit();
}

if (isset($_GET['game_id'])) {
    $game_id = intval($_GET['game_id']);

    // Delete all related reviews, purchases, libraries, and developer games
    $deleteReviews = "DELETE FROM reviews WHERE game_id = ?";
    $stmt = $conn->prepare($deleteReviews);
    $stmt->bind_param("i", $game_id);
    $stmt->execute();
    $stmt->close();

    $deletePurchases = "DELETE FROM purchases WHERE game_id = ?";
    $stmt = $conn->prepare($deletePurchases);
    $stmt->bind_param("i", $game_id);
    $stmt->execute();
    $stmt->close();

    $deleteLibraries = "DELETE FROM user_libraries WHERE game_id = ?";
    $stmt = $conn->prepare($deleteLibraries);
    $stmt->bind_param("i", $game_id);
    $stmt->execute();
    $stmt->close();

    $deleteDevGames = "DELETE FROM developer_games WHERE game_id = ?";
    $stmt = $conn->prepare($deleteDevGames);
    $stmt->bind_param("i", $game_id);
    $stmt->execute();
    $stmt->close();

    // Finally, delete the game itself
    $deleteGame = "DELETE FROM games WHERE game_id = ?";
    $stmt = $conn->prepare($deleteGame);
    $stmt->bind_param("i", $game_id);
    
    if ($stmt->execute()) {
        echo "Game and all related data deleted successfully.";
        header('Location: view_games.php');
    } else {
        echo "Error deleting the game: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid game ID.";
}

$conn->close();
?>
