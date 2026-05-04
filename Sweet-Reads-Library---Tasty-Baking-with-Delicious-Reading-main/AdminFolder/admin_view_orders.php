<?php
// Start the session
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: websiteadminLogin.php");
    exit();
}

// Include database connection
include('../db_connection.php');

// Get the order ID from the URL
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// Fetch order details including the total
$sql_order = "SELECT o.OrderID, o.OrderDate, o.OrderStatus, o.Total, c.FirstName, c.LastName 
              FROM Orders o 
              JOIN CustomerAccount c ON o.CustomerAccountID = c.CustomerAccountID 
              WHERE o.OrderID = ?";
$stmt_order = $conn->prepare($sql_order);
$stmt_order->bind_param("i", $order_id);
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
    <title>Admin View Order</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; }
        .container { width: 90%; margin: 20px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1, h2 { text-align: center; }
        .order-item { border: 1px solid #ddd; padding: 10px; margin-bottom: 10px; background: #fafafa; }
        .order-item p { margin: 5px 0; }
    </style>
</head>
<body>
<?php include '../admin_navbar.php'; ?>
    <div class="container">
        <h1>Order Details</h1>
        <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order['OrderID']); ?></p>
        <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['FirstName'] . " " . $order['LastName']); ?></p>
        <p><strong>Order Date:</strong> <?php echo htmlspecialchars($order['OrderDate']); ?></p>
        <p><strong>Status:</strong> <?php echo htmlspecialchars($order['OrderStatus']); ?></p>
        <p><strong>Total:</strong> ₹<?php echo number_format($order['Total'], 2); ?></p>
        
        <h2>Items</h2>
        <?php if ($result_items->num_rows > 0): ?>
            <?php while ($item = $result_items->fetch_assoc()): ?>
                <div class="order-item">
                    <p><strong>Product Name:</strong> <?php echo htmlspecialchars($item['Name']); ?></p>
                    <p><strong>Quantity:</strong> <?php echo htmlspecialchars($item['Quantity']); ?></p>
                    <p><strong>Price:</strong> ₹<?php echo number_format($item['Price'], 2); ?></p>
                    <p><strong>Subtotal:</strong> ₹<?php echo number_format($item['Subtotal'], 2); ?></p>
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
