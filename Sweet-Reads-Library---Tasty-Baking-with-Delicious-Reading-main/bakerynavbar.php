<?php
// Ensure session is started if needed
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
    /* Reset margin and padding for the entire page */
    html, body {
        margin: 0;
        padding: 0;
    }

    /* Styling for the navigation bar */
    .navbar {
        background-color: #333;
        padding: 15px 0; /* Top and bottom padding */
        text-align: center;
        position: sticky;
        top: 0;
        z-index: 1000; /* Ensure the navbar is always on top */
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Optional: Add a subtle shadow for aesthetics */
    }

    /* Styling for navigation links */
    .navbar a {
        color: #fff;
        text-decoration: none;
        padding: 10px 20px; /* Padding around the links */
        margin: 0 10px; /* Margin between links */
        font-size: 16px; /* Adjust font size for better readability */
        transition: all 0.3s ease; /* Smooth transition for hover effects */
        display: inline-block; /* Make the links inline */
    }

    /* Styling for navigation links on hover */
    .navbar a:hover {
        background-color: #e6f4b3e3; /* Light background color on hover */
        color: #f06262; /* Change text color on hover */
        border-radius: 5px; /* Rounded edges for better aesthetics */
    }

    /* Styling for the hamburger menu icon (hidden by default) */
    .navbar .menu-icon {
        display: none;
        font-size: 30px;
        color: #fff;
        cursor: pointer;
    }

    /* Responsive styles */
    @media (max-width: 768px) {
        /* Hide the links on small screens */
        .navbar a {
            display: none;
            width: 100%; /* Make the links take up full width */
            text-align: center; /* Center the text */
            padding: 15px 0; /* Adjust padding */
        }

        /* Show the hamburger menu icon */
        .navbar .menu-icon {
            display: block;
            position: absolute;
            top: 15px;
            right: 20px;
        }

        /* When the navbar is expanded, display the links */
        .navbar.active a {
            display: block;
        }
    }
</style>

<nav class="navbar">
    <span class="menu-icon" onclick="toggleMenu()">&#9776;</span>
    <a href="/Index.php">Home</a>
    <a href="/Library.php">Library</a>
    <a href="/Menu_Folder/Menu.php">Menu</a>
    <a href="/UserFolder/order.php">Login to website</a>
    <a href="/UserFolder/order.php">Order</a>
</nav>

<script>
    // Function to toggle the menu visibility on small screens
    function toggleMenu() {
        const navbar = document.querySelector('.navbar');
        navbar.classList.toggle('active');
    }
</script>
