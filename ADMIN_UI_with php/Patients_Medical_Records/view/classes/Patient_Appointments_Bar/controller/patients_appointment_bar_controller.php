<?php

    include __DIR__.'/../model/patients_appointment_bar_model_2.php';

    if (isset($_POST['id'], $_POST['user_id'], $_POST['action'])) {
        $id = intval($_POST['id']);
        $user_id = intval($_POST['user_id']);
        $action = $_POST['action'];
        

        if ($action === 'delete') {
            $conn->query("DELETE FROM group7_a_finished_appointments WHERE appointment_id = $id");
            echo "Item deleted.";
        } 
        else {
            //echo "Invalid action.";
        }
    }
    $conn->close();

?>
