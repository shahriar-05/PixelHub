<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'PixelHub'); // Adjust database name if needed

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $platform = $_POST['platform'];
    $price = $_POST['price'] ?: 0.00; // Default price to 0 if not provided
    
    // File upload handling
    $target_dir = "uploads/"; // Directory where game files will be stored
    $game_file = $target_dir . basename($_FILES["game_file"]["name"]);
    $upload_ok = 1;
    $file_type = strtolower(pathinfo($game_file, PATHINFO_EXTENSION));

    // Check if the uploaded file is a valid format (you can add more formats here)
    $allowed_formats = array("zip", "rar", "txt"); // Example: Game files (zipped or exe)
    if (!in_array($file_type, $allowed_formats)) {
        echo "Sorry, only ZIP, RAR and txt files are allowed.";
        $upload_ok = 0;
    }

    // Check if file upload is successful
    if ($upload_ok && move_uploaded_file($_FILES["game_file"]["tmp_name"], $game_file)) {
        // Insert game info into the database
        $sql = "INSERT INTO games (title, description, category, platform, price, thumbnail, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssssis', $title, $description, $category, $platform, $price, $game_file);

        if ($stmt->execute()) {
            echo "Game uploaded successfully!";
            header('Location: view_games.php'); // Redirect to the games list
            exit();
        } else {
            echo "Error: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "There was an error uploading your game file.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Game</title>
</head>
<body>
    <h2>Upload Your Game</h2>
    <form action="upload_game.php" method="POST" enctype="multipart/form-data">
        <label for="title">Game Title:</label>
        <input type="text" name="title" required><br>

        <label for="description">Description:</label>
        <textarea name="description" required></textarea><br>

        <label for="category">Category:</label>
        <input type="text" name="category" required><br>

        <label for="platform">Platform:</label>
        <input type="text" name="platform" required><br>

        <label for="price">Price (USD):</label>
        <input type="number" step="0.01" name="price"><br>

        <label for="game_file">Select Game File to Upload:</label>
        <input type="file" name="game_file" required><br>

        <button type="submit">Upload Game</button>
    </form>
</body>
</html>
