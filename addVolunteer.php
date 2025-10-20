<?php
include 'session.php';
include 'checklogin.php';
include 'header.php';
require 'database.php';
doDB();

$editMode = false; // Default mode is Add
$volunteerData = null;
$message = null;

// Check if 'id' parameter exists to determine Edit Mode
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $editMode = true;

    // Fetch data for the selected volunteer opportunity
    $safe_id = mysqli_real_escape_string($mysqli, $_GET['id']);
    $fetch_query = "SELECT `Name`, `Description`, `Requirements`, `Location`, `Opening Hours` 
                    FROM volunteer_opportunities WHERE ID = '$safe_id'";
    $fetch_res = mysqli_query($mysqli, $fetch_query);

    if ($fetch_res && mysqli_num_rows($fetch_res) > 0) {
        $volunteerData = mysqli_fetch_assoc($fetch_res);
    } else {
        die("Error: Volunteer opportunity not found.");
    }
}

// Check for the edit parameter to display a success message
if (isset($_GET['edit']) && $_GET['edit'] === 'success') {
    $message = "Volunteer Opportunity Updated!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $editMode ? "Modify Volunteer Opportunity" : "Add Volunteer Opportunity"; ?></title>
    <link rel="stylesheet" href="css/addvolunteer.css">
</head>
<body>
<form method="POST" action="addVolunteer.php<?php echo $editMode ? "?id=" . htmlspecialchars($_GET['id']) : ""; ?>">
    <h2><?php echo $editMode ? "Modify Volunteer Opportunity" : "Add New Volunteer Opportunity"; ?></h2>

    <label for="name">Name:</label>
    <input type="text" id="name" name="name" placeholder="Eg. Dapur Kasih" 
           value="<?php echo $editMode ? htmlspecialchars($volunteerData['Name']) : ""; ?>" required>
    <br>

    <label for="description">Description of the volunteer opportunity:</label>
    <br>
    <textarea id="description" name="description" rows="4" cols="33" 
              placeholder="Eg. Help with chopping, slicing, and prepping ingredients for meals that will be served to those in need." required><?php echo $editMode ? htmlspecialchars($volunteerData['Description']) : ""; ?></textarea>
    <br>

    <label for="requirements">Requirements:</label>
    <br>
    <textarea id="requirements" name="requirements" rows="4" cols="33" 
              placeholder="Eg. No experience needed, but familiarity with kitchen tools is a plus." required><?php echo $editMode ? htmlspecialchars($volunteerData['Requirements']) : ""; ?></textarea>
    <br>

    <label for="location">Location:</label>
    <br>
    <textarea id="location" name="location" rows="2" cols="33" 
              placeholder="Eg. Jalan Ampang, 68000 Ampang, Selangor" required><?php echo $editMode ? htmlspecialchars($volunteerData['Location']) : ""; ?></textarea>
    <br>

    <label for="openingHours">Opening Hours:</label>
    <br>
    <textarea id="openingHours" name="openingHours" rows="2" cols="33" 
              placeholder="Eg. Monday-Friday, 9 AM - 5 PM" required><?php echo $editMode ? htmlspecialchars($volunteerData['Opening Hours']) : ""; ?></textarea>
    <br>

    <button type="button" onclick="window.location.href='viewVolunteer.php'">Back</button>
    <button type="submit"><?php echo $editMode ? "Edit" : "Add"; ?></button>
</form>

<?php 
include 'footer.php'
?>
</body>
</html>

<?php
if ($message) { 
    echo '<p style="color: green;">' . htmlspecialchars($message) . '</p>'; 
} 

if ($_POST) {
    // Sanitize inputs
    $safe_name = mysqli_real_escape_string($mysqli, $_POST['name']);
    $safe_description = mysqli_real_escape_string($mysqli, $_POST['description']);
    $safe_requirements = mysqli_real_escape_string($mysqli, $_POST['requirements']);
    $safe_location = mysqli_real_escape_string($mysqli, $_POST['location']);
    $safe_openingHours = mysqli_real_escape_string($mysqli, $_POST['openingHours']);

    if ($editMode) {
        // Update the existing volunteer opportunity
        $update_query = "UPDATE volunteer_opportunities 
                         SET `Name` = '$safe_name', 
                             `Description` = '$safe_description', 
                             `Requirements` = '$safe_requirements', 
                             `Location` = '$safe_location', 
                             `Opening Hours` = '$safe_openingHours' 
                         WHERE ID = '$safe_id'";
        $update_res = mysqli_query($mysqli, $update_query);

        if ($update_res) {
            echo "<script>
            alert('Volunteer Opportunity Successfully Modified!');
            window.location.href = 'addVolunteer.php?id=" . urlencode($safe_id) . "';
            </script>";
            exit();
        } else {
            die("Error: " . mysqli_error($mysqli));
        }
    } else {
        // Insert a new volunteer opportunity
        $addVolunteer_query = "INSERT INTO volunteer_opportunities (`Name`, `Description`, `Requirements`, `Location`, `Opening Hours`)
                               VALUES ('$safe_name', '$safe_description', '$safe_requirements', '$safe_location', '$safe_openingHours')";
        $addVolunteer_res = mysqli_query($mysqli, $addVolunteer_query);

        if ($addVolunteer_res) {
            echo "<script>
            alert('New Volunteer Opportunity Added!');
            window.location.href = 'addVolunteer.php';
            </script>";
            exit();
        } else {
            die("Error: " . mysqli_error($mysqli));
        }
    }
}
?>
