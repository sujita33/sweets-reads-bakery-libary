<?php
// db_connection.php

// Database credentials
$host = 'localhost'; // Typically 'localhost'
$username = 'root';  // Your MySQL username
$password = 'Bhargav';      // Your MySQL password (empty for XAMPP)
$database = 'real4thsemproject';  // Name of your database

// Create a new connection to the database
$conn = new mysqli($host, $username, $password, $database);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optionally, set the character set to UTF-8 for better encoding
$conn->set_charset("utf8");
?>
