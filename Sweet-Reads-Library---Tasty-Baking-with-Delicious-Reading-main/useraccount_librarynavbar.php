

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Navbar</title>
    <style>
        .user-navbar {
            background-color:rgb(214, 150, 23);
            padding: 10px 0;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .user-navbar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            margin: 0 10px;
            font-size: 16px;
        }

        .user-navbar a:hover {
            background-color: #0056b3;
            color: #fff;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="user-navbar">
        <a href="lib_userdashboard.php">Dashboard</a>
        <!-- <a href="view_checked_out_books.php">Checked Out Books</a> -->
        <!-- <a href="view_fines.php">Fines</a> -->
        <!-- <a href="user_edit_profile.php">Edit Profile</a> -->
        <!-- <a href="library_user_logout.php">Logout</a> -->
        <a href="../UserFolder/order.php">Website account</a>
        <a href="../Library.php">Library</a>
        <a href="../2ndSearchResult.php">Catalog Search</a>

        <a href="library_user_logout.php">Logout of library account</a>
        <!-- <a href="library_and_order_linkoption.php">Link library account to order account</a> -->
    </div>
</body>
</html>
