<?php

function doDB(){

    global $mysqli;

    $mysqli = mysqli_connect("localhost", "root", "", "feedbackdb");

    if(mysqli_connect_errno()){
        echo "Connect failed: " . mysqli_connect_error();
        exit();
    }
    else{
        // echo "Connection success!";
    }
}

?>