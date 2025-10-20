<?php
include 'session.php';
include 'checkLogin.php';
include 'header.php';
require 'database.php';
doDB();

// Check if an ID is provided in the URL
if (isset($_GET['donation_id'])) { // Use donation_id instead of id
    $donation_id = intval($_GET['donation_id']); // Safely cast to an integer

    // Retrieve the donation record to show its details
    $getDonation_query = "SELECT `Food Description` FROM food_donations WHERE ID = $donation_id";
    $getDonation_res = mysqli_query($mysqli, $getDonation_query);

    if ($getDonation_res && mysqli_num_rows($getDonation_res) > 0) {
        $donation = mysqli_fetch_assoc($getDonation_res);
        $food_description = $donation['Food Description'];
    } else {
        echo "<script>alert('Donation record not found.'); window.location.href='donationHistory.php';</script>";
        exit();
    }

    // Check if the form is submitted to confirm cancellation
    if (isset($_POST['submit'])) {
        $delete_query = "DELETE FROM food_donations WHERE ID = $donation_id";
        $delete_res = mysqli_query($mysqli, $delete_query);

        if ($delete_res) {
            header("Location: donationHistory.php");
            exit();
        } else {
            echo "Error canceling donation: " . mysqli_error($mysqli);
        }
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='donationHistory.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Cancellation</title>
    <link rel="stylesheet" href="css/cancelordelete.css">
    
</head>
<body>
    <div class="confirmation-box">
        <h3>Are you sure you want to cancel this donation?</h3>
        <p><strong>Food Donation Description:</strong> <?php echo htmlspecialchars($food_description); ?></p>

        <!-- Confirmation buttons -->
        <form method="POST" action="cancelDonation.php?donation_id=<?php echo $donation_id; ?>">
            <button type="submit" name="submit" class="btn-cancel">Cancel</button>
            <button type="button" onclick="window.location.href='donationHistory.php';" class="btn-back">Back</button>
        </form>
    </div>
</body>
</html>