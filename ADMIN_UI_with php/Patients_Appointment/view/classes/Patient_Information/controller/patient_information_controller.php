<?php

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
        $user_id = $_POST['user_id'];
    }

    include __DIR__.'/../model/patient_information_model.php';

    // If $user_id is not set from POST, get the default earliest appointment
    if (!isset($user_id)) {
        $defaultResult = $mysqli->query("SELECT user_id FROM `group7_a_appointments` ORDER BY `schedule` ASC LIMIT 1");
        if ($defaultResult && $defaultRow = $defaultResult->fetch_assoc()) {
            $user_id = $defaultRow['user_id'];
        } else {
            die("No appointments found.");
        }
    }

    $result = $mysqli->query("
        SELECT 
            a.appointment_id, 
            a.user_id, 
            CONCAT(acc.first_name, ' ', acc.middle_name, ' ', acc.last_name) AS full_name, 
            a.existing_patient, 
            a.clinic, 
            a.schedule, 
            a.reason, 
            a.sex, 
            a.cellphone_number, 
            a.email_address, 
            a.date_created, 
            acc.birthdate, 
            acc.cellphone_number 
        FROM group7_a_appointments a 
        JOIN group7_a_accounts acc ON a.user_id = acc.user_id 
        WHERE a.user_id = $user_id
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
        WHERE mh.user_id = $user_id 
        ORDER BY mh.medical_history_id DESC
    ");

?>