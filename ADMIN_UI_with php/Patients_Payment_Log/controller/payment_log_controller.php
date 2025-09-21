<?php

    include __DIR__.'/../model/payment_log_model.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['form_type'] === 'payment_log') {
        
        // Get form data
        $patient_name = $_POST['patient_name'];
        $description = $_POST['description'];
        $amount_credit = $_POST['amount_credit'];
        $reference_no = $_POST['reference_no'];
        $payment_mode = $_POST['payment_mode'];

        // Insert query
        $sql = "INSERT INTO group7_a_payment_logs (patient_name, description, amount_credit, reference_no, payment_mode)
                VALUES ('$patient_name', '$description', '$amount_credit', '$reference_no', '$payment_mode')";

        if ($conn->query($sql) === TRUE) {
            header("Location: " . 'template.php');
            exit();
        } else {
            echo "<p style='color: red;'>Error: " . $conn->error . "</p>";
        }

    }

    $result = $conn->query("
        SELECT 
            id,
            patient_name,
            DATE_FORMAT(date_time, '%Y-%m-%d') AS date_only,
            DATE_FORMAT(date_time, '%h:%i %p') AS time_only,
            description,
            amount_credit,
            reference_no,
            payment_mode
        FROM group7_a_payment_logs
    ");

    $conn->close();

    include __DIR__.'/../model/payment_log_model.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['form_type'] === 'delete_payment') {
        $id = $_POST['id'];
        $delete_sql = "DELETE FROM group7_a_payment_logs WHERE id = $id";
        $conn->query($delete_sql);
        header("Location: " . 'template.php'); // avoid resubmission on refresh
        exit();
    }

?>