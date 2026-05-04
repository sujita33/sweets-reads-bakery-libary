<?php
// Start the session
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['customer_logged_in']) || !isset($_SESSION['customer_id'])) {
    header("Location: order.php");
    exit;
}

// Include database connection
include('../db_connection.php');

// Get the order ID from the URL
if (!isset($_GET['order_id'])) {
    die("Order ID is required.");
}
$order_id = $_GET['order_id'];

// Fetch order details
$order_sql = "SELECT Orders.OrderID, Orders.OrderDate, Orders.Total, Orders.OrderStatus, 
                     CONCAT(CustomerAccount.FirstName, ' ', CustomerAccount.LastName) AS CustomerName
              FROM Orders
              JOIN CustomerAccount ON Orders.CustomerAccountID = CustomerAccount.CustomerAccountID
              WHERE Orders.OrderID = ?";

$stmt = $conn->prepare($order_sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order_result = $stmt->get_result();

if ($order_result->num_rows === 0) {
    die("Invalid Order ID.");
}

$order = $order_result->fetch_assoc();

// Fetch order items
$order_items_sql = "SELECT oi.ProductID, p.Name AS ProductName, oi.Quantity, oi.Price, oi.Subtotal
                    FROM OrderItem oi
                    JOIN Products p ON oi.ProductID = p.ProductID
                    WHERE oi.OrderID = ?";
$item_stmt = $conn->prepare($order_items_sql);
$item_stmt->bind_param("i", $order_id);
$item_stmt->execute();
$order_items_result = $item_stmt->get_result();

// Prepare order items for display
$order_items = [];
while ($row = $order_items_result->fetch_assoc()) {
    $order_items[] = $row;
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Receipt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        .total {
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>
<body>
<?php include('../customeraccount_navbar.php'); ?>

    <h1>Order Receipt</h1>
    <h3>Order Details</h3>
    <p><strong>Order ID:</strong> <?= $order['OrderID']; ?></p>
    <p><strong>Customer Name:</strong> <?= $order['CustomerName']; ?></p>
    <p><strong>Order Date:</strong> <?= $order['OrderDate']; ?></p>
    <p><strong>Order Status:</strong> <?= $order['OrderStatus']; ?></p>

    <h3>Order Items</h3>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order_items as $item): ?>
                <tr>
                    <td><?= $item['ProductName']; ?></td>
                    <td><?= $item['Quantity']; ?></td>
                    <td>₹<?= number_format($item['Price'], 2); ?></td>
                    <td>₹<?= number_format($item['Subtotal'], 2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="total">Total Price: ₹<?= number_format($order['Total'], 2); ?></p>
</body>
</html>
