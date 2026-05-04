<?php
// Start session
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: websiteadminLogin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('../newHellomynameisAdmin.png') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            opacity: 0.8; /* Make the background image faint */
        }

        /* Ensure main content has a higher z-index */
        .overlay, .container {
            position: relative;
            z-index: 2;
        }

        /* Navbar styling */
        .navbar {
            background-color: #333;
            padding: 15px 0;
            text-align: center;
            position: sticky;
            top: 0;
            width: 100%;
            z-index: 3;
        }

        .navbar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            margin: 0 10px;
            display: inline-block;
        }

        .navbar a:hover {
            background-color: #e6f4b3e3;
            color: #f06262;
        }

        /* Dashboard styling */
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 50px auto;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            width: 300px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .card h2 {
            color: #333;
            margin-bottom: 15px;
        }

        .card p {
            color: #666;
            margin-bottom: 20px;
        }

        .card a {
            display: inline-block;
            padding: 10px 20px;
            background-color: #333;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .card a:hover {
            background-color: #f06262;
        }

        @media screen and (max-width: 768px) {
            .cards {
                flex-direction: column;
                align-items: center;
            }

            .card {
                width: 90%;
            }
        }
    </style>
</head>
<body>
    <?php include '../admin_navbar.php'; ?>

    <div class="container">
        <h1>Welcome to the Admin Dashboard</h1>
        <p style="text-align:center;">Manage all aspects of your bakery and library from this dashboard.</p>

        <div class="cards">
            <div class="card">
                <h2>Manage Orders</h2>
                <p>Check and manage all customer orders. Update their statuses as needed.</p>
                <a href="manage_orders.php">Go to Orders</a>
            </div>
            <div class="card">
                <h2>Manage Products</h2>
                <p>Add, update, or remove products from your bakery's inventory.</p>
                <a href="manage_products.php">Go to Products</a>
            </div>
            <div class="card">
                <h2>Manage Accounts</h2>
                <p>View and manage user accounts for the website and bakery system.</p>
                <a href="manage_accounts.php">Go to Accounts</a>
            </div>
            <div class="card">
                <h2>Library Catalog</h2>
                <p>Manage library books and resources available to users.</p>
                <a href="admincatalog.php">Go to Catalog</a>
            </div>
            <div class="card">
                <h2>Register Library Users</h2>
                <p>Register new users for the library system.</p>
                <a href="registerUser.php">Go to Registration</a>
            </div>
            <div class="card">
                <h2>Check In/Out Books</h2>
                <p>Manage the check-in and check-out of library books.</p>
                <a href="CheckInandCheckOutBook.php">Go to Check In/Out</a>
            </div>
            <div class="card">
                <h2>Library User Information</h2>
                <p>View and manage information about library users.</p>
                <a href="UserInfo.php">Go to User Information</a>
            </div>
            <div class="card">
                <h2>Manage Fines</h2>
                <p>Add or remove fines for library users.</p>
                <a href="Manage_Fines.php">Go to Manage Fines</a>
            </div>
            <div class="card">
                <h2>Register new book and update book availability</h2>
                <a href="RegisterNewBook.php">Register New Book</a>
            </div>
        </div>
    </div>
</body>
</html>
