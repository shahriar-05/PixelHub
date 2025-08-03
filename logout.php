<?php
session_start();
session_destroy(); // Destroy the session and log out the user
header('Location: index.php'); // Redirect back to the homepage
exit();
