<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Welcome to PixelHub</h1>

    <?php
    // If the user is logged in, show a welcome message and the option to view games
    if (isset($_SESSION['user_id'])) {
        echo "<p>Welcome back, user!</p>";
        echo "<a href='view_games.php'>View Games</a><br>";
        echo "<a href='logout.php'>Logout</a>";
    } else {
        // If the user is not logged in, show options to login or sign up
        echo "<p>Please <a href='login.php'>Login</a> or <a href='register.php'>Sign Up</a></p>";
    }
    ?>
</body>
</html>
