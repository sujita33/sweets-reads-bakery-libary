<?php
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['customer_logged_in']) || !isset($_SESSION['customer_id'])) {
    header("Location: order.php");
    exit;
}

include('../db_connection.php');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all orders for the logged-in customer
$customer_id = $_SESSION['customer_id'];
$sql_orders = "SELECT * FROM Orders WHERE CustomerAccountID = ? ORDER BY CreatedAt DESC";
$stmt_orders = $conn->prepare($sql_orders);
$stmt_orders->bind_param("i", $customer_id);
$stmt_orders->execute();
$result_orders = $stmt_orders->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: url('../beautiful red donuts.png') no-repeat center center fixed;
            background-size: cover;
            background-blend-mode: lighten;
            opacity: 0.8; /* Make the background image faint */
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #444;
            margin-bottom: 20px;
        }

        .order {
            margin-bottom: 15px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background-color: #fafafa;
        }

        .order a {
            text-decoration: none;
            color: #f06262;
            font-weight: bold;
        }

        .order a:hover {
            text-decoration: underline;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .container {
                width: 95%;
                padding: 15px;
            }

            h1 {
                font-size: 1.5em;
                margin-bottom: 10px;
            }

            .order {
                padding: 10px;
                margin-bottom: 10px;
            }

            .order p {
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            body {
                font-size: 14px;
            }

            .container {
                width: 100%;
                padding: 10px;
            }

            .order {
                padding: 8px;
            }

            h1 {
                font-size: 1.2em;
            }

            .order p {
                font-size: 12px;
            }

            .order a {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <?php include('../customeraccount_navbar.php'); ?>
    <div class="container">
        <h1>Order History</h1>
        <?php if ($result_orders->num_rows > 0): ?>
            <?php while ($order = $result_orders->fetch_assoc()): ?>
                <div class="order">
                    <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order['OrderID']); ?></p>
                    <p><strong>Order Date:</strong> <?php echo htmlspecialchars($order['OrderDate']); ?></p>
                    <p><strong>Status:</strong> <?php echo htmlspecialchars($order['OrderStatus']); ?></p>
                    <p><strong>Total:</strong> <?php echo htmlspecialchars($order['Total']); ?></p> <!-- Display the total -->
                    <a href="OrderDetails.php?order_id=<?php echo $order['OrderID']; ?>">View Details</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No orders found.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php
$stmt_orders->close();
$conn->close();
?>
