<?php
$servername = "localhost";
$username = "root";
$password = "";     
$database = "2300105_group7_a_web_application_database"; 
$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// $sql = "SELECT * FROM group7_a_appointments";
// $result = $conn->query($sql);

// $data = [];
// while ($row = $result->fetch_assoc()) {
//     $data[] = $row;
// }

// $conn->close();

// $json_data = json_encode($data);
?>