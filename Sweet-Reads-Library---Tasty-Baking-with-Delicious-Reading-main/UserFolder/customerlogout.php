<?php
// Start the session
session_start();

// Unset all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to the login or home page
header("Location: order.php"); // Change this to your desired page (e.g., "order.php" or "index.php")
exit;
?>
