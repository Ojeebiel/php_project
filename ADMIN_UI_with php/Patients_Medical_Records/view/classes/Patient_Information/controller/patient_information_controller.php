<?php

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['user_id'], $_POST['appointment_id'])) {
            $user_id        = $_POST['user_id'];
            $appointment_id = $_POST['appointment_id'];
        }
    }

    include __DIR__.'/../model/patient_information_model.php';

    if (!isset($user_id)) {
        $defaultResult = $mysqli->query("SELECT user_id, appointment_id FROM `group7_a_finished_appointments` ORDER BY `schedule` ASC LIMIT 1");
        if ($defaultResult && $defaultRow = $defaultResult->fetch_assoc()) {
            $user_id = $defaultRow['user_id'];
            $appointment_id = $defaultRow['appointment_id'];

        } else {
            die("No appointments found.");
        }
    }

    $result = $mysqli->query("
        SELECT 
            fa.appointment_id, 
            fa.user_id, 
            CONCAT(acc.first_name, ' ', acc.middle_name, ' ', acc.last_name) AS full_name, 
            fa.schedule,  
            acc.sex, 
            acc.cellphone_number, 
            acc.email_address, 
            fa.appointment_finished_date, 
            acc.birthdate, 
            acc.cellphone_number 
        FROM group7_a_finished_appointments fa 
        JOIN group7_a_accounts acc ON fa.user_id = acc.user_id 
        WHERE fa.user_id = $user_id
        LIMIT 1
    ");

    $result1 = $mysqli->query("
        SELECT 
            mh.medical_history_id, 
            mh.user_id, 
            mh.diagnosis, 
            mh.doctor, 
            mh.clinic, 
            mh.validity, 
            mh.date_created, 
            p.id AS prescription_id, 
            p.medicine_name, 
            p.quantity, 
            p.frequency, 
            p.note 
        FROM group7_a_medical_history mh 
        JOIN group7_a_medical_history_prescription p 
        ON mh.medical_history_id = p.medical_history_id AND mh.user_id = p.user_id 
        WHERE mh.user_id = $user_id AND mh.appointmentId = $appointment_id 
        ORDER BY mh.medical_history_id DESC");

?>