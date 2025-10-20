<?php
include 'session.php';
include 'checklogin.php';
include 'header.php';
require 'database.php';
doDB();

$popup_message = ''; // Variable to hold popup message
$popup_type = ''; // Variable to hold popup type (success or error)

$user_role = $_SESSION['UserRole']; // 'admin' or 'user'
$username = $_SESSION['Username']; // Get the logged-in user's username

// Check if the Volunteer button was pressed
if ($_POST && isset($_POST['volunteer_id'])) {
    $volunteer_id = intval($_POST['volunteer_id']); // Ensure $volunteer_id is an integer

    // Check if the user has already volunteered for this opportunity
    $check_query = "SELECT * FROM volunteer_history 
                    WHERE `Username` = '$username' 
                    AND `Name` = (SELECT `Name` FROM volunteer_opportunities WHERE `ID` = $volunteer_id)";
    $check_res = mysqli_query($mysqli, $check_query);

    if ($check_res && mysqli_num_rows($check_res) > 0) {
        // User has already volunteered
        $popup_message = 'You have already volunteered for this opportunity.';
        $popup_type = 'error';
    } else {
        // Retrieve volunteer opportunity details
        $volunteer_query = "SELECT `Name`, `Description`, `Requirements`, `Location`, `Opening Hours` FROM volunteer_opportunities WHERE `ID` = $volunteer_id";
        $volunteer_res = mysqli_query($mysqli, $volunteer_query);

        if ($volunteer_res && mysqli_num_rows($volunteer_res) > 0) {
            $volunteer = mysqli_fetch_assoc($volunteer_res);

            $safe_name = mysqli_real_escape_string($mysqli, $volunteer['Name']);
            $safe_description = mysqli_real_escape_string($mysqli, $volunteer['Description']);
            $safe_requirements = mysqli_real_escape_string($mysqli, $volunteer['Requirements']);
            $safe_location = mysqli_real_escape_string($mysqli, $volunteer['Location']);
            $safe_openingHours = mysqli_real_escape_string($mysqli, $volunteer['Opening Hours']);
            $status = "Pending";

            // Insert into volunteer_history table
            $insert_query = "INSERT INTO volunteer_history (`Username`, `Name`, `Description`, `Requirements`, `Location`, `Opening Hours`, `Status`) 
                             VALUES ('$username', '$safe_name', '$safe_description', '$safe_requirements', '$safe_location', '$safe_openingHours', '$status')";

            if (mysqli_query($mysqli, $insert_query)) {
                $popup_message = 'Volunteer request submitted successfully!';
                $popup_type = 'success';
            } else {
                $popup_message = 'Error submitting request: ' . mysqli_error($mysqli);
                $popup_type = 'error';
            }
        } else {
            $popup_message = 'Volunteer opportunity not found.';
            $popup_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Volunteer Opportunities</title>
    <link rel="stylesheet" href="css/viewvolunteer.css">
</head>
<body>
    <?php
    if (!empty($popup_message)) {
        echo '<div id="popupModal" class="modal">';
        echo '<div class="modal-content ' . htmlspecialchars($popup_type) . '">';
        echo '<span class="close" onclick="closeModal()">&times;</span>';
        echo '<p>' . htmlspecialchars($popup_message) . '</p>';
        echo '</div>';
        echo '</div>';
    }
    ?>

    <div class="wrapper">
        <div class="content">
            <h2>Available Volunteer Opportunities</h2>
            <?php
            // Query to retrieve all volunteer opportunities
            $viewVolunteer_query = "SELECT `ID`, `Name`, `Description`, `Requirements`, `Location`, `Opening Hours` FROM volunteer_opportunities";
            $viewVolunteer_res = mysqli_query($mysqli, $viewVolunteer_query);

            if ($viewVolunteer_res && mysqli_num_rows($viewVolunteer_res) > 0) {
                echo "<table class='donation-table'>"; // Add a class for consistent styling
                echo "<thead>";
                echo "<tr>";
                echo "<th>Name</th>";
                echo "<th>Description</th>";
                echo "<th>Requirements</th>";
                echo "<th>Location</th>";
                echo "<th>Opening Hours</th>";
                echo "<th class='action-column'>Actions</th>";
                echo "</tr>";
                echo "</thead>";
                echo "<tbody>";

                while ($volunteer = mysqli_fetch_assoc($viewVolunteer_res)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($volunteer['Name']) . "</td>";
                    echo "<td>" . htmlspecialchars($volunteer['Description']) . "</td>";
                    echo "<td>" . htmlspecialchars($volunteer['Requirements']) . "</td>";
                    echo "<td>" . htmlspecialchars($volunteer['Location']) . "</td>";
                    echo "<td>" . htmlspecialchars($volunteer['Opening Hours']) . "</td>";

                    // Action buttons based on user role
                    echo "<td class='action-buttons'>";
                    if ($user_role === 'admin') {
                        echo "<button onclick=\"location.href='addVolunteer.php?id=" . $volunteer['ID'] . "'\">Edit</button>";
                        echo "<button onclick=\"location.href='deleteVolunteer.php?id=" . $volunteer['ID'] . "'\">Delete</button>";
                    } else {
                        echo "<form method='POST' style='display:inline;'>
                                <input type='hidden' name='volunteer_id' value='" . $volunteer['ID'] . "'>
                                <button type='submit'>Volunteer</button>
                              </form>";
                    }
                    echo "</td>";
                    echo "</tr>";
                }
                echo "</tbody>";
                echo "</table>";
            } else {
                echo "<p>No volunteer opportunities available.</p>";
            }

            mysqli_free_result($viewVolunteer_res);
            ?>
            <div class="button-wrapper">
                <button onclick="location.href='<?php echo $user_role === 'admin' ? 'adminDashboard.php' : 'homepage.php'; ?>'">Back</button>
            </div>
            
            <?php
            if ($user_role === 'admin') {
                echo '<button type="button" onclick="location.href=\'addVolunteer.php\'">Add New Volunteer Opportunity</button>';
            }
            ?>
        </div>
    </div>

    <script>
        // Show the modal if it exists
        document.addEventListener("DOMContentLoaded", function() {
            var modal = document.getElementById('popupModal');
            if (modal) {
                modal.style.display = "block";
            }
        });

        // Close modal function
        function closeModal() {
            var modal = document.getElementById('popupModal');
            if (modal) {
                modal.style.display = "none";
            }
        }
    </script>

    <?php
    include 'footer.php';
    ?>
    
</body>
</html>

