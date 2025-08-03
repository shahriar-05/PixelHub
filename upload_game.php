<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'PixelHub'); // Adjust credentials as needed

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $platform = $_POST['platform'];
    $price = $_POST['price'];

    // Handle game file (thumbnail)
    $targetDir = "uploads/";
    $gameFile = $_FILES['thumbnail']['name'];
    $targetFile = $targetDir . basename($gameFile);
    move_uploaded_file($_FILES['thumbnail']['tmp_name'], $targetFile);

    // Handle game profile picture (thumbnail2)
    $profilePic = $_FILES['thumbnail2']['name'];
    $targetProfilePic = $targetDir . basename($profilePic);
    move_uploaded_file($_FILES['thumbnail2']['tmp_name'], $targetProfilePic);

    // Insert game details into database
    $stmt = $conn->prepare("INSERT INTO games (title, description, category, platform, thumbnail, thumbnail2, price) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssd", $title, $description, $category, $platform, $targetFile, $targetProfilePic, $price);
    
    if ($stmt->execute()) {
        echo "Game uploaded successfully!";
        header('Location: view_games.php');
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Game</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Upload a Game</h1>
    <form action="upload_game.php" method="post" enctype="multipart/form-data">
        <label for="title">Game Title:</label>
        <input type="text" name="title" required><br>

        <label for="description">Description:</label>
        <textarea name="description" required></textarea><br>

        <label for="category">Category:</label>
        <input type="text" name="category" required><br>

        <label for="platform">Platform:</label>
        <input type="text" name="platform" required><br>

        <label for="price">Price:</label>
        <input type="number" step="0.01" name="price" required><br>

        <label for="thumbnail">Game File:</label>
        <input type="file" name="thumbnail" required><br>

        <label for="thumbnail2">Game Profile Picture:</label>
        <input type="file" name="thumbnail2" required><br>

        <input type="submit" value="Upload Game">
    </form>
</body>
</html>
