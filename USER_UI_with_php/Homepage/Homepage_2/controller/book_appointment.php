<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_appointment'])) {

    $schedule = $_POST['schedule'];
    $service = $_POST['services']; 
    $reason = $_POST['reason']; 
     
    include __DIR__.'/../model/homepage_model.php';

    $user_id = $_SESSION['user_id'];
    $cellphone_number = $_SESSION["cellphone_number"];
    $sex = $_SESSION["sex"];
    $email_address = $_SESSION["email_address"];

    $sample = "INSERT INTO `group7_a_appointments`(`user_id`, `schedule`, `doctor_id`, `reason` ,`sex`, `cellphone_number`, `email_address`) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sample);
    $stmt->bind_param("isissis", $user_id, $schedule, $service, $reason, $sex, $cellphone_number, $email_address);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    echo "success";
    exit(); // Important to stop further HTML output
  }

?>