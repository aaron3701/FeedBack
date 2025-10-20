<?php
include 'session.php';
include 'checklogin.php';
include 'checkadmin.php';
include 'header.php';
require 'database.php';
doDB();

$username = $_SESSION['Username']; // Admin username

// Handle deletion requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $delete_type = $_POST['delete_type']; // "food" or "volunteer", or "user"
    $record_id = intval($_POST['record_id']);

    if ($delete_type === 'food') {
        $delete_query = "DELETE FROM food_donations WHERE ID = $record_id";
    } elseif ($delete_type === 'volunteer') {
        $delete_query = "DELETE FROM volunteer_history WHERE ID = $record_id";
    } elseif ($delete_type === 'user') {
        $delete_query = "DELETE FROM users WHERE ID = $record_id";
    }

    if (isset($delete_query)) {
        $delete_result = mysqli_query($mysqli, $delete_query);
        if ($delete_result) {
            echo "<script>alert('Record deleted successfully.');</script>";
        } else {
            echo "<script>alert('Error deleting record: " . mysqli_error($mysqli) . "');</script>";
        }
    }
}

// Fetch unique usernames involved in food donations or volunteer opportunities
$user_query = "
    SELECT DISTINCT Username 
    FROM (
        SELECT Username FROM volunteer_history 
        UNION 
        SELECT Username FROM food_donations
    ) as unique_users";

$user_result = mysqli_query($mysqli, $user_query);
$usernames = [];
if ($user_result && mysqli_num_rows($user_result) > 0) {
    while ($row = mysqli_fetch_assoc($user_result)) {
        $usernames[] = $row['Username'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/admindashboardstyle.css">
</head>
<body>
    <h2>Admin Dashboard</h2>

        <!-- Select User Dropdown -->
        <div class="user-info">
        <form method="GET" action="">
            <label for="selected_user">Select User:</label>
            <select name="selected_user" id="selected_user">
                <!-- Default option with value "null" -->
                <option value="" disabled selected>Choose a user</option>
                <?php 
                foreach ($usernames as $user) {
                    echo '<option value="' . htmlspecialchars($user) . '">' . htmlspecialchars($user) . '</option>';
                }
                ?>
            </select>
            <button type="submit">View</button>
        </form>
    </div>

    <!-- User Details -->
    <?php
    if (isset($_GET['selected_user'])) {
        $selected_user = mysqli_real_escape_string($mysqli, $_GET['selected_user']);

        // Fetch user details
        $user_details_query = "SELECT * FROM users WHERE Username = '$selected_user'";
        $user_details_result = mysqli_query($mysqli, $user_details_query);
        $user_details = mysqli_fetch_assoc($user_details_result);

        // Count pending food donations and volunteer opportunities
        $pending_donations_query = "SELECT COUNT(*) AS pending_count FROM food_donations WHERE Username = '$selected_user' AND Status = 'Pending'";
        $pending_volunteers_query = "SELECT COUNT(*) AS pending_count FROM volunteer_history WHERE Username = '$selected_user' AND Status = 'Pending'";

        $donations_result = mysqli_fetch_assoc(mysqli_query($mysqli, $pending_donations_query));
        $volunteers_result = mysqli_fetch_assoc(mysqli_query($mysqli, $pending_volunteers_query));
    
        
        echo "
        <h3>Details for User: " . htmlspecialchars($selected_user) . "</h3>
        
        <table class='user-details-table'>
            <tr>
                <th>Email</th>
                <td>" . htmlspecialchars($user_details['Email Address']) . "</td>
            </tr>
            <tr>
                <th>Home Address</th>
                <td>" . htmlspecialchars($user_details['Home Address']) . "</td>
            </tr>
            <tr>
                <th>Pending Food Donations</th>
                <td><a href='donationHistory.php?user=" . urlencode($selected_user) . "'>" . $donations_result['pending_count'] . " pending</a></td>
            </tr>
            <tr>
                <th>Pending Volunteer Applications</th>
                <td><a href='volunteerHistory.php?user=" . urlencode($selected_user) . "'>" . $volunteers_result['pending_count'] . " pending</a></td>
            </tr>
        </table>
    ";
    
    }
    ?>
        <!-- Existing Users Section -->
        <h3>Existing Users</h3>
    <?php
    $users_query = "SELECT ID, Username, `Email Address`, `Home Address` FROM users";
    $users_result = mysqli_query($mysqli, $users_query);

    if ($users_result && mysqli_num_rows($users_result) > 0) {
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email Address</th>
                <th>Home Address</th>
                <th>Actions</th>
              </tr>";
        while ($row = mysqli_fetch_assoc($users_result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['ID']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Username']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Email Address']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Home Address']) . "</td>";
            echo "<td>
                <form method='POST' action='' style='display:inline;'>
                    <input type='hidden' name='record_id' value='" . $row['ID'] . "'>
                    <input type='hidden' name='delete_type' value='user'>
                    <button type='submit' name='delete' class='delete-button'>Delete</button>
                </form>
            </td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No users found.</p>";
    }
    ?>

    <!-- Food Donations Section -->
    <h3>Food Donations</h3>
    <?php
    $donation_query = "SELECT * FROM food_donations";
    $donation_result = mysqli_query($mysqli, $donation_query);

    if ($donation_result && mysqli_num_rows($donation_result) > 0) {
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>Donor Username</th>
                <th>Email Address</th>
                <th>Home Address</th>
                <th>Food Description</th>
                <th>Quantity</th>
                <th>Weight</th>
                <th>Expiry Date</th>
                <th>Pickup Date</th>
                <th>Pickup Time</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>";
        while ($row = mysqli_fetch_assoc($donation_result)) {

            // Check if the Expiry Date is 0000-00-00 (default value)
            $expiry_date = $row['Expiry Date'];
            if ($expiry_date == '0000-00-00') {
                $formatted_expiry_date = "Not Applicable";
            } else {
                // Format the expiry date if it's a valid date
                $formatted_expiry_date = date('Y/m/d', strtotime($expiry_date));
            }

            // Format the pickup date and time
            $formatted_pickup_date = date('Y/m/d', strtotime($row['Pickup Date']));
            $formatted_pickup_time = date('h:i A', strtotime($row['Pickup Time']));

            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['ID']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Username']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Email Address']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Home Address']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Food Description']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Quantity']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Weight']) . "</td>";
            echo "<td>" . $formatted_expiry_date . "</td>";
            echo "<td>" . $formatted_pickup_date . "</td>";
            echo "<td>" . $formatted_pickup_time . "</td>";
            $statusClass = strtolower($row['Status']);
            echo "<td><span class='status $statusClass'>" . htmlspecialchars($row['Status']) . "</span></td>";
            echo "<td>
                <form method='POST' action='' style='display:inline;'>
                    <input type='hidden' name='record_id' value='" . $row['ID'] . "'>
                    <input type='hidden' name='delete_type' value='food'>
                    <button type='submit' name='delete' class='delete-button'>Delete</button>
                </form>
            </td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No food donations found.</p>";
    }
    ?>

    <!-- Volunteer History Section -->
    <h3>Volunteer History</h3>
    <?php
    $volunteer_query = "SELECT * FROM volunteer_history";
    $volunteer_result = mysqli_query($mysqli, $volunteer_query);

    if ($volunteer_result && mysqli_num_rows($volunteer_result) > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Username</th><th>Name</th><th>Description</th><th>Requirements</th><th>Location</th><th>Opening Hours</th><th>Status</th><th>Actions</th></tr>";
        while ($row = mysqli_fetch_assoc($volunteer_result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['ID']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Username']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Description']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Requirements']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Location']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Opening Hours']) . "</td>";
            $statusClass = strtolower($row['Status']);
            echo "<td><span class='status $statusClass'>" . htmlspecialchars($row['Status']) . "</span></td>";
            echo "<td>
                <form method='POST' action='' style='display:inline;'>
                    <input type='hidden' name='record_id' value='" . $row['ID'] . "'>
                    <input type='hidden' name='delete_type' value='volunteer'>
                    <button type='submit' name='delete' class='delete-button'>Delete</button>
                </form>
            </td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No volunteer history found.</p>";
    }
    ?>



<?php
include 'footer.php';
?>

</body>
</html>    
