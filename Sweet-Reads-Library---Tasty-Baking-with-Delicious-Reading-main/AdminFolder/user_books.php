<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: websiteadminLogin.php');
    exit;
}

include('../db_connection.php');

if (!isset($_GET['user_id'])) {
    echo "Invalid user.";
    exit;
}

$user_id = $_GET['user_id'];

// Get user details
$user_sql = "SELECT * FROM User_LibraryAccount WHERE UserID_Library = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();

if (!$user) {
    echo "User not found.";
    exit;
}

// Get books checked out by the user
$checkout_sql = "SELECT Book.Title, Checkout.CheckoutDate, Checkout.DueDate, Checkout.Returned 
                 FROM Checkout 
                 JOIN Book ON Checkout.BookID = Book.BookID 
                 WHERE Checkout.UserID = ?";
$checkout_stmt = $conn->prepare($checkout_sql);
$checkout_stmt->bind_param("i", $user_id);
$checkout_stmt->execute();
$checkout_result = $checkout_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Checked-Out Books</title>
</head>
<body>

<?php include '../admin_navbar.php'; ?>

<h1>Checked-Out Books for <?php echo htmlspecialchars($user['FirstName'] . " " . $user['LastName']); ?></h1>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Book Title</th>
            <th>Checkout Date</th>
            <th>Due Date</th>
            <th>Returned</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($book = $checkout_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($book['Title']); ?></td>
                <td><?php echo htmlspecialchars($book['CheckoutDate']); ?></td>
                <td><?php echo htmlspecialchars($book['DueDate']); ?></td>
                <td><?php echo $book['Returned'] ? 'Yes' : 'No'; ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<a href="userInfo.php">Back to User Info</a>

</body>
</html>
