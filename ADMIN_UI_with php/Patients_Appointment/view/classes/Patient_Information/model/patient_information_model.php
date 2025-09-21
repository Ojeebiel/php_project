<?php 

    $mysqli = new mysqli("localhost", "root", "", "2300105_group7_a_web_application_database");
    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    } 
        
?>