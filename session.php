<?php
// Start the session
session_start();

// Set session timeout limit 
$timeout_duration = 600; 

// Check if last activity time is set
if (isset($_SESSION['last_activity'])) {
    $elapsed_time = time() - $_SESSION['last_activity'];
    
    // If the elapsed time exceeds the timeout duration, destroy the session and redirect to login page
    if ($elapsed_time > $timeout_duration) {
        session_unset(); // Clear session data
        session_destroy(); // Destroy the session
        echo "
            <script>
                alert('You have been logged out due to inactivity. Please log in again.');
                window.location.href = 'login.php';
            </script>
        ";
        exit();
    }
}

// Update last activity time
$_SESSION['last_activity'] = time();
?>
