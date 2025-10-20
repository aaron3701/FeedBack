<?php
include 'session.php';
include 'checklogin.php';
include 'header.php';
require 'database.php';
doDB();

$username = $_SESSION['Username']; // Get the logged-in user's username
$userRole = $_SESSION['UserRole']; // Get the logged-in user's role

// Check if the page is being accessed for a specific user (admin functionality)
$isAdminAccess = isset($_GET['user']) && $userRole === 'admin';
$targetUser = $isAdminAccess ? $_GET['user'] : $username;

// Fetch the target user's name
$user_name_query = "SELECT Username FROM users WHERE Username = '$targetUser'";
$user_name_result = mysqli_query($mysqli, $user_name_query);
$targetUserName = ($user_name_result && mysqli_num_rows($user_name_result) > 0) 
    ? mysqli_fetch_assoc($user_name_result)['Username'] 
    : 'User';

// Handle admin actions (approve/reject)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $userRole === 'admin') {
    $action = $_POST['action'];
    $history_id = intval($_POST['history_id']);

    if ($action === 'approve' || $action === 'reject') {
        $newStatus = $action === 'approve' ? 'Approved' : 'Rejected';
        $update_query = "UPDATE volunteer_history SET Status = '$newStatus' WHERE ID = $history_id";
        $update_result = mysqli_query($mysqli, $update_query);

        if (!$update_result) {
            echo "Error updating record: " . mysqli_error($mysqli);
        } else {
            header("Location: volunteerHistory.php?user=$targetUser");
            exit();
        }
    }
}

// Query to retrieve the volunteer history
$history_query = "
    SELECT ID, Name, Description, Requirements, Location, `Opening Hours`, Status 
    FROM volunteer_history 
    WHERE Username = '$targetUser'" . ($isAdminAccess ? " AND Status = 'Pending'" : "");

$history_res = mysqli_query($mysqli, $history_query);

// Handle the Cancel action for regular users
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $userRole !== 'admin') {
    $history_id = intval($_POST['history_id']);
    $delete_query = "DELETE FROM volunteer_history WHERE ID = $history_id AND Username = '$username'";

    $delete_result = mysqli_query($mysqli, $delete_query);

    if (!$delete_result) {
        echo "Error deleting record: " . mysqli_error($mysqli);
    } else {
        // Redirect to refresh the page after deletion
        header("Location: volunteerHistory.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $isAdminAccess ? htmlspecialchars($targetUserName) . "'s Pending Volunteer Opportunities" : "Volunteer History" ?>
    </title>
    <link rel="stylesheet" href="css/volunteerhistory.css">

</head>
<body>

    <div class = "wrapper">
    <div class = "content">
    <h2>
        <?= $isAdminAccess ? htmlspecialchars($targetUserName) . "'s Pending Volunteer Opportunities" : "Volunteer History" ?>
    </h2>

    <?php
if ($history_res && mysqli_num_rows($history_res) > 0) {
    echo "<table class='donation-table'>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>#</th>";
    echo "<th>Name</th>";
    echo "<th>Description</th>";
    echo "<th>Requirements</th>";
    echo "<th>Location</th>";
    echo "<th>Opening Hours</th>";
    echo "<th class ='status-column'>Status</th>";
    if ($isAdminAccess) {
        echo "<th class='action-column'>Actions</th>";
    } else {
        echo "<th class='action-column' >Cancel</th>";
    }
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";

    $counter = 1;
    while ($volunteer = mysqli_fetch_assoc($history_res)) {
        echo "<tr>";
        echo "<td>" . $counter . "</td>";
        echo "<td>" . htmlspecialchars($volunteer['Name']) . "</td>";
        echo "<td>" . htmlspecialchars($volunteer['Description']) . "</td>";
        echo "<td>" . htmlspecialchars($volunteer['Requirements']) . "</td>";
        echo "<td>" . htmlspecialchars($volunteer['Location']) . "</td>";
        echo "<td>" . htmlspecialchars($volunteer['Opening Hours']) . "</td>";
        
        // Status with class styling
        $statusClass = strtolower($volunteer['Status']);
        echo "<td class='status-$statusClass'>" . htmlspecialchars($volunteer['Status']) . "</td>";

        // Admin-specific actions
        if ($isAdminAccess) {
            echo "<td>";
            echo "<form method='POST' action='' style='display:inline;' >";
            
            echo "<input type='hidden' name='history_id' value='" . $volunteer['ID'] . "'>";
            echo "<input type='hidden' name='action' value='reject'>";
            echo "<button type='submit' class='reject-button'>Reject</button>";
            echo "</form>";
            echo "<form method='POST' action='' style='display:inline;' >";
            echo "<input type='hidden' name='history_id' value='" . $volunteer['ID'] . "'>";
            echo "<input type='hidden' name='action' value='approve'>";
            echo "<button type='submit' class='approve-button'>Approve</button>";
            echo "</form>";
            echo "</td>";
        } else {
            echo "<td class='action-buttons'>";
            echo "<form method='GET' action='cancelvolunteer.php' style='display:inline;'>";
            echo "<input type='hidden' name='history_id' value='" . $volunteer['ID'] . "'>";
            echo "<button type='submit' class='cancel-button'>Cancel</button>";
            echo "</form>";
            echo "</td>";
        }

        echo "</tr>";
        $counter++;
    }

    echo "</tbody>";
    echo "</table>";
} else {
    echo "<p class='notFound'>No volunteer history found.</p>";
}



    mysqli_free_result($history_res);
    ?>

    <br>
    <button onclick="location.href='viewVolunteer.php'">Back</button>

    </div>
<?php 
include 'footer.php'
?>
    </div>
    </div>

</body>
</html>
