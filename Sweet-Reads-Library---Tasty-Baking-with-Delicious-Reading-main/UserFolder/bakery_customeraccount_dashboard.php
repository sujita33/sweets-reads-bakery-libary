<?php
// Ensure the session is started
session_start();

// Redirect to login page if the customer is not logged in
if (!isset($_SESSION['customer_id'])) {
    header('Location: order.php');
    exit;
}

// Include database connection
include('../db_connection.php');

// Initialize $customer to null
$customer = null;

// Retrieve the customer ID from the session
$customer_id = $_SESSION['customer_id'];

// Fetch customer details from the database
$query = "SELECT * FROM CustomerAccount WHERE CustomerAccountID = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $customer = $result->fetch_assoc();
} else {
    // If no customer details are found, redirect to the login page
    header('Location: order.php');
    exit;
}

// Fetch recent orders
$query_orders = "SELECT * FROM Orders WHERE CustomerAccountID = ? ORDER BY OrderDate DESC LIMIT 5";
$stmt_orders = $conn->prepare($query_orders);
$stmt_orders->bind_param("i", $customer_id);
$stmt_orders->execute();
$result_orders = $stmt_orders->get_result();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: url('../cheese_bread.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1, h2 {
            color: #444;
            text-align: center;
            margin-bottom: 20px;
        }

        .welcome {
            text-align: center;
            margin-bottom: 30px;
        }

        .profile, .recent-orders {
            background-color: #fafafa;
            border: 1px solid #ddd;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .profile p, .recent-orders p {
            font-size: 16px;
            margin: 8px 0;
        }

        .order {
            background-color: #fff;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .order p {
            margin: 5px 0;
        }

        .actions {
            text-align: center;
            margin-top: 20px;
        }

        .actions a {
            display: inline-block;
            margin: 10px;
            padding: 12px 20px;
            background-color: #f06262;
            color: white;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .actions a:hover {
            background-color: #d04d4d;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            color: #888;
            font-size: 14px;
        }

        footer a {
            color: #f06262;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                width: 95%;
                padding: 15px;
            }

            h1, h2 {
                font-size: 1.5em;
            }

            .profile p, .recent-orders p {
                font-size: 14px;
            }

            .actions a {
                padding: 10px 15px;
                font-size: 14px;
                margin: 5px;
            }

            .order {
                font-size: 14px;
                padding: 8px;
            }
        }

        @media (max-width: 480px) {
            .profile, .recent-orders {
                padding: 15px;
            }

            .actions a {
                display: block;
                margin: 10px auto;
                width: 80%;
            }

            footer {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

<!-- Include Navbar -->
<?php include('../customeraccount_navbar.php'); ?>

<div class="container">
    <h1>Welcome to Your Dashboard</h1>

    <!-- Success Message for Account Linking -->
    <?php if (isset($_GET['link_success']) && $_GET['link_success'] == 1): ?>
        <p class="success" style="color: green; text-align: center;">Accounts successfully linked!</p>
    <?php endif; ?>

    <div class="welcome">
        <p>Hello, <strong><?php echo $customer ? htmlspecialchars($customer['FirstName'] . ' ' . $customer['LastName']) : 'Guest'; ?></strong>!</p>
    </div>

    <div class="profile">
        <h2>Your Profile</h2>
        <?php if ($customer): ?>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($customer['Email']); ?></p>
            <p><strong>Account Created:</strong> <?php echo htmlspecialchars($customer['AccountCreatedDate']); ?></p>
        <?php else: ?>
            <p>No profile information found.</p>
        <?php endif; ?>
    </div>

    <div class="recent-orders">
        <h2>Recent Orders</h2>
        <?php if ($result_orders->num_rows > 0): ?>
            <?php while ($order = $result_orders->fetch_assoc()): ?>
                <div class="order">
                    <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order['OrderID']); ?></p>
                    <p><strong>Order Date:</strong> <?php echo htmlspecialchars($order['OrderDate']); ?></p>
                    <p><strong>Status:</strong> <?php echo htmlspecialchars($order['OrderStatus']); ?></p>
                    <p><strong>Total:</strong> NPR <?php echo number_format($order['Total'], 2); ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No recent orders found.</p>
        <?php endif; ?>
    </div>

    <div class="actions">
    <a href="orderSelection.php">Place an Order</a>
    <a href="OrderHistory.php">View Order History</a>
</div>

</div>

<footer>
    <p>&copy; <?php echo date('Y'); ?> Sweet Reads Library | <a href="contact.php">Contact Us</a></p>
</footer>

</body>
</html>
