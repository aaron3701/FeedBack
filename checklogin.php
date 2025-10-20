<?php
if (!isset($_SESSION['Username'])) {
    echo "<script>
        alert('Please Log in First.');
        window.location.href = 'login.php';
    </script>";
    exit();
}
?>