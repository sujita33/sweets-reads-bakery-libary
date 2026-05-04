<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation Bar</title>
    <style>
        /* Remove any default margin or padding */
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
        }

        /* Styling for navigation links */
        .navbar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 20px; /* Padding around the links */
            margin: 0 10px; /* Margin between links */
            font-size: 16px; /* Adjust font size for better readability */
            transition: all 0.3s ease; /* Smooth transition for hover effects */
            display: inline-block;
        }

        /* Styling for navigation links on hover */
        .navbar a:hover {
            background-color: #e6f4b3e3; /* Light background color on hover */
            color: #f06262; /* Change text color on hover */
            border-radius: 5px; /* Rounded edges for better aesthetics */
        }

        /* Responsive design: stack the navbar items vertically on small screens */
        @media screen and (max-width: 768px) {
            .navbar {
                text-align: left; /* Align text to the left for better readability */
                padding: 10px 20px;
            }

            .navbar a {
                display: block; /* Stack the navbar items */
                margin: 10px 0; /* Add margin between items */
                text-align: left; /* Align links to the left */
                padding-left: 20px; /* Add padding to the left for better alignment */
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="bakery_customeraccount_dashboard.php">Home Dashboard</a>
        <a href="../Index.php">Website Home</a>
        <a href="../UserFolder/orderSelection.php">Make Order</a>
        <a href="../UserFolder/OrderHistory.php">View Order History</a>
        <!-- <a href="admincatalog.php">Message admin</a> -->
        <a href="../UserFolder/LibraryLogin.php">Library Login</a>
        <a href="customerlogout.php">Logout</a>
    </nav>

</body>
</html>
