<?php

// $conn = new mysqli("localhost", "root", "", "2300105_group7_a_web_application_database");
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }

include __DIR__.'/../model/patient_appointment_bar_model_2.php';

if (isset($_POST['id'], $_POST['user_id'], $_POST['doctor_id'], $_POST['schedule'], $_POST['action'])) {
    $id = intval($_POST['id']);
    $user_id = intval($_POST['user_id']);
    $doctor_id = intval($_POST['doctor_id']);
    $schedule = ($_POST['schedule']);
    $action = $_POST['action'];

    echo $schedule;
    

    if ($action === 'delete') {
        $conn->query("DELETE FROM group7_a_appointments WHERE appointment_id = $id");
        echo "Item deleted.";
    } 

    
    
    elseif ($action === 'finish') {

        $stmt = $conn->prepare("INSERT INTO `group7_a_finished_appointments` (`appointment_id`, `doctor_id`, `user_id`, `schedule`) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $id, $doctor_id, $user_id, $schedule);

        if ($stmt->execute()) {
            $deleteStmt = $conn->prepare("DELETE FROM `group7_a_appointments` WHERE `appointment_id` = ?");
            $deleteStmt->bind_param("i", $id);
             if ($deleteStmt->execute()) {
                echo "finish";
            } else {
                echo "Error deleting from appointments: " . $deleteStmt->error;
            }
                $deleteStmt->close();


            echo "finish";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
        
        // $conn->query("UPDATE your_table SET status = 'finished' WHERE id = $id");
        // INSERT INTO `group7_a_finished_appointments`(`appointment_id`, `user_id`, `existing_patient`, `clinic`, `schedule`, `reason`, `sex`, `cellphone_number`, `email_address`, `date_created`) VALUES ('[value-1]','[value-2]','[value-3]','[value-4]','[value-5]','[value-6]','[value-7]','[value-8]','[value-9]','[value-10]')

        echo "finish";
    } 
    
    else {
        echo "Invalid action.";
    }
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST['action'] ?? '';

    if ($action === 'followup') {
        // 👇 Follow-up logic
        $appointmentId = $_POST['appointmentId'];
        $userId = $_POST['userId'];
        $existingPatient = $_POST['existingPatient'];
        $clinic = $_POST['clinic'];
        $reason = 'FOLLOW-UP CHECK-UP: ' . $_POST['reason'];
        $sex = $_POST['sex'];
        $cellphoneNumber = $_POST['cellphoneNumber'];
        $emailAddress = $_POST['emailAddress'];
        $doctor_id = $_POST['doctor_id'];
        $date = $_POST['followupDate'];

        if (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $date)) {
            echo "Invalid date format.";
            exit;
        }

        $stmt = $conn->prepare("INSERT IGNORE INTO `group7_a_appointments` (`user_id`, `existing_patient`, `clinic`, `schedule`, `reason`, `sex`, `cellphone_number`, `email_address`, `doctor_id`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissssssi", $userId, $existingPatient, $clinic, $date, $reason, $sex, $cellphoneNumber, $emailAddress, $doctor_id);

        if ($stmt->execute()) {
            echo "Follow-up date submitted successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }

    else {
        echo "Invalid action.";
    }
}


$conn->close();
?>
