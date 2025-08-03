<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'PixelHub'); // Adjust the database name if needed

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id']; // Get the logged-in user's ID from the session
    $game_id = $_POST['game_id'];     // The game ID is passed from the form (hidden input)
    $rating = $_POST['rating'];       // User's rating from the form (1-5)
    $comment = $_POST['comment'];     // User's review comment from the form

    // Insert the review into the database
    $sql = "INSERT INTO reviews (user_id, game_id, rating, comment, review_date) VALUES (?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iiis', $user_id, $game_id, $rating, $comment);

    if ($stmt->execute()) {
        // On successful review submission, redirect back to the game details page
        header("Location: game_details.php?game_id=" . $game_id);
        exit();
    } else {
        echo "Error: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>
