<?php
include 'session.php';
include 'checklogin.php';
include 'header.php';
require 'database.php';
doDB();

$errorMessage = ''; // Initialize the error message variable

if ($_POST) {
    if (!preg_match('/^[a-zA-Z0-9]+@[a-zA-Z0-9]+\.[a-zA-Z]{2,6}$/', $_POST['emailAddress'])) {
        $errorMessage = "Error: Invalid email format.";
    } else {
        $safe_emailAddress = mysqli_real_escape_string($mysqli, $_POST['emailAddress']);
        $oldPassword = $_POST['oldPassword'];
        $newPassword = $_POST['newPassword'];
        $hashedNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $confirmNewPassword = $_POST['confirmNewPassword'];

        if ($confirmNewPassword !== $newPassword) {
            $errorMessage = "Error: New password and confirm password do not match.";
        } else {
            $selectPassword_query = "SELECT `Email Address`, `Password` FROM users
                                     WHERE `Email Address` = '$safe_emailAddress'";
            $selectPassword_res = mysqli_query($mysqli, $selectPassword_query);

            if ($selectPassword_res) {
                $user = mysqli_fetch_assoc($selectPassword_res);

                if ($user) {
                    if (password_verify($oldPassword, $user['Password'])) {
                        $updatePassword_query = "UPDATE users SET `Password` = '$hashedNewPassword'
                                                 WHERE `Email Address` = '$safe_emailAddress'";
                        $updatePassword_res = mysqli_query($mysqli, $updatePassword_query);

                        if ($updatePassword_res) {
                            echo "<script>alert('Password successfully changed!');</script>";
                        } else {
                            $errorMessage = "Error updating password.";
                        }
                    } else {
                        $errorMessage = "Error: Incorrect old password.";
                    }
                } else {
                    $errorMessage = "Error: Email Address not found.";
                }
            } else {
                $errorMessage = "Error executing query.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="css/changepassword.css">
</head>
<body>
    <main>
        <div class="center">
            <form method="POST" action="changePassword.php">
                <h2>Change Your Password Below!</h2>

                <div class="txt_field">
                    <input type="text" id="emailAddress" name="emailAddress" required>
                    <span></span>
                    <label>Email</label>
                </div>

                <div class="txt_field">
                    <input type="password" id="oldPassword" name="oldPassword" required>
                    <span></span>
                    <label>Old Password</label>
                </div>

                <div class="txt_field">
                    <input type="password" id="newPassword" name="newPassword" required>
                    <span></span>
                    <label>New Password</label>
                </div>

                <div class="txt_field">
                    <input type="password" id="confirmNewPassword" name="confirmNewPassword" required>
                    <span></span>
                    <label>Confirm New Password</label>
                </div>

                <div class="buttons">
                    <input type="submit" name="save" value="Save Changes">
                    <button type="button" onclick="location.href='editProfile.php'">Back</button>
                </div>

                <!-- Error message placeholder -->
                <div class="error-message">
                    <?php if (!empty($errorMessage)) { echo $errorMessage; } ?>
                </div>
            </form>
        </div>
    </main>

    <?php
    include "footer.php"
    ?>
</body>
</html>
