<?php 

    $user_now = $_SESSION["user_id"];

    $result = $mysqli->query(" SELECT a.appointment_id, acc.user_id, CONCAT(acc.first_name, ' ', acc.middle_name, ' ', acc.last_name) AS full_name, a.existing_patient, a.clinic, a.schedule AS schedule, DATE_FORMAT(a.schedule, '%M %e, %Y') AS formatted_schedule, a.reason, acc.sex, acc.cellphone_number, acc.email_address, acc.date_created FROM group7_a_appointments a JOIN group7_a_accounts acc ON a.user_id = acc.user_id WHERE a.doctor_id = $user_now ORDER BY a.schedule ASC ");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['action']) && $_POST['action'] === 'form1') {

            $userID = $_POST['userID'];
            $appointment_id = $_POST['appointment_id'];
            $diagnosis = $_POST['diagnosis'];
            $validity = $_POST['validity'];
            $doctor = $_POST['doctor'];
            $clinic = $_POST['clinic'];

            $medicine = $_POST['medicine'];
            $quantity = $_POST['quantity'];
            $frequency = $_POST['frequency'];
            $note = $_POST['note'];

            $stmt = $mysqli->prepare("INSERT INTO `group7_a_medical_history`(`user_id`, `diagnosis`, `doctor`, `clinic`, `validity`, `appointmentId`)  VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt) {
            $stmt->bind_param("issssi", $userID, $diagnosis, $doctor, $clinic, $validity, $appointment_id);
                if ($stmt->execute()) {
                    $message = "Form 1 submitted!";
                } else {
                    $message = "Error executing query: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $message = "Error preparing query: " . $mysqli->error;
            }

            $medical_history_id = $mysqli->insert_id;

            $stmt2 = $mysqli->prepare("INSERT INTO group7_a_medical_history_prescription( medical_history_id, user_id, medicine_name, quantity, frequency, note, appointmentId) VALUES (?, ?, ?, ?, ?, ?, ?)");
            
            if ($stmt2) {
                $stmt2->bind_param("iissssi", $medical_history_id, $userID, $medicine, $quantity, $frequency, $note, $appointment_id);
                if ($stmt2->execute()) {
                    $message = "Form 2 submitted!";
                } else {
                    $message = "Error executing prescription query: " . $stmt2->error;
                }
                $stmt2->close();
            } else {
                $message = "Error preparing prescription query: " . $mysqli->error;
            }
        }
    }
    
?>