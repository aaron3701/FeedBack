<?php
include 'session.php';
include 'header.php';
require 'database.php';
doDB();

// Initialize error message
$error_message = '';

// Process form submission
if ($_POST) {
    // Validate inputs and set error messages
    if (!preg_match('/^[a-zA-Z0-9 ]{1,50}$/', $_POST['username'])) {
        $error_message = "Error: Username must be alphanumeric, can contain spaces, and must be 1-50 characters long.";
    } elseif ($_POST['password'] !== $_POST['confirmPassword']) {
        $error_message = "Error: Password and Confirm Password do not match.";
    } elseif (!preg_match('/^[a-zA-Z0-9]+@[a-zA-Z0-9]+\.[a-zA-Z]{2,6}$/', $_POST['emailAddress'])) {
        $error_message = "Error: Invalid email format.";
    } else {
        // Sanitize and hash input
        $safe_username = mysqli_real_escape_string($mysqli, $_POST['username']);
        $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $safe_emailAddress = mysqli_real_escape_string($mysqli, $_POST['emailAddress']);
        $safe_homeAddress = mysqli_real_escape_string($mysqli, $_POST['homeAddress']);

        // Insert into database
        $add_signup_query = "INSERT INTO users (`Username`, `Password`, `Email Address`, `Home Address`) 
                             VALUES ('$safe_username', '$hashed_password', '$safe_emailAddress', '$safe_homeAddress')";
        $add_signup_res = mysqli_query($mysqli, $add_signup_query);

        if ($add_signup_res) {
            echo "<script>
                alert('Sign up successful!');
                window.location.href = 'login.php';
            </script>";
            exit();
        } elseif (strpos(mysqli_error($mysqli), 'Duplicate entry') !== false) {
            if (strpos(mysqli_error($mysqli), "'Username'") !== false) {
                $error_message = "Error: This username is already taken. Please choose another one.";
            } elseif (strpos(mysqli_error($mysqli), "'Email Address'") !== false) {
                $error_message = "Error: This email address is already registered. Please use a different email address.";
            } else {
                $error_message = "Error: Duplicate entry detected. Please check your input.";
            }
        } else {
            $error_message = "Error: " . mysqli_error($mysqli);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Form</title>
    <link rel="stylesheet" href="css/signupstyle.css">
</head>
<body>

<div class="wrapper">

<div class="center">
    <form method="POST" action="signup.php">
        <h1>Signup</h1>

        <!-- Username -->
        <div class="txt_field">
            <input type="text" id="username" name="username" required>
            <span></span>
            <label>Username</label>
        </div>

        <!-- Password -->
        <div class="txt_field">
            <input type="password" id="password" name="password" required>
            <span></span>
            <label>Password</label>
        </div>

        <!-- Confirm Password -->
        <div class="txt_field">
            <input type="password" id="confirmPassword" name="confirmPassword" required>
            <span></span>
            <label>Confirm Password</label>
        </div>

        <!-- Email Address -->
        <div class="txt_field">
            <input type="text" id="emailAddress" name="emailAddress" required>
            <span></span>
            <label>Email Address</label>
        </div>

        <!-- Home Address -->
        <div class="txt_field">
            <input type="address" id="homeAddress" name="homeAddress" required>
            <span></span>
            <label>Home Address</label>
        </div>

        <!-- Submit Button -->
        <input type="submit" value="Sign up now!">

        <!-- Link to Login -->
        <div class="signup_link">
            Already a member? <a href="login.php">Login</a>
        </div>

        <!-- Error message container -->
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
include "footer.php";
?>
</body>
</html>
