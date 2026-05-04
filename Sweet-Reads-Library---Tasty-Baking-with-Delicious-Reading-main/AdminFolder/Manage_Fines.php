<?php
// Start session
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: websiteadminLogin.php");
    exit();
}

// Include admin navigation bar
include '../admin_navbar.php';

// Include database connection
include('../db_connection.php');

// Function to update fines
function updateFines($conn, $userId, $totalFines, $paidFines) {
    $outstandingFines = $totalFines - $paidFines;
    $updateQuery = "UPDATE User_LibraryAccount SET TotalFines = ?, PaidFines = ?, OutstandingFines = ? WHERE UserID_Library = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("dddi", $totalFines, $paidFines, $outstandingFines, $userId);
    return $stmt->execute();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $identifier = $_POST['identifier'];
    $identifierValue = $_POST['identifierValue'];
    $action = $_POST['action'];
    $amount = abs($_POST['amount']); // Ensure the amount is positive

    // Determine query based on identifier
    if ($identifier == 'UserID_Library') {
        $fetchQuery = "SELECT UserID_Library, TotalFines, PaidFines FROM User_LibraryAccount WHERE UserID_Library = ?";
    } elseif ($identifier == 'LibraryCardNumber') {
        $fetchQuery = "SELECT UserID_Library, TotalFines, PaidFines FROM User_LibraryAccount WHERE LibraryCardNumber = ?";
    }

    // Fetch current fine amounts
    $stmt = $conn->prepare($fetchQuery);
    $stmt->bind_param("s", $identifierValue);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $userId = $row['UserID_Library'];
        $totalFines = $row['TotalFines'];
        $paidFines = $row['PaidFines'];

        if ($action == "add") {
            $totalFines += $amount;
        } elseif ($action == "remove") {
            $totalFines = max(0, $totalFines - $amount);
        } elseif ($action == "pay") {
            $paidFines += $amount;
        }

        if (updateFines($conn, $userId, $totalFines, $paidFines)) {
            $success = "Fines updated successfully.";
        } else {
            $error = "Error updating fines: " . $conn->error;
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Fines</title>
</head>
<body>
    <h1>Manage Fines</h1>
    
    <?php if (isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="post">
        <label for="identifier">Select Identifier:</label>
        <select name="identifier" id="identifier" required>
            <option value="UserID_Library">User ID</option>
            <option value="LibraryCardNumber">Library Card Number</option>
        </select><br><br>

        <label for="identifierValue">Identifier Value:</label>
        <input type="text" name="identifierValue" id="identifierValue" required><br><br>


        <label for="action">Action:</label>
        <select name="action" id="action" required>
            <option value="add">Add Fine</option>
            <option value="remove">Remove Fine</option>
            <option value="pay">Add Payment</option>
        </select><br><br>

        <label for="amount">Amount:</label>
        <input type="number" step="0.01" name="amount" id="amount" required><br>

        <br><br><button type="submit">Submit</button>
    </form>
</body>
</html>
