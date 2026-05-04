<?php
session_start();

// Check if the customer is already logged in
if (isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true) {
    header("Location: bakery_customeraccount_dashboard.php");
    exit();
}

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "localhost";
    $db_username = "root";
    $db_password = "Bhargav";
    $dbname = "real4thsemproject";

    $conn = new mysqli($servername, $db_username, $db_password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $user_username = $_POST['username'];
    $user_password = $_POST['password'];

    $sql = "SELECT * FROM CustomerAccount WHERE Username=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($user_password, $user['Password']) || $user_password === $user['Password']) {
            $_SESSION['customer_logged_in'] = true;
            $_SESSION['customer_id'] = $user['CustomerAccountID'];
            $_SESSION['customer_first_name'] = $user['FirstName'];
            $_SESSION['customer_last_name'] = $user['LastName'];
            header("Location: bakery_customeraccount_dashboard.php");
            exit();
        } else {
            $error_message = "Incorrect username or password. Please try again.";
        }
    } else {
        $error_message = "Incorrect username or password. Please try again.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweet Reads Library - Login</title>
    <style>
        body::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(255, 255, 255, 0.5);
    z-index: -1;
}

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('../blue donuts background.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .navbar {
            background-color: rgba(52, 58, 64, 0.9);
            padding: 15px;
            color: white;
            text-align: center;
            position: sticky;
            top: 0;
        }
        .navbar a {
            color: #fff;
            margin: 0 15px;
            text-decoration: none;
        }
        .navbar a:hover {
            color: #ffc107;
        }
        .container {
            width: 90%;
            max-width: 400px;
            margin: 50px auto;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            font-size: 24px;
            color: #343a40;
            text-align: center;
        }
        p {
            color: #6c757d;
            text-align: center;
        }
        .error {
            color: red;
            font-size: 14px;
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
            color: #343a40;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            margin-top: 20px;
            background-color: #343a40;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #495057;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .admin-link {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<?php include('../bakerynavbar.php'); ?>
<div class="container">
    <h1>Login</h1>
    <p>Log in to the website platform first in order to be able to log in to library login and to make orders.</p>

    <?php if (!empty($error_message)) : ?>
        <p class="error"><?= htmlspecialchars($error_message); ?></p>
    <?php endif; ?>

    <form action="order.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="createaccount.php">Sign up</a></p>
    <!-- <p><a href="forgotPassword.php">Forgot your password?</a></p> -->
    
</div>
<?php include '../footer.php'; ?>
</body>
</html>
