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

// Search functionality
$search_query = "";
if (isset($_GET['search'])) {
    $search_query = $_GET['search'];
}

$sql = "SELECT o.OrderID, o.OrderDate, o.OrderStatus, o.Total, o.Payment, c.FirstName, c.LastName 
        FROM Orders o
        JOIN CustomerAccount c ON o.CustomerAccountID = c.CustomerAccountID
        WHERE o.OrderID LIKE ? OR c.FirstName LIKE ? OR c.LastName LIKE ?
        ORDER BY o.CreatedAt DESC";

$stmt = $conn->prepare($sql);
$search_param = '%' . $search_query . '%';
$stmt->bind_param("sss", $search_param, $search_param, $search_param);
$stmt->execute();
$result = $stmt->get_result();

// Update order status and payment method
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['order_status'];
    $new_payment = $_POST['payment'];
    
    $update_sql = "UPDATE Orders SET OrderStatus = ?, Payment = ? WHERE OrderID = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssi", $new_status, $new_payment, $order_id);
    
    if ($update_stmt->execute()) {
        echo "<script>alert('Order status and payment method updated successfully!'); window.location.href='manage_orders.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; }
        .container { width: 90%; margin: 20px auto; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #333; color: white; }
        input[type="search"] { width: 300px; padding: 8px; margin: 10px 0; }
        select, button { padding: 8px; }
        form { margin: 0; }
    </style>
</head>
<body>
<?php include '../admin_navbar.php'; ?>
    <div class="container">
        <h1>Manage Orders</h1>
        <form method="GET" action="">
            <input type="search" name="search" placeholder="Search by Order ID or Customer Name" value="<?php echo htmlspecialchars($search_query); ?>">
            <button type="submit">Search</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Action</th>
                    <th>View Order</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($order = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $order['OrderID']; ?></td>
                            <td><?php echo $order['FirstName'] . " " . $order['LastName']; ?></td>
                            <td><?php echo $order['OrderDate']; ?></td>
                            <td><?php echo $order['OrderStatus']; ?></td>
                            <td><?php echo "₹" . $order['Total']; ?></td>
                            <td><?php echo $order['Payment'] ? $order['Payment'] : "Not Selected"; ?></td>
                            <td>
                                <form method="POST" action="">
                                    <input type="hidden" name="order_id" value="<?php echo $order['OrderID']; ?>">
                                    <select name="order_status">
                                        <option value="Pending" <?php echo $order['OrderStatus'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Completed" <?php echo $order['OrderStatus'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                    </select>
                                    <select name="payment">
                                        <option value="Cash" <?php echo $order['Payment'] === 'Cash' ? 'selected' : ''; ?>>Cash</option>
                                        <option value="Online" <?php echo $order['Payment'] === 'Online' ? 'selected' : ''; ?>>Online</option>
                                        <option value="" <?php echo !$order['Payment'] ? 'selected' : ''; ?>>Not Selected</option>
                                    </select>
                                    <button type="submit" name="update_order">Update</button>
                                </form>
                            </td>
                            <td>
                                <a href="admin_view_orders.php?order_id=<?php echo $order['OrderID']; ?>">
                                    <button>View Order</button>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8">No orders found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
