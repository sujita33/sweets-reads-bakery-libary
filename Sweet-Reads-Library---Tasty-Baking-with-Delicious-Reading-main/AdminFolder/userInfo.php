<?php
session_start();

// Ensure the admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: websiteadminLogin.php'); // Redirect to login page if not logged in
    exit;
}

// Include the database connection
include('../db_connection.php');

// Initialize variables for search
$search_query = '';
$results = [];

// Handle search query
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['search'])) {
    $search_query = trim($_GET['search']);
    
    // SQL query to search users by library card number, name, or email
    $sql = "SELECT * FROM User_LibraryAccount 
            WHERE LibraryCardNumber LIKE ? OR 
                  FirstName LIKE ? OR 
                  LastName LIKE ? OR 
                  Email LIKE ?";
    
    $stmt = $conn->prepare($sql);
    $like_query = "%" . $search_query . "%";
    $stmt->bind_param("ssss", $like_query, $like_query, $like_query, $like_query);
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch results
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Users</title>
</head>
<body>

<?php include '../admin_navbar.php'; ?>

    <h1>User Information</h1>
    <p>Search for users by library card number, name, or email.</p>

    <!-- Search Form -->
    <form method="get" action="userInfo.php">
    <input type="text" name="search" value="<?php echo htmlspecialchars($search_query); ?>" required>
    <button type="submit">Search</button>
</form>


    <!-- Display Search Results -->
    <?php if (!empty($results)): ?>
        <table border="1" cellpadding="10" cellspacing="0" style="margin-top: 20px; width: 100%;">
            <thead>
                <tr>
                    <th>Library Card Number</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Total Fines</th>
                    <th>Paid Fines</th>
                    <th>Outstanding Fines</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['LibraryCardNumber']); ?></td>
                        <td><?php echo htmlspecialchars($user['FirstName']); ?></td>
                        <td><?php echo htmlspecialchars($user['LastName']); ?></td>
                        <td><?php echo htmlspecialchars($user['Email']); ?></td>
                        <td><?php echo htmlspecialchars($user['Phone']); ?></td>
                        <td><?php echo htmlspecialchars($user['TotalFines']); ?></td>
                        <td><?php echo htmlspecialchars($user['PaidFines']); ?></td>
                        <td><?php echo htmlspecialchars($user['OutstandingFines']); ?></td>
                        <td><?php echo htmlspecialchars($user['Notes'] ?? 'No notes'); ?></td>

                        <th>Checked-Out Books</th>
                        <td> <a href="user_books.php?user_id=<?php echo $user['UserID_Library']; ?>">View Books</a> </td>


                        
</td>


                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($search_query)): ?>
        <p style="color: red;">No users found for "<?php echo htmlspecialchars($search_query); ?>"</p>
    <?php endif; ?>

</body>
</html>
