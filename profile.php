<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'PixelHub');

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get the logged-in user's details
$user_id = $_SESSION['user_id'];
$sql = "SELECT username, email, avatar FROM users WHERE user_id = $user_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found.";
    exit();
}

// Handle avatar upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['avatar'])) {
    $avatar = $_FILES['avatar'];
    
    // Check if file was uploaded
    if ($avatar['error'] == 0) {
        $avatarPath = 'uploads/avatars/' . basename($avatar['name']);
        
        // Move the uploaded file to the desired directory
        if (move_uploaded_file($avatar['tmp_name'], $avatarPath)) {
            // Update the user's avatar in the database
            $updateSql = "UPDATE users SET avatar='$avatarPath' WHERE user_id=$user_id";
            if ($conn->query($updateSql)) {
                echo "Avatar updated successfully!";
                // Refresh the page to show the new avatar
                header("Refresh:0");
            } else {
                echo "Failed to update avatar in database.";
            }
        } else {
            echo "Failed to upload avatar.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Your Profile</h1>


<?php if (!empty($user['avatar'])): ?>
    <p><strong>Avatar:</strong></p>
    <img src="<?php echo $user['avatar']; ?>" alt="Profile Avatar" style="max-width: 150px;">
<?php else: ?>
    <p>No avatar available.</p>
<?php endif; ?>

<!-- Form to upload new avatar -->
<form action="profile.php" method="POST" enctype="multipart/form-data">
    <label for="avatar">Upload a new avatar:</label>
    <input type="file" name="avatar" id="avatar" accept="image/*" required>
    <button type="submit">Upload</button>
</form>

<p><strong>Username:</strong> <?php echo $user['username']; ?></p>
<p><strong>Email:</strong> <?php echo $user['email']; ?></p>

<br>
<a href="view_games.php">View Games Store</a>
<a href="logout.php">Logout</a>

</body>
</html>

<?php $conn->close(); ?>
