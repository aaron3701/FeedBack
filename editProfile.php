<?php
include 'session.php';
include 'checklogin.php';
include 'header.php';
require 'database.php'; 
doDB();

// Initialize error message
$error_message = '';

// Fetch user data from the database
$currentUsername = $_SESSION['Username'];
$edit_query = "SELECT * FROM users WHERE Username = '$currentUsername'";
$edit_res = mysqli_query($mysqli, $edit_query);

if (mysqli_num_rows($edit_res) == 1) {
    $userData = mysqli_fetch_assoc($edit_res);
    $emailAddress = $userData['Email Address'];
    $homeAddress = $userData['Home Address'];
} else {
    $error_message = "Error fetching user data.";
    // exit();
}

// Handle form submission
if (isset($_POST['save'])) {
    // Sanitize inputs
    $safe_username = mysqli_real_escape_string($mysqli, $_POST['username']);
    $safe_emailAddress = mysqli_real_escape_string($mysqli, $_POST['emailAddress']);
    $safe_homeAddress = mysqli_real_escape_string($mysqli, $_POST['homeAddress']);

    // Regex validation
    if (!preg_match('/^[a-zA-Z0-9 ]{1,50}$/', $safe_username)) {
      $error_message = "Error: Username must be alphanumeric, can contain spaces, and must be 1-50 characters long.";
      // die("Error: Username must be alphanumeric, can contain spaces, and must be 1-50 characters long.");
    }

    if (!preg_match('/^[a-zA-Z0-9]+@[a-zA-Z0-9]+\.[a-zA-Z]{2,6}$/', $safe_emailAddress)) {
      $error_message = "Error: Invalid email format.";
    }

    // Proceed only if there are no errors
    if (empty($error_message)) {
      // Check if the new username already exists
      $check_username_query = "SELECT * FROM users WHERE Username = '$safe_username' AND Username != '$currentUsername'";
      $check_username_res = mysqli_query($mysqli, $check_username_query);

      if (mysqli_num_rows($check_username_res) > 0) {
          $error_message = "Error: Username is already taken. Please choose a different one.";
      } else {
          // Check if the new email address is already registered
          $check_email_query = "SELECT * FROM users WHERE `Email Address` = '$safe_emailAddress' AND Username != '$currentUsername'";
          $check_email_res = mysqli_query($mysqli, $check_email_query);

          if (mysqli_num_rows($check_email_res) > 0) {
              $error_message = "Error: This email address is already registered. Please use a different email address.";
          } else {
              // Update the user's data
              $update_query = "UPDATE users SET Username = '$safe_username', `Email Address` = '$safe_emailAddress', `Home Address` = '$safe_homeAddress' WHERE Username = '$currentUsername'";
              if (mysqli_query($mysqli, $update_query)) {
                  // Update session username to reflect the change
                  $_SESSION['Username'] = $safe_username;
                  echo "<script>alert('Profile updated successfully!');</script>";
                  // Refresh the page to display updated values
                  echo "<script>window.location.href = 'editProfile.php';</script>";
              } else {
                  $error_message = "Error: Failed to update profile. Please try again.";
              }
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
  <title>Edit Profile</title>
  <link rel="stylesheet" href="css/editprofile.css">
</head>
<body>
  <main>
  <div class = "wrapper">
    <div class="center">
    <form action="editProfile.php" method="post">
    <h2>Edit Your Profile!</h2>
      
      <div class = "txt_field">
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($currentUsername); ?>" required>
        <span></span>
        <label>Username</label>
        </div>
      
      <div class = "txt_field">
        <input type="email" id="emailAddress" name="emailAddress" value="<?php echo htmlspecialchars($emailAddress); ?>" required>
        <span></span>
        <label>Email Address</label>
        </div>
        
        <div class = "txt_field">
        <input type="address" id="homeAddress" name="homeAddress" value="<?php echo htmlspecialchars($homeAddress); ?>" required>
        <span></span>
        <label>Home Address</label>
        </div>

        <input type="submit" name="save" value ="Save Changes">

      

      <div class = "signup_link">
    Want to change password? <a href="changePassword.php">Click here!</a>
    </div>

      <!-- <div class="buttons">
        <button type="button" onclick="window.location.href='homepage.php'">Back</button>
      </div> -->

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
  </main>

  <?php
include 'footer.php';
?>

</body>
</html>
