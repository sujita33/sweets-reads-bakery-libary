<?php
// Start the session
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - B&B Bakery</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('../controllerimage.jpg') no-repeat center center fixed;
            background-size: cover;
            position: relative;
        }
        
        /* body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.5);
            z-index: -1;
        } */
        
        .container {
            width: 90%;
            max-width: 400px;
            margin: 50px auto;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 1;
        }
        h1 {
            text-align: center;
        }
    </style>
</head>
<body>
<?php include '../bakerynavbar.php'; ?>
<div class="container">
    <h1>Admin Login</h1>
    <?php
    include('../db_connection.php');
    $error_message = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $admin_username = $_POST['username'];
        $admin_password = $_POST['password'];
        $sql = "SELECT * FROM AdminAccount WHERE Username=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $admin_username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            if ($admin_password === $admin['Password']) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['AdminAccountID'];
                header("Location: bakeryadmindashboard.php");
                exit();
            } else {
                $error_message = "Incorrect username or password.";
            }
        } else {
            $error_message = "Incorrect username or password.";
        }
        $stmt->close();
        $conn->close();
    }
    ?>
    <?php if (!empty($error_message)): ?>
        <p class="error"><?php echo $error_message; ?></p>
    <?php endif; ?>
    <form method="post" action="websiteadminLogin.php">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
        <br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <br><br>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
