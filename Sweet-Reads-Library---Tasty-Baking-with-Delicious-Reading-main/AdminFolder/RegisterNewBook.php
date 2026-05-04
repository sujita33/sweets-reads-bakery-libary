<?php
session_start();

// Ensure the admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: websiteadminLogin.php'); // Redirect to login page if not logged in
    exit;
}

// Include database connection
include('../db_connection.php');

// Handle Book Operations
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $barcode = $_POST['barcode'] ?? null;
    $title = $_POST['title'] ?? null;
    $author = $_POST['author'] ?? null;
    $totalCopies = isset($_POST['totalCopies']) ? intval($_POST['totalCopies']) : null;
    $availableCopies = isset($_POST['availableCopies']) ? intval($_POST['availableCopies']) : null;
    $notes = !empty($_POST['notes']) ? $_POST['notes'] : null;

    if ($_POST['action'] == 'register') {
        if ($barcode && $title && $author && $totalCopies !== null && $availableCopies !== null) {
            // Check if the book already exists using the barcode or title
            $checkBookQuery = "SELECT BookID, AvailableCopies FROM Book WHERE BarcodeNumber = ? OR Title = ?";
            $checkBookStmt = $conn->prepare($checkBookQuery);
            $checkBookStmt->bind_param("ss", $barcode, $title);
            $checkBookStmt->execute();
            $bookResult = $checkBookStmt->get_result();

            if ($bookResult->num_rows > 0) {
                // Book already exists, update available copies
                $bookRow = $bookResult->fetch_assoc();
                $bookID = $bookRow['BookID'];
                $newAvailableCopies = $bookRow['AvailableCopies'] + $availableCopies;

                $updateBookQuery = "UPDATE Book SET AvailableCopies = ?, Notes = ? WHERE BookID = ?";
                $updateBookStmt = $conn->prepare($updateBookQuery);
                $updateBookStmt->bind_param("isi", $newAvailableCopies, $notes, $bookID);

                if ($updateBookStmt->execute()) {
                    $success = "Book updated successfully! Available copies increased.";
                } else {
                    $error = "Error: " . $conn->error;
                }
                $updateBookStmt->close();
            } else {
                // Insert a new book into the Book table
                $insertBookQuery = "INSERT INTO Book (BarcodeNumber, Title, Author, TotalCopies, AvailableCopies, Notes) 
                                    VALUES (?, ?, ?, ?, ?, ?)";
                $insertBookStmt = $conn->prepare($insertBookQuery);
                $insertBookStmt->bind_param("sssiii", $barcode, $title, $author, $totalCopies, $availableCopies, $notes);

                if ($insertBookStmt->execute()) {
                    $success = "Book registered successfully!";
                } else {
                    $error = "Error: " . $conn->error;
                }
                $insertBookStmt->close();
            }
            $checkBookStmt->close();
        } else {
            $error = "All fields are required for registering a book.";
        }
    } elseif ($_POST['action'] == 'manage') {
        $changeAvailableCopies = isset($_POST['changeAvailableCopies']) ? intval($_POST['changeAvailableCopies']) : null;

        if ($barcode && $changeAvailableCopies !== null) {
            // Check if the book exists
            $checkBookQuery = "SELECT BookID, AvailableCopies FROM Book WHERE BarcodeNumber = ?";
            $checkBookStmt = $conn->prepare($checkBookQuery);
            $checkBookStmt->bind_param("s", $barcode);
            $checkBookStmt->execute();
            $bookResult = $checkBookStmt->get_result();

            if ($bookResult->num_rows > 0) {
                $bookRow = $bookResult->fetch_assoc();
                $newAvailableCopies = $bookRow['AvailableCopies'] + $changeAvailableCopies;

                // Update the available copies of the book
                $updateBookQuery = "UPDATE Book SET AvailableCopies = ? WHERE BookID = ?";
                $updateBookStmt = $conn->prepare($updateBookQuery);
                $updateBookStmt->bind_param("ii", $newAvailableCopies, $bookRow['BookID']);

                if ($updateBookStmt->execute()) {
                    $success = "Available copies updated successfully!";
                } else {
                    $error = "Error: " . $conn->error;
                }
                $updateBookStmt->close();
            } else {
                $error = "Book not found!";
            }
            $checkBookStmt->close();
        } else {
            $error = "Barcode and change in available copies are required for managing books.";
        }
    } elseif ($_POST['action'] == 'updateTotalCopies') {
        $newTotalCopies = isset($_POST['newTotalCopies']) ? intval($_POST['newTotalCopies']) : null;

        if ($barcode && $newTotalCopies !== null) {
            // Update the total copies of the book
            $updateTotalCopiesQuery = "UPDATE Book SET TotalCopies = ? WHERE BarcodeNumber = ?";
            $updateTotalCopiesStmt = $conn->prepare($updateTotalCopiesQuery);
            $updateTotalCopiesStmt->bind_param("is", $newTotalCopies, $barcode);

            if ($updateTotalCopiesStmt->execute()) {
                $success = "Total copies updated successfully!";
            } else {
                $error = "Error: " . $conn->error;
            }
            $updateTotalCopiesStmt->close();
        } else {
            $error = "Barcode and new total copies value are required.";
        }
    }
}

