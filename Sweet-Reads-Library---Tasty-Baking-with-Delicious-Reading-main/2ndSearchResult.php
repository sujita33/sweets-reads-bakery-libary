<?php
// Database configuration

// Include database connection
include('db_connection.php');

// Initialize variables
$search_query = "";
$results = [];

// Handle the form submission
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) {
    $search_query = trim($_GET['search']);
    
    // Prepare SQL query to search by title or author
    $sql = "SELECT Title, Author, Availability, TotalCopies, AvailableCopies 
            FROM Book 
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
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Catalog</title>
    <style>
        html, body {
            margin: 0;
            padding: 0;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }
        h1 {
            text-align: center;
            margin-top: 20px;
            color: #333;
        }
        form {
            text-align: center;
            margin-bottom: 20px;
        }
        input[type="text"] {
            padding: 10px;
            width: 300px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        /* Styling for the navigation bar */
    .navbar {
        background-color: #333;
        padding: 15px 0; /* Top and bottom padding */
        text-align: center;
        position: sticky;
        top: 0;
    }

    /* Styling for navigation links */
    .navbar a {
        color: #fff;
        text-decoration: none;
        padding: 10px 20px; /* Padding around the links */
        margin: 0 10px; /* Margin between links */
    }

    /* Styling for navigation links on hover */
    .navbar a:hover {
        background-color: #e6f4b3e3; /* the background color on hover */
        color: #f06262;
    }

        input[type="submit"] {
            padding: 10px 20px;
            background-color: #5cb85c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #4cae4c;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ccc;
        }
        th {
            background-color: #333;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    
<?php
// Include the bakery navbar
include('bakerynavbar.php');
?>



    <h1>Library Catalog Search</h1>

    <!-- Search Bar -->
    <form method="get" action="2ndSearchResult.php">
        <input type="text" name="search" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Search by Title or Author" required>
        <input type="submit" value="Search">
    </form>

    <?php if (!empty($results)): ?>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Availability</th>
                    <th>Total Copies</th>
                    <th>Available Copies</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $book): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($book['Title']); ?></td>
                        <td><?php echo htmlspecialchars($book['Author']); ?></td>
                        <td><?php echo $book['Availability'] == 1 ? 'Available' : 'Not Available'; ?></td>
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
