<?php
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['customer_logged_in']) || !isset($_SESSION['customer_id'])) {
    header("Location: order.php");
    exit;
}

// Include database connection
include('../db_connection.php');

// Get the order ID from the URL
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// Fetch order details including the total
$sql_order = "SELECT * FROM Orders WHERE OrderID = ? AND CustomerAccountID = ?";
$stmt_order = $conn->prepare($sql_order);
$stmt_order->bind_param("ii", $order_id, $_SESSION['customer_id']);
$stmt_order->execute();
$result_order = $stmt_order->get_result();

if ($result_order->num_rows === 1) {
    $order = $result_order->fetch_assoc();

    // Fetch order items
    $sql_items = "SELECT oi.Quantity, oi.Price, oi.Subtotal, p.Name 
                  FROM OrderItem oi 
                  JOIN Products p ON oi.ProductID = p.ProductID 
                  WHERE oi.OrderID = ?";
    $stmt_items = $conn->prepare($sql_items);
    $stmt_items->bind_param("i", $order_id);
    $stmt_items->execute();
    $result_items = $stmt_items->get_result();
} else {
    die("Order not found or access denied.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: url('../cinnamon rolls on grill.png') no-repeat center center fixed;
            background-size: cover;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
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

        .order-item {
            margin-bottom: 15px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background-color: #fafafa;
            display: flex;
            flex-direction: column;
        }

        .order-item p {
            margin: 5px 0;
        }

        .order-item strong {
            color: #555;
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

            .order-item {
                padding: 10px;
                margin-bottom: 10px;
            }

            .order-item p {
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

            .order-item {
                padding: 8px;
            }

            h1 {
                font-size: 1.2em;
            }

            .order-item p {
                font-size: 12px;
            }

            .order-item strong {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
<?php include('../customeraccount_navbar.php'); ?>
<div class="container">
    <h1>Order Details</h1>
    <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order['OrderID']); ?></p>
    <p><strong>Order Date:</strong> <?php echo htmlspecialchars($order['OrderDate']); ?></p>
    <p><strong>Status:</strong> <?php echo htmlspecialchars($order['OrderStatus']); ?></p>
    <p><strong>Total:</strong> <?php echo number_format($order['Total'], 2); ?></p> <!-- Display the total -->

    <h2>Items</h2>
    <?php if ($result_items->num_rows > 0): ?>
        <?php while ($item = $result_items->fetch_assoc()): ?>
            <div class="order-item">
                <p><strong>Product Name:</strong> <?php echo htmlspecialchars($item['Name']); ?></p>
                <p><strong>Quantity:</strong> <?php echo htmlspecialchars($item['Quantity']); ?></p>
                <p><strong>Subtotal:</strong> NPR <?php echo number_format($item['Subtotal'], 2); ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No items found for this order.</p>
    <?php endif; ?>
</div>
</body>
</html>

<?php
$stmt_order->close();
$stmt_items->close();
$conn->close();
?>
