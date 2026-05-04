<?php
session_start();

// Ensure the admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: websiteadminLogin.php'); // Redirect to login page
    exit;
}

// Include database connection
include('../db_connection.php');

// Initialize search query
$search_query = '';
$results = [];

// Handle search query
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) {
    $search_query = trim($_GET['search']);
    
    // Prepare SQL query to search by title or author
    $sql = "SELECT Title, Author, TotalCopies, AvailableCopies FROM Book 
            WHERE Title LIKE ? OR Author LIKE ?";
    $stmt = $conn->prepare($sql);
    $like_query = "%" . $search_query . "%";
    $stmt->bind_param('ss', $like_query, $like_query);
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch results
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }

    $stmt->close();
} else {
    // Default query to fetch all books if no search query
    $sql = "SELECT Title, Author, TotalCopies, AvailableCopies FROM Book";
    $result = $conn->query($sql);

    // Fetch results
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Catalog</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        .search-bar {
            margin: 20px 0;
            text-align: center;
        }
        .search-bar input[type="text"] {
            padding: 10px;
            width: 300px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .search-bar input[type="submit"] {
            padding: 10px 20px;
            background-color: #5cb85c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .search-bar input[type="submit"]:hover {
            background-color: #4cae4c;
        }
    </style>
</head>
<body>

    <!-- Include the admin navbar -->
    <?php include('../admin_navbar.php'); ?>

    <h1>Library Admin Catalog</h1>
    <p>Welcome, Admin! Below is the list of books in the library.</p>
    
    <!-- Search Bar -->
    <div class="search-bar">
        <form method="get" action="admincatalog.php">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Search by Title or Author" required>
            <input type="submit" value="Search">
        </form>
    </div>

    <!-- Display Results in Table -->
    <?php if (!empty($results)): ?>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Total Copies</th>
                    <th>Available Copies</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $book): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($book['Title']); ?></td>
                        <td><?php echo htmlspecialchars($book['Author']); ?></td>
                        <td><?php echo htmlspecialchars($book['TotalCopies']); ?></td>
                        <td><?php echo htmlspecialchars($book['AvailableCopies']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($search_query)): ?>
        <p style="text-align: center; color: red;">No results found for "<?php echo htmlspecialchars($search_query); ?>"</p>
    <?php endif; ?>

</body>
</html>