// View Book Information
$bookInfo = null;
if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'view') {
    $barcode = $_POST['barcode'] ?? null;

    if ($barcode) {
        $viewBookQuery = "SELECT * FROM Book WHERE BarcodeNumber = ?";
        $viewBookStmt = $conn->prepare($viewBookQuery);
        $viewBookStmt->bind_param("s", $barcode);
        $viewBookStmt->execute();
        $bookInfo = $viewBookStmt->get_result()->fetch_assoc();
        $viewBookStmt->close();
    } else {
        $error = "Barcode is required to view book information.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register or Manage Book</title>
</head>
<body>

    <!-- Include Navbar -->
    <?php include '../admin_navbar.php'; ?>

    <h1>Register or Manage Book</h1>

    <!-- Register New Book Form -->
    <h2>Register New Book</h2>
    <form method="post">
        <label>Barcode Number:</label><br>
        <input type="text" name="barcode" required><br>
        <label>Title:</label><br>
        <input type="text" name="title" required><br>
        <label>Author:</label><br>
        <input type="text" name="author" required><br>
        <label>Total Copies:</label><br>
        <input type="number" name="totalCopies" required><br>
        <label>Available Copies:</label><br>
        <input type="number" name="availableCopies" required><br>
        <label>Notes:</label><br>
        <textarea name="notes" rows="4" cols="50"></textarea><br>
        <input type="hidden" name="action" value="register">
        <button type="submit">Register or Update Book</button>
    </form>

    <hr>

    <!-- Manage Book Available Copies Form -->
    <h2>Manage Available Copies</h2>
    <form method="post">
        <label>Book Barcode:</label><br>
        <input type="text" name="barcode" required><br>
        <label>Change Available Copies (increase or decrease):</label><br>
        <input type="number" name="changeAvailableCopies" required><br>
        <input type="hidden" name="action" value="manage">
        <button type="submit">Update Available Copies</button>
    </form>

    <hr>

    <!-- Update Total Copies Form -->
    <h2>Update Total Copies</h2>
    <form method="post">
        <label>Book Barcode:</label><br>
        <input type="text" name="barcode" required><br>
        <label>New Total Copies:</label><br>
        <input type="number" name="newTotalCopies" required><br>
        <input type="hidden" name="action" value="updateTotalCopies">
        <button type="submit">Update Total Copies</button>
    </form>

    <hr>

    <!-- View Book Information Form -->
    <h2>View Book Information</h2>
    <form method="post">
        <label>Book Barcode:</label><br>
        <input type="text" name="barcode" required><br>
        <input type="hidden" name="action" value="view">
        <button type="submit">View Book Info</button>
    </form>

    <?php if ($bookInfo): ?>
        <h3>Book Information:</h3>
        <p>Title: <?php echo htmlspecialchars($bookInfo['Title']); ?></p>
        <p>Author: <?php echo htmlspecialchars($bookInfo['Author']); ?></p>
        <p>Total Copies: <?php echo htmlspecialchars($bookInfo['TotalCopies']); ?></p>
        <p>Available Copies: <?php echo htmlspecialchars($bookInfo['AvailableCopies']); ?></p>
        <p>Notes: <?php echo htmlspecialchars($bookInfo['Notes']); ?></p>
    <?php endif; ?>

</body>
</html>
