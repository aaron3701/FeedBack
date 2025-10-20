<?php
include 'session.php';
include 'checklogin.php';
include 'checkadmin.php';
include 'header.php';
require 'database.php';
doDB();

// Check if an ID is provided in the URL
if (isset($_GET['id'])) {
    $volunteer_id = $_GET['id'];

    // Retrieve the volunteer opportunity to show its details
    $getVolunteer_query = "SELECT `Name` FROM volunteer_opportunities WHERE `ID` = $volunteer_id";
    $getVolunteer_res = mysqli_query($mysqli, $getVolunteer_query);

    if ($getVolunteer_res && mysqli_num_rows($getVolunteer_res) > 0) {
        $volunteer = mysqli_fetch_assoc($getVolunteer_res);
        $volunteer_name = $volunteer['Name'];
    } else {
        echo "<script>alert('Volunteer opportunity not found.'); window.location.href='viewVolunteer.php';</script>";
        exit();
    }

    // Check if the form is submitted to confirm deletion
    if (isset($_POST['submit'])) {
        $delete_query = "DELETE FROM volunteer_opportunities WHERE `ID` = $volunteer_id";
        $delete_res = mysqli_query($mysqli, $delete_query);

        if ($delete_res) {
            header("Location: viewVolunteer.php");
            exit();
        } else {
            echo "Error deleting opportunity: " . mysqli_error($mysqli);
            echo "Query: " . $delete_query;  // Display the query for debugging
        }
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='viewVolunteer.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Deletion</title>
    <link rel="stylesheet" href="css/cancelordelete.css">
</head>
<body>
    <div class="confirmation-box">
        <h3>Are you sure you want to delete the volunteer opportunity?</h3>
        <p><strong>Opportunity Name:</strong> <?php echo htmlspecialchars($volunteer_name); ?></p>

        <!-- Confirmation buttons -->
        <form method="POST" action="deleteVolunteer.php?id=<?php echo $volunteer_id; ?>">
            <button type="submit" name="submit" class="btn-cancel">Delete</button>
            <button type="button" onclick="window.location.href='viewVolunteer.php';" class="btn-back">Back</button>
        </form>
    </div>
</body>
</html>
