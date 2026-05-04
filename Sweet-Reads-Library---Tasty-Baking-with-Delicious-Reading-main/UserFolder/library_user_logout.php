<?php
// Start the session
session_start();

// Unset the library-related session variables
unset($_SESSION['library_logged_in']);
unset($_SESSION['UserID_Library']);  // If you have this session variable for the library user ID

// Optionally, destroy the library session completely
// session_destroy();  // Uncomment this if you want to destroy the session entirely for the library system

// Redirect the user back to the library login page or the user dashboard
header("location: lib_userdashboard.php");  // This takes the user back to the dashboard
exit;
?>
