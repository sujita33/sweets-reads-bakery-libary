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

// Fetch customer accounts
$sql = "SELECT ca.CustomerAccountID, ca.FirstName, ca.LastName, ca.Email, ca.Username, ca.AccountCreatedDate, ca.IsActive, ul.LibraryCardNumber, ul.PIN
        FROM CustomerAccount ca
        LEFT JOIN User_LibraryAccount ul ON ca.Email = ul.Email
        ORDER BY ca.CustomerAccountID ASC";
$result = $conn->query($sql);

// Update account status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $account_id = $_POST['account_id'];
    $new_status = $_POST['account_status'];

    $update_sql = "UPDATE CustomerAccount SET IsActive = ? WHERE CustomerAccountID = ?";
    $update_stmt = $conn->prepare($update_sql);
    $new_status = $new_status === 'Deactivate' ? 0 : 1; // Convert to boolean
    $update_stmt->bind_param("ii", $new_status, $account_id);
    if ($update_stmt->execute()) {
        echo "<script>alert('Account status updated successfully!'); window.location.href='manage_accounts.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customer Accounts</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; }
        .container { width: 90%; margin: 20px auto; padding: 20px; background-color: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #333; color: white; }
        .action-form { display: inline; margin: 0; }
        button { padding: 8px; }
    </style>
</head>
<body>
<?php include '../admin_navbar.php'; ?>
    <div class="container">
        <h1>Manage Customer Accounts</h1>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Library Card</th>
                    <th>PIN</th>
                    <th>Account Created</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($account = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $account['CustomerAccountID']; ?></td>
                            <td><?php echo htmlspecialchars($account['Username'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($account['FirstName'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($account['LastName'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($account['Email'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($account['LibraryCardNumber'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($account['PIN'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($account['AccountCreatedDate'] ?? ''); ?></td>

                            <td>
                                <form method="POST" action="" class="action-form">
                                    <input type="hidden" name="account_id" value="<?php echo $account['CustomerAccountID']; ?>">
                                    <select name="account_status">
                                        <option value="Activate" <?php echo $account['IsActive'] ? 'disabled' : ''; ?>>Activate</option>
                                        <option value="Deactivate" <?php echo !$account['IsActive'] ? 'disabled' : ''; ?>>Deactivate</option>
                                    </select>
                                    <button type="submit" name="update_status">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10">No customer accounts found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php
$conn->close();
?>
