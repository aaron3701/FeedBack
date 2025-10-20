<?php
include 'session.php';
include 'checkLogin.php';
include 'header.php';
require 'database.php';
doDB();

$username = $_SESSION['Username'];

// Check if a history_id is provided in the URL
if (isset($_GET['history_id'])) {
    $history_id = intval($_GET['history_id']);

    // Retrieve the volunteer record to show its details
    $getVolunteer_query = "SELECT `Name`, `Description` FROM volunteer_history WHERE ID = $history_id AND Username = '$username'";
    $getVolunteer_res = mysqli_query($mysqli, $getVolunteer_query);

    if ($getVolunteer_res && mysqli_num_rows($getVolunteer_res) > 0) {
        $volunteer = mysqli_fetch_assoc($getVolunteer_res);
        $volunteerName = $volunteer['Name'];
        $volunteerDescription = $volunteer['Description'];
    } else {
        echo "<script>alert('Volunteer record not found or access denied.'); window.location.href='volunteerHistory.php';</script>";
        exit();
    }

    // Check if the form is submitted to confirm cancellation
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $delete_query = "DELETE FROM volunteer_history WHERE ID = $history_id AND Username = '$username'";
        $delete_res = mysqli_query($mysqli, $delete_query);

        if ($delete_res) {
            header("Location: volunteerHistory.php");
            exit();
        } else {
            echo "Error canceling volunteer opportunity: " . mysqli_error($mysqli);
        }
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='volunteerHistory.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Volunteer Cancellation</title>
    <link rel="stylesheet" href="css/cancelordelete.css">
</head>
<body>
    <div class="confirmation-box">
        <h3>Are you sure you want to cancel this volunteer opportunity?</h3>
        <p><strong>Opportunity Name:</strong> <?php echo htmlspecialchars($volunteerName); ?></p>
        <p><strong>Description:</strong> <?php echo htmlspecialchars($volunteerDescription); ?></p>

        <!-- Confirmation buttons -->
        <form method="POST" action="cancelVolunteer.php?history_id=<?php echo $history_id; ?>">
            <button type="submit" name="submit" class="btn-cancel">Cancel</button>
            <button type="button" onclick="window.location.href='volunteerHistory.php';" class="btn-back">Back</button>
        </form>
    </div>
</body>
</html>