<?php
include 'session.php';
include 'header.php';
require 'database.php';
doDB();

$error_message = ""; // Initialize error message variable

// Handle form submission
if ($_POST) {
    $safe_input = mysqli_real_escape_string($mysqli, $_POST['usernameOrEmailAddress']);
    //$hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $add_login_query = "SELECT `Username`, `Email Address`, `Home Address`, `Password` FROM users
                        WHERE `Username` = '$safe_input' OR `Email Address` = '$safe_input'";
    $add_login_res = mysqli_query($mysqli, $add_login_query);

    if ($add_login_res && mysqli_num_rows($add_login_res) > 0) {
        $user = mysqli_fetch_assoc($add_login_res);

        if (password_verify($_POST['password'], $user['Password'])) {
            $_SESSION['Username'] = $user['Username'];
            $_SESSION['EmailAddress'] = $user['Email Address'];
            $_SESSION['HomeAddress'] = $user['Home Address'];

            // Determine user role
            if ($user['Username'] === 'admin') {
                $_SESSION['UserRole'] = 'admin'; // Set role as admin
                echo "<script>
                alert('Login Successful!');
                window.location.href = 'adminDashboard.php';
                </script>";
                // header("Location: adminDashboard.php");
            } else {
                $_SESSION['UserRole'] = 'user'; // Set role as user
                echo "<script>
                alert('Login Successful!');
                window.location.href = 'homepage.php';
                </script>";
                // header("Location: homepage.php");
            }
        } else {
            $error_message = "Error: Incorrect password."; // Set the error message
        }
    } else {
        $error_message = "Error: No matching user found."; // Set the error message
    }

    mysqli_free_result($add_login_res);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="css/loginstyle.css">
</head>
<body>

<div class="wrapper">

<div class="center">
    <form method="POST" action="login.php">
        <h1>Login</h1>

        <div class="txt_field">
            <input type="text" id="usernameOrEmailAddress" name="usernameOrEmailAddress" required>
            <span></span>
            <label>Username or Email Address</label>
        </div>

        <div class="txt_field">
            <input type="password" id="password" name="password" required>
            <span></span>
            <label>Password</label>
        </div>

        

        <input type="submit" value="Login">

        <div class="signup_link">
            Not a member? <a href="signup.php">Signup</a>
        </div>

        <!-- Display error message -->
        <div class="error-message">
        <?php
        if (!empty($error_message)) {
        echo "<p>$error_message</p>";
        }
        ?>
        </div>
    </form>
</div>
</div>


<?php
include "footer.php"
?>


</body>
</html>

