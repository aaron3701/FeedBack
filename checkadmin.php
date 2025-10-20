<?php
//Check if UserRole is set and is admin
if (!isset($_SESSION['UserRole']) || $_SESSION['UserRole'] !== 'admin') {
    echo "<script>
        alert('This page is only accessible to admins.');
        window.location.href = 'login.php';
    </script>";
}

?>