<?php 
    
    $conn = new mysqli("localhost", "root", "", "2300105_group7_a_web_application_database");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
?>