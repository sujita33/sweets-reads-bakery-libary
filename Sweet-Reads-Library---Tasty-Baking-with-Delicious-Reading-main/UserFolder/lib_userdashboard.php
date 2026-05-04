<?php
// Start the session
session_start();

// Check if the user is logged into the website account
if (!isset($_SESSION['customer_logged_in']) || $_SESSION['customer_logged_in'] !== true) {
    header("location: order.php");
    exit;
}

// Check if the user is logged into the library system
if (!isset($_SESSION['library_logged_in']) || $_SESSION['library_logged_in'] !== true) {
    header("location: LibraryLogin.php?message=login_required");
    exit;
}

// Include the database connection
include('../db_connection.php');

// Fetch the customer account details
$customerID = $_SESSION['customer_id'];
$queryUser = "
    SELECT 
        u.UserID_Library, u.FirstName, u.LastName, u.Email, u.OutstandingFines 
    FROM 
        User_LibraryAccount u
    JOIN 
        CustomerAccount c ON u.Email = c.Email 
    WHERE 
        c.CustomerAccountID = ?
";
$stmtUser = $conn->prepare($queryUser);
$stmtUser->bind_param("i", $customerID);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();

if ($resultUser->num_rows === 0) {
    echo "<p style='color: red; text-align: center;'>No library account linked to your account. Please create a library account.</p>";
    echo "<p style='text-align: center;'><a href='../Order_and_Account_Folder/order.php'>Go back to the login page</a></p>";
    exit;
}

$userData = $resultUser->fetch_assoc();
$userID_Library = $userData['UserID_Library'];

// Fetch checked-out books
$queryBooks = "
    SELECT 
        b.Title, b.Author, c.CheckoutDate, c.DueDate 
    FROM 
        Checkout c
    JOIN 
        Book b ON c.BookID = b.BookID
    WHERE 
        c.UserID = ? AND c.Returned = FALSE
";
$stmtBooks = $conn->prepare($queryBooks);
$stmtBooks->bind_param("i", $userID_Library);
$stmtBooks->execute();
$resultBooks = $stmtBooks->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('../library_intro_background.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        h1, h2 {
            color: #444;
            text-align: center;
        }

        p {
            font-size: 1rem;
            margin: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            text-align: left;
            padding: 10px;
            border: 1px solid #ddd;
        }

        table th {
            background: #007bff;
            color: #fff;
        }

        table tr:nth-child(even) {
            background: #f9f9f9;
        }

        table tr:hover {
            background: #f1f1f1;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                width: 90%;
            }
            table th, table td {
                font-size: 0.9rem;
                padding: 8px;
            }
        }
        @media (max-width: 480px) {
            h1, h2 {
                font-size: 1.2rem;
            }
            table th, table td {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <?php include '../useraccount_librarynavbar.php'; ?>

    <div class="container">
        <h1>Welcome, <?php echo htmlspecialchars($userData['FirstName'] . " " . $userData['LastName']); ?>!</h1>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($userData['Email']); ?></p>
        <p><strong>Outstanding Fines:</strong> NPR <?php echo number_format($userData['OutstandingFines'], 2); ?></p>

        <h2>Books You Have Checked Out</h2>
        <?php if ($resultBooks->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Checkout Date</th>
                        <th>Due Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($book = $resultBooks->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($book['Title']); ?></td>
                            <td><?php echo htmlspecialchars($book['Author']); ?></td>
                            <td><?php echo htmlspecialchars($book['CheckoutDate']); ?></td>
                            <td><?php echo htmlspecialchars($book['DueDate']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No books currently checked out.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php
$conn->close();
?>
