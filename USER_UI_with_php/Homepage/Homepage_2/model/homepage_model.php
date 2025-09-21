<?php 

    $servername = "localhost"; 
    $username = "root";
    $password = "";
    $database = "2300105_group7_a_web_application_database";

    $conn = new mysqli($servername, $username, $password, $database);
    if ($conn->connect_error) {
        http_response_code(500);
        echo "Connection failed: " . $conn->connect_error;
        exit();
    }

?>