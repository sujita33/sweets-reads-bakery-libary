<?php
session_start();

// Ensure the admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: websiteadminLogin.php'); // Redirect to login page if not logged in
    exit;
}

// Include database connection
include('../db_connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $libraryCard = $_POST['libraryCard'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $pin = $_POST['pin'];
    $phone = !empty($_POST['phone']) ? $_POST['phone'] : null; // Set to NULL if not provided
    $notes = !empty($_POST['notes']) ? $_POST['notes'] : null; // Get notes if provided

    // Check if the email exists in the CustomerAccount table
    $emailCheckQuery = "SELECT CustomerAccountID FROM CustomerAccount WHERE Email = ?";
    $emailStmt = $conn->prepare($emailCheckQuery);
    $emailStmt->bind_param("s", $email);
    $emailStmt->execute();
    $emailStmt->store_result();

    if ($emailStmt->num_rows > 0) {
        // Email exists, proceed to register the library account
        $query = "INSERT INTO User_LibraryAccount (LibraryCardNumber, FirstName, LastName, Email, Phone, PIN, TotalFines, PaidFines, OutstandingFines, Notes) 
                  VALUES (?, ?, ?, ?, ?, ?, 0, 0, 0, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssssss", $libraryCard, $firstName, $lastName, $email, $phone, $pin, $notes);

        if ($stmt->execute()) {
            $success = "User registered successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }

        $stmt->close();
    } else {
        // Email does not exist in CustomerAccount
        $error = "The email entered does not correspond to an existing website account. Please ensure the user registers on the website before adding a library account.";
    }

    $emailStmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register New User</title>
</head>
<body>

    <!-- Include Navbar -->
    <?php include('../admin_navbar.php'); ?>

    <h1>Register New Library User</h1>
    <?php if (isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    
    <form method="post">
        <label>Library Card Number:</label><br>
        <input type="text" name="libraryCard" required><br>
        <label>First Name:</label><br>
        <input type="text" name="firstName" required><br>
        <label>Last Name:</label><br>
        <input type="text" name="lastName" required><br>
        <label>Email:</label><br>
        <input type="email" name="email" required><br>
        <label>Phone Number (optional):</label><br>
        <input type="text" name="phone"><br>
        <label>PIN:</label><br>
        <input type="text" name="pin" required><br><br>
        
        <!-- New Notes section -->
        <label>Notes:</label><br>
        <textarea name="notes" rows="4" cols="50"></textarea><br><br>
        
        <button type="submit">Register</button>
    </form>

</body>
</html>

