<?php
include 'session.php';
include 'checklogin.php';
include 'header.php';
require 'database.php';
doDB();

$username = $_SESSION['Username'];
$emailAddress = $_SESSION['EmailAddress'];
$homeAddress = $_SESSION['HomeAddress'];

// Initialize variables for form fields
$foodDescription = '';
$quantity = '';
$weight = '';
$expiryDate = '';
$pickupDate = '';
$pickupTime = '';
$isEdit = false; // Flag to indicate edit mode

// Determine where to redirect on back button click
$redirectBack = 'homepage.php'; // Default redirect
if (isset($_GET['from']) && $_GET['from'] === 'history') {
    $redirectBack = 'donationHistory.php';
}

// Check if an ID is passed for editing
if (isset($_GET['id'])) {
    $donationID = intval($_GET['id']);
    $isEdit = true;

    // Fetch the existing donation data
    $query = "SELECT `Food Description`, `Quantity`, `Weight`, `Expiry Date`, `Pickup Date`, `Pickup Time` 
              FROM food_donations 
              WHERE ID = $donationID AND Username = '$username'";
    $result = mysqli_query($mysqli, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $donation = mysqli_fetch_assoc($result);

        // Pre-fill form fields
        $foodDescription = $donation['Food Description'];
        $quantity = $donation['Quantity'];
        $weight = $donation['Weight'];
        $expiryDate = $donation['Expiry Date'];
        $pickupDate = $donation['Pickup Date'];
        $pickupTime = $donation['Pickup Time'];
    } else {
        echo "No donation record found for the specified ID.";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isEdit ? "Edit Your Donation" : "Donate Your Food!"; ?></title>
    <link rel="stylesheet" href="css/donatefoodstyle.css">
</head>
<body>
    <div class ='main'>
<form method="POST" action="donateFood.php">
    <h2><?php echo $isEdit ? "Edit Your Donation" : "Donate Your Food!"; ?></h2>
    <input type="hidden" name="donationID" value="<?php echo $isEdit ? htmlspecialchars($donationID) : ''; ?>">

    <label for="username">Username:</label>
    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" readonly>
    <br>

    <label for="email">Email Address:</label>
    <input type="email" id="emailAddress" name="emailAddress" value="<?php echo htmlspecialchars($emailAddress); ?>" readonly>
    <br>

    <label for="address">Home Address:</label>
    <input type="address" id="homeAddress" name="homeAddress" value="<?php echo htmlspecialchars($homeAddress); ?>" readonly>
    <br>

    <label for="foodDescription">Describe the food you're planning to donate:</label>
    <br>
    <textarea id="foodDescription" name="foodDescription" rows="2" cols="35" placeholder="A carton of eggs" required><?php echo htmlspecialchars($foodDescription); ?></textarea>
    <br>

    <label for="quantity/weight">Quantity/Approximate Weight:</label>
    <input type="number" id="quantity" name="quantity" min="1" placeholder="Eg. 5" value="<?php echo htmlspecialchars($quantity); ?>" required>
    <select id="weight" name="weight" required>
        <option value="" disabled>Select</option>
        <option value="grams" <?php if ($weight == 'grams') echo 'selected'; ?>>Grams</option>
        <option value="kilograms" <?php if ($weight == 'kilograms') echo 'selected'; ?>>Kilograms</option>
        <option value="bags" <?php if ($weight == 'bags') echo 'selected'; ?>>Bags</option>
        <option value="cartons" <?php if ($weight == 'cartons') echo 'selected'; ?>>Cartons</option>
        <option value="boxes" <?php if ($weight == 'boxes') echo 'selected'; ?>>Boxes</option>
        <option value="packets" <?php if ($weight == 'packets') echo 'selected'; ?>>Packets</option>
        <option value="cans" <?php if ($weight == 'cans') echo 'selected'; ?>>Cans</option>
        <option value="units" <?php if ($weight == 'units') echo 'selected'; ?>>Units</option>
    </select>
    <br>

    <label for="expiryDate">Expiry Date (if applicable):</label>
    <input type="date" id="expiryDate" name="expiryDate" value="<?php echo htmlspecialchars($expiryDate); ?>">
    <br>

    <label for="pickupDate/Time">Choose a time for us to come pickup the food:</label>
    <br>
    <label for="pickupDate">Date:</label>
    <input type="date" id="pickupDate" name="pickupDate" value="<?php echo htmlspecialchars($pickupDate); ?>" required>
    <label for="pickupTime">Time:</label>
    <input type="time" id="pickupTime" name="pickupTime" value="<?php echo htmlspecialchars($pickupTime); ?>" required>
    <br>

    <input type="checkbox" id="foodIsSafe" name="foodIsSafe" value="yes" required>
    <label for="foodIsSafe">I confirm that the food I'm donating is safe for consumption.</label>
    <br>

    <button type="button" onclick="location.href='<?php echo $redirectBack; ?>'">Back</button>
    <button type="submit"><?php echo $isEdit ? "Update" : "Submit"; ?></button>

    

</form>
    </div>

    <?php
    include 'footer.php';
    ?>
    
</body>
</html>

<?php
if ($_POST) {
    $safe_foodDescription = mysqli_real_escape_string($mysqli, $_POST['foodDescription']);
    $safe_quantity = mysqli_real_escape_string($mysqli, $_POST['quantity']);
    $safe_weight = mysqli_real_escape_string($mysqli, $_POST['weight']);
    $safe_expiryDate = mysqli_real_escape_string($mysqli, $_POST['expiryDate']);
    $safe_pickupDate = mysqli_real_escape_string($mysqli, $_POST['pickupDate']);
    $safe_pickupTime = mysqli_real_escape_string($mysqli, $_POST['pickupTime']);
    $status = "Pending";

    if (isset($_POST['donationID']) && !empty($_POST['donationID'])) {
        // Update existing record
        $donationID = intval($_POST['donationID']);
        $query = "UPDATE food_donations 
                  SET `Food Description` = '$safe_foodDescription', `Quantity` = '$safe_quantity', 
                      `Weight` = '$safe_weight', `Expiry Date` = '$safe_expiryDate', 
                      `Pickup Date` = '$safe_pickupDate', `Pickup Time` = '$safe_pickupTime' 
                  WHERE ID = $donationID AND Username = '$username'";
    } else {
        // Insert new record
        $query = "INSERT INTO food_donations (`Username`, `Email Address`, `Home Address`, `Food Description`, 
                                              `Quantity`, `Weight`, `Expiry Date`, `Pickup Date`, `Pickup Time`, `Status`) 
                  VALUES ('$username', '$emailAddress', '$homeAddress', '$safe_foodDescription', 
                          '$safe_quantity', '$safe_weight', '$safe_expiryDate', 
                          '$safe_pickupDate', '$safe_pickupTime', '$status')";
    }

    $result = mysqli_query($mysqli, $query);

    if ($result) {
        if (isset($_POST['donationID']) && !empty($_POST['donationID'])) {
            // Alert for updating donation
            echo "<script>
                    alert('Food Donation updated successfully!');
                    window.location.href = 'donationHistory.php';
                  </script>";
        } else {
            // Alert for submitting a new donation
            echo "<script>
                    alert('Food Donation submitted successfully!');
                    window.location.href = 'donationHistory.php';
                  </script>";
        }
        exit;
    } else {
        die("Error: " . mysqli_error($mysqli));
    }
}
?>
