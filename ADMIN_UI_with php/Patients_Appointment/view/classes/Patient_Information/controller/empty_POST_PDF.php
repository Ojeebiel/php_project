<?php 

    if (isset($_GET['userID']) && isset($_GET['AppointmentID'])) {
        $user_id = $_GET['userID']; 
        $medical_history_id = $_GET['AppointmentID'];

        include __DIR__.'/../model/patient_information_model.php';

        $result1 = $mysqli->query("SELECT mh.medical_history_id, mh.user_id, mh.diagnosis, mh.doctor, mh.clinic, mh.validity, mh.date_created, mh.signature_image, p.id AS prescription_id, p.medicine_name, p.quantity, p.frequency, p.note FROM group7_a_medical_history mh JOIN group7_a_medical_history_prescription p ON mh.medical_history_id = p.medical_history_id AND mh.user_id = p.user_id WHERE mh.user_id = $user_id AND mh.medical_history_id = $medical_history_id ORDER BY mh.medical_history_id DESC");
        
        $row             = $result1->fetch_assoc(); 
        $textAreaContent = $row['diagnosis'];
        $content         = $row['medicine_name'];
        $content_2       = $row['quantity'];
        $content_3       = $row['frequency'];
        $content_4       = $row['note'];
        $content_5       = $row['medical_history_id'];
        $content_6       = $row['date_created'];
        $content_7       = $row['validity'];
        $content_8       = $row['doctor'];
        $content_9       = $row['clinic'];
    }

?>