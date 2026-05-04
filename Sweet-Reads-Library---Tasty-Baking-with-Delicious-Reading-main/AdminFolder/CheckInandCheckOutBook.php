<?php
session_start();
include('../admin_navbar.php');
include('../db_connection.php');

// Check if the admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: websiteadminLogin.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $library_card_number = trim($_POST['library_card_number']);
    $barcode_number = trim($_POST['barcode_number']);
    $action = $_POST['action'];

    // Validate input
    if (empty($library_card_number) || empty($barcode_number)) {
        echo "<script>alert('Library Card Number and Barcode Number are required.');</script>";
    } else {
        // Check if library card number exists
        $stmt = $conn->prepare("SELECT UserID_Library FROM User_LibraryAccount WHERE LibraryCardNumber = ?");
        $stmt->bind_param("s", $library_card_number);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            echo "<script>alert('Library Card Number does not exist.');</script>";
        } else {
            $user = $result->fetch_assoc();
            $user_id = $user['UserID_Library'];
        }
        $stmt->close();

        // Check if book barcode exists
        $stmt = $conn->prepare("SELECT BookID, AvailableCopies FROM Book WHERE BarcodeNumber = ?");
        $stmt->bind_param("s", $barcode_number);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            echo "<script>alert('Barcode Number does not exist.');</script>";
        } else {
            $book = $result->fetch_assoc();
            $book_id = $book['BookID'];
            $available_copies = $book['AvailableCopies'];
        }
        $stmt->close();

        if (!empty($user_id) && !empty($book_id)) {
            if ($action == "checkout") {
                if ($available_copies > 0) {
                    // Checkout book
                    $checkout_date = date('Y-m-d');
                    $due_date = date('Y-m-d', strtotime('+14 days'));
                    $stmt = $conn->prepare("INSERT INTO Checkout (BookID, AdminID, UserID, CheckoutDate, DueDate, Returned) VALUES (?, ?, ?, ?, ?, 0)");
                    $stmt->bind_param("iiiss", $book_id, $_SESSION['admin_id'], $user_id, $checkout_date, $due_date);
                    $stmt->execute();
                    $stmt->close();

                    // Update book availability
                    $stmt = $conn->prepare("UPDATE Book SET AvailableCopies = AvailableCopies - 1, Availability = IF(AvailableCopies - 1 > 0, 1, 0) WHERE BookID = ?");
                    $stmt->bind_param("i", $book_id);
                    $stmt->execute();
                    $stmt->close();

                    echo "<script>alert('Book checked out successfully!');</script>";
                } else {
                    echo "<script>alert('No copies available for checkout.');</script>";
                }
            } elseif ($action == "checkin") {
                // Check if book is checked out by user
                $stmt = $conn->prepare("SELECT CheckoutID FROM Checkout WHERE BookID = ? AND UserID = ? AND Returned = 0");
                $stmt->bind_param("ii", $book_id, $user_id);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows === 0) {
                    echo "<script>alert('This book was not checked out by this user.');</script>";
                } else {
                    $checkout = $result->fetch_assoc();
                    $checkout_id = $checkout['CheckoutID'];
                }
                $stmt->close();

                if (!empty($checkout_id)) {
                    // Mark as returned
                    $return_date = date('Y-m-d');
                    $stmt = $conn->prepare("UPDATE Checkout SET Returned = 1, ReturnedDate = ? WHERE CheckoutID = ?");
                    $stmt->bind_param("si", $return_date, $checkout_id);
                    $stmt->execute();
                    $stmt->close();

                    // Update book availability
                    $stmt = $conn->prepare("UPDATE Book SET AvailableCopies = AvailableCopies + 1, Availability = 1 WHERE BookID = ?");
                    $stmt->bind_param("i", $book_id);
                    $stmt->execute();
                    $stmt->close();

                    echo "<script>alert('Book checked in successfully!');</script>";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Check In / Check Out Book</title>
    <style>
        body {
            background: url('../newHellomynameisAdmin.png') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            text-align: center;
        }
        .container {
            margin-top: 100px;
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
        }
        input, button {
            padding: 10px;
            margin: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Check In / Check Out Book</h2>
        <form method="post">
            <label>Library Card Number:</label>
            <input type="text" name="library_card_number" required><br>
            <label>Barcode Number:</label>
            <input type="text" name="barcode_number" required><br>
            <button type="submit" name="action" value="checkout">Check Out</button>
            <button type="submit" name="action" value="checkin">Check In</button>
        </form>
    </div>
</body>
</html>
