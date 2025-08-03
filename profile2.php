<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'PixelHub'); // Adjust credentials as needed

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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Profile</title>
</head>
<body>

<h1>Your Profile</h1>
<p><strong>Username:</strong> <?php echo $user['username']; ?></p>
<p><strong>Email:</strong> <?php echo $user['email']; ?></p>

<?php if (!empty($user['avatar'])): ?>
    <p><strong>Avatar:</strong></p>
    <img src="<?php echo $user['avatar']; ?>" alt="Profile Avatar" style="max-width: 150px;">
<?php else: ?>
    <p>No avatar available.</p>
<?php endif; ?>

<br>
<!-- Button to go to the Games Store -->
<a href="view_games.php">View Games Store</a>
<a href="logout.php">Logout</a>

</body>
</html>

<?php $conn->close(); ?>
