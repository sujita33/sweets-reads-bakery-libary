<?php
// Start the session
session_start();

include('../db_connection.php');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure the user is logged in
if (!isset($_SESSION['customer_logged_in']) || !isset($_SESSION['customer_id'])) {
    header("Location: order.php");
    exit;
}

// Get the customer ID
$customer_id = $_SESSION['customer_id'];

// Get the current date
$order_date = date('Y-m-d');

// Initialize the total amount
$total_price = 0.00;

// Insert order items
$units = $_POST['units'];
$dozens = $_POST['dozens'];
$unit_prices = $_POST['unit_prices'];
$dozen_prices = $_POST['dozen_prices'];

// Prepare the order insert first (so we can get the order ID)
$order_sql = "INSERT INTO Orders (CustomerAccountID, OrderDate, OrderStatus, Total) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($order_sql);
$order_status = "Pending"; // Default status
$stmt->bind_param("issd", $customer_id, $order_date, $order_status, $total_price);
$stmt->execute();
$order_id = $stmt->insert_id;  // Get the ID of the newly inserted order

// Insert order items only for products with a non-zero quantity
foreach ($units as $product_id => $unit_qty) {
    $unit_price = $unit_prices[$product_id];  
    $dozen_qty = $dozens[$product_id] ?? 0;
    $dozen_price = $dozen_prices[$product_id];  

    if ($unit_qty > 0 || $dozen_qty > 0) {
        // Calculate total quantity and subtotal
        $total_quantity = $unit_qty + ($dozen_qty * 12);
        $subtotal = ($unit_qty * $unit_price) + ($dozen_qty * $dozen_price);

        // Add to the total price
        $total_price += $subtotal;

        // Insert into OrderItem table
        $order_item_sql = "INSERT INTO OrderItem (OrderID, ProductID, Quantity, Price, Subtotal) VALUES (?, ?, ?, ?, ?)";
        $order_item_stmt = $conn->prepare($order_item_sql);

        // Use unit price for single units, and dozen price for dozens
        $price = $unit_qty > 0 ? $unit_price : $dozen_price;

        $order_item_stmt->bind_param("iiidd", $order_id, $product_id, $total_quantity, $price, $subtotal);
        $order_item_stmt->execute();
    }
}

// Update the order total
$order_update_sql = "UPDATE Orders SET Total = ? WHERE OrderID = ?";
$order_update_stmt = $conn->prepare($order_update_sql);
$order_update_stmt->bind_param("di", $total_price, $order_id);
$order_update_stmt->execute();

// Close the database connection
$conn->close();

// Redirect to the payment page or success page
header("Location: order_receipt.php?order_id=" . $order_id);
exit;
?>
