<?php 

    $user_now = $_SESSION["user_id"];
    $result = $mysqli->query("
        SELECT 
            app.appointment_id, 
            acc.user_id, 
            CONCAT(acc.first_name, ' ', acc.middle_name, ' ', acc.last_name) AS full_name, 
            app.schedule, 
            acc.sex, 
            acc.cellphone_number, 
            acc.email_address, 
            DATE(app.appointment_finished_date) AS finished_date, 
            TIME(app.appointment_finished_date) AS finished_time 
        FROM group7_a_finished_appointments app 
        JOIN group7_a_accounts acc ON acc.user_id = app.user_id 
        WHERE app.doctor_id = $user_now 
        ORDER BY app.appointment_finished_date ASC
    ");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['action']) && $_POST['action'] === 'form1') {
            
            $userID = $_POST['userID'];
            $diagnosis = $_POST['diagnosis'];
            $validity = $_POST['validity'];
            $doctor = $_POST['doctor'];
            $clinic = $_POST['clinic'];
            $medicine = $_POST['medicine'];
            $quantity = $_POST['quantity'];
            $frequency = $_POST['frequency'];
            $note = $_POST['note'];

            $stmt = $mysqli->prepare("INSERT INTO `group7_a_medical_history`(`user_id`, `diagnosis`, `doctor`, `clinic`, `validity`)  VALUES (?, ?, ?, ?, ?)");
            if ($stmt) {
            $stmt->bind_param("issss", $userID, $diagnosis, $doctor, $clinic, $validity);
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

            $stmt2 = $mysqli->prepare("INSERT INTO group7_a_medical_history_prescription( medical_history_id, user_id, medicine_name, quantity, frequency, note ) VALUES (?, ?, ?, ?, ?, ?)");
            
            if ($stmt2) {
                $stmt2->bind_param("iissss", $medical_history_id, $userID, $medicine, $quantity, $frequency, $note);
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