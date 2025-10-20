<?php
include 'session.php';
include 'checklogin.php';
include 'header.php';
require 'database.php';
doDB();

$username = $_SESSION['Username']; // Get the logged-in user's username
$is_admin = $_SESSION['UserRole'] === 'admin'; // Check if the user is an admin

// Handle Approve, Reject, Cancel, or Edit actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $donation_id = intval($_POST['donation_id']);

    if ($is_admin) {
        // Admin actions: Approve or Reject
        if ($action === 'approve') {
            $update_query = "UPDATE food_donations SET Status = 'Approved' WHERE ID = $donation_id";
        } elseif ($action === 'reject') {
            $update_query = "UPDATE food_donations SET Status = 'Rejected' WHERE ID = $donation_id";
        }
    } 

    // Execute the query
    if (isset($update_query)) {
        $update_result = mysqli_query($mysqli, $update_query);
        if (!$update_result) {
            echo "Error updating record: " . mysqli_error($mysqli);
        } else {
            // Prepare the success message based on the action
            $message = $action === 'approve' 
                ? "Food donation approved!" 
                : ($action === 'reject' ? "Food donation rejected!" : "");

            // Determine the redirection URL
            $redirect_url = isset($_GET['user']) 
                ? "donationHistory.php?user=" . urlencode($_GET['user']) 
                : "donationHistory.php";

            // Alert and redirection
            echo "<script>
                alert('" . addslashes($message) . "');
                window.location.href = '$redirect_url';
            </script>";
            exit();
        }
    }
}

// Query to retrieve the food donation history
$donation_query = "
    SELECT ID, `Food Description`, `Quantity`, `Weight`, `Expiry Date`, `Pickup Date`, `Pickup Time`, `Status`, `Username` 
    FROM food_donations 
    WHERE " . ($is_admin 
        ? (isset($_GET['user']) 
            ? "Username = '" . mysqli_real_escape_string($mysqli, $_GET['user']) . "' AND Status = 'Pending'" 
            : "1=1") 
        : "Username = '$username'");

$donation_res = mysqli_query($mysqli, $donation_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Donation History</title>
    <link rel="stylesheet" href="css/donationhistorystyle.css">
</head>

<body>
    <div class = "wrapper">

    <div class = "content">
    <h2>
        <?php
        echo $is_admin && isset($_GET['user']) ? "Pending Food Donations for User: " . htmlspecialchars($_GET['user']) : "Food Donation History";
        ?>
    </h2>
    <?php
    if ($donation_res && mysqli_num_rows($donation_res) > 0) {
        echo "<table class='donation-table'>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>#</th>";
        echo "<th>Food Description</th>";
        echo "<th>Quantity / Weight</th>";
        echo "<th>Expiry Date</th>";
        echo "<th>Pickup Date</th>";
        echo "<th>Pickup Time</th>";
        if ($is_admin) echo "<th>Donated By</th>";
        echo "<th>Status</th>";
        echo "<th class='action-column'>Actions</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
    
        $counter = 1; // Initialize counter
        while ($donation = mysqli_fetch_assoc($donation_res)) {
            echo "<tr>";
            echo "<td>" . $counter . "</td>";
            echo "<td>" . htmlspecialchars($donation['Food Description']) . "</td>";
            echo "<td>" 
                . htmlspecialchars($donation['Quantity']) . " " 
                . htmlspecialchars($donation['Weight']) . "</td>";
            echo "<td>" 
                . ($donation['Expiry Date'] === '0000-00-00' ? "Not Applicable" : htmlspecialchars(date("d/m/Y", strtotime($donation['Expiry Date'])))) . "</td>";
            echo "<td>" . htmlspecialchars(date("d/m/Y", strtotime($donation['Pickup Date']))) . "</td>";
            echo "<td>" . htmlspecialchars(date("h:i A", strtotime($donation['Pickup Time']))) . "</td>";
            if ($is_admin) echo "<td>" . htmlspecialchars($donation['Username']) . "</td>";
    
            // Status cell with class for styling
            $statusClass = strtolower($donation['Status']);
            echo "<td class='status-$statusClass'>" . htmlspecialchars($donation['Status']) . "</td>";
    
            // Action buttons
            echo "<td>";
            if ($is_admin) {
                echo "<form method='POST' style='display:inline;'>";
                echo "<input type='hidden' name='donation_id' value='" . $donation['ID'] . "'>";
                echo "<button type='submit' name='action' value='approve' class='approve-button'>Approve</button>";
                echo "</form>";
                echo "<form method='POST' style='display:inline;'>";
                echo "<input type='hidden' name='donation_id' value='" . $donation['ID'] . "'>";
                echo "<button type='submit' name='action' value='reject' class='reject-button'>Reject</button>";
                echo "</form>";
            } else {
                echo "<form method='GET' action='canceldonation.php' style='display:inline;'>";
                echo "<input type='hidden' name='donation_id' value='" . $donation['ID'] . "'>";
                echo "<button type='submit' name='action' value='cancel' class='cancel-button'>Cancel</button>";
                echo "</form>";
                echo "<form method='GET' action='donateFood.php' style='display:inline;'>";
                echo "<input type='hidden' name='id' value='" . $donation['ID'] . "'>";
                echo "<button type='submit' class='edit-button'>Edit</button>";
                echo "</form>";
            }
            echo "</td>";
    
            echo "</tr>";
            $counter++;
        }
    
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<p class='notFound'>No food donation record found.</p>";
    }
    mysqli_free_result($donation_res);
    ?>
    
    <br>
    <div class="button-wrapper">
    <button onclick="location.href='<?php echo $is_admin ? 'adminDashboard.php' : 'donateFood.php'; ?>'">Back</button>
    </div>
    </div>

    <?php
    include 'footer.php';
    ?>
    </div>

</body>
</html>
