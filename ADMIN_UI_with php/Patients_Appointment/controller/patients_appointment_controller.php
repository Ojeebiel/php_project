<?php 

    include __DIR__.'/../model/dbconn.php';

    $sql = "SELECT * FROM group7_a_appointments";
    $result = $conn->query($sql);

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    $conn->close();

    $json_data = json_encode($data);

?>