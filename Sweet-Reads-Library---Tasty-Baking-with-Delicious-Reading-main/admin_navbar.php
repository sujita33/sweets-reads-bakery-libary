<!-- adminnavbar.php -->
<nav class="navbar">
    <a href="/AdminFolder/bakeryadmindashboard.php">Admin Dashboard</a>
    <a href="/AdminFolder/manage_orders.php">Manage Orders</a>
    <a href="/AdminFolder/manage_products.php">Manage Bakery Products</a>
    <a href="/AdminFolder/admin_logout.php">Logout</a>
    <!-- <a href="/AdminFolder/manage_accounts.php">Manage website Accounts</a>
    <a href="/AdminFolder/registerUser.php">Register Library Users</a>
    <a href="/AdminFolder/CheckInandCheckOutBook.php">Check In/Out Books</a>
    <a href="/AdminFolder/admincatalog.php">Catalog For Admin</a>
    <a href="/AdminFolder/UserInfo.php">Library User Information</a>
    <a href="/AdminFolder/Manage_Fines.php">Manage Fines</a> -->
</nav>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f2f2f2;
    }

    /* Navbar styling */
    .navbar {
        background-color: #333;
        padding: 15px 0;
        text-align: center;
        position: sticky;
        top: 0;
        width: 100%;
        z-index: 10;
    }

    .navbar a {
        color: #fff;
        text-decoration: none;
        padding: 10px 20px;
        margin: 0 10px;
        display: inline-block;
    }

    .navbar a:hover {
        background-color: #e6f4b3e3;
        color: #f06262;
    }

    /* Dashboard Container Styling */
    .dashboard-container {
        background-color: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin: 50px auto;
        width: 80%;
        max-width: 600px;
        text-align: center;
    }

    h1 {
        margin-bottom: 30px;
    }

    .button {
        display: block;
        width: 100%;
        padding: 15px;
        margin: 10px 0;
        background-color: #007BFF;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        text-decoration: none;
        text-align: center;
    }

    .button:hover {
        background-color: #0056b3;
    }
</style>
