<?php
session_start();

// Include the database connection file
include('../db_connection.php');

// If the user is already logged into both accounts, redirect to the dashboard
if (isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true && 
    isset($_SESSION['library_logged_in']) && $_SESSION['library_logged_in'] === true) {
    header("Location: lib_userdashboard.php");
    exit;
}

// Define variables and initialize with empty values
$cardNumber = $pin = "";
$cardNumber_err = $pin_err = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate card number
    if (empty(trim($_POST["cardNumber"]))) {
        $cardNumber_err = "Please enter your library card number.";
    } else {
        $cardNumber = trim($_POST["cardNumber"]);
    }

    // Validate PIN
    if (empty(trim($_POST["pin"]))) {
        $pin_err = "Please enter your PIN.";
    } else {
        $pin = trim($_POST["pin"]);
    }

    // Validate credentials
    if (empty($cardNumber_err) && empty($pin_err)) {
        // Prepare a select statement
        $sql = "SELECT UserID_Library, PIN FROM User_LibraryAccount WHERE LibraryCardNumber = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $cardNumber);

            // Execute the statement
            if ($stmt->execute()) {
                $stmt->store_result();

                // Check if library card number exists
                if ($stmt->num_rows == 1) {
                    // Bind the result variables
                    $stmt->bind_result($UserID_Library, $hashed_pin);
                    if ($stmt->fetch()) {
                        // Verify the PIN
                        if ($pin === $hashed_pin) { // Match plaintext PIN (consider hashing later)
                            // Store data in session variables
                            $_SESSION["library_logged_in"] = true;
                            $_SESSION["library_user_id"] = $UserID_Library;
                            $_SESSION["library_card_number"] = $cardNumber;

                            // Redirect to the library user dashboard
                            header("Location: lib_userdashboard.php");
                            exit;
                        } else {
                            $pin_err = "The PIN you entered is not valid.";
                        }
                    }
                } else {
                    $cardNumber_err = "No account found with that library card number.";
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            // Close the statement
            $stmt->close();
        }
    }
    // Close the database connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Login</title>
    <style>
        /* Include the same styling as your original script */
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            background-color: #f8f9fa;
            overflow: hidden;
        }

        .navbar {
            background-color: #333;
            padding: 15px 0;
            text-align: center;
            position: sticky;
            top: 0;
            width: 100%;
        }

        .navbar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
        }

        .navbar a:hover {
            background-color: #e6f4b3e3;
            color: #f06262;
        }

        .content-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-image: url('../Round_window_library.jpg');
            background-size: cover;
            background-position: center;
        }

        .login-container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 350px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .notice-box {
            background-color: #ffcccc;
            color: #990000;
            padding: 15px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #cc0000;
            border-radius: 5px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .form-group .error {
            color: red;
            font-size: 12px;
        }

        .form-group button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .form-group button:hover {
            background-color: #0056b3;
        }

        .admin-link {
            text-align: center;
            margin-top: 20px;
        }

        .admin-link a {
            color: #007bff;
            text-decoration: none;
        }

        .admin-link a:hover {
            color: #0056b3;
        }
    </style>
</head>
<body>
<?php include '../bakerynavbar.php'; ?>

    <!-- Login Form -->
    <div class="content-wrapper">
        <div class="login-container">
            <div class="notice-box">
                NOTICE: You must be logged in to the website to use the library system. Please log in on the 
                <a href="../Order_and_Account_Folder/order.php">website login</a> or create an account if you haven't already.
                <br><br>If you already are logged into your website account, please enter your library card number and PIN to see your library profile.
            </div>
            <h2>Library Login</h2>
            <form action="LibraryLogin.php" method="post">
                <div class="form-group <?php echo (!empty($cardNumber_err)) ? 'has-error' : ''; ?>">
                    <label>Library Card Number</label>
                    <input type="text" name="cardNumber" value="<?php echo htmlspecialchars($cardNumber); ?>">
                    <span class="error"><?php echo $cardNumber_err; ?></span>
                </div>
                <div class="form-group <?php echo (!empty($pin_err)) ? 'has-error' : ''; ?>">
                    <label>PIN</label>
                    <input type="password" name="pin">
                    <span class="error"><?php echo $pin_err; ?></span>
                </div>
                <div class="form-group">
                    <button type="submit">Login</button>
                </div>
            </form>
            <!-- <div class="admin-link">
                <p>Are you an admin? <a href="adminLogin.php">Log in here</a></p>
            </div> -->
        </div>
    </div>
</body>
</html>
