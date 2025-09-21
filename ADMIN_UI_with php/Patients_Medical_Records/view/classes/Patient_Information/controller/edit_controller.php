<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
        $id = intval($_POST['medical_history_id']);
        $medicine_name = trim($_POST['medicine_name']);
        $diagnosis = trim($_POST['diagnosis']);
        $quantity = trim($_POST['quantity']);
        $frequency = trim($_POST['frequency']);
        $note = trim($_POST['note']);
        $date_created = trim($_POST['date_created']);
        $validity = trim($_POST['validity']);
        $doctor = trim($_POST['doctor']);
        $doctorclinic = trim($_POST['clinic']);

        include __DIR__.'/../model/patient_information_model.php';

        // Here (Will update the query)
        $stmt = $conn->prepare("UPDATE `group7_a_medical_history` SET `diagnosis`= ?,`doctor`= ?,`clinic`= ?,`validity`= ?,`date_created`= ? WHERE medical_history_id = ?");
        $stmt->bind_param("sssssi", $diagnosis, $doctor, $doctorclinic, $validity, $date_created, $id);

        $stmt2 = $conn->prepare("UPDATE `group7_a_medical_history_prescription` SET `medicine_name`= ?,`quantity`= ?,`frequency`= ?,`note`= ? WHERE medical_history_id = ?");
        $stmt2->bind_param("ssssi", $medicine_name, $quantity, $frequency, $note, $id);

        if ($stmt->execute() && $stmt2->execute()) {
            echo "<script>
                    alert('Medicine updated successfully!');
                    window.location.href = '?view=1';
                </script>";

        } else {
            echo "<p>Error updating record: " . $stmt->error . "<br>" . $stmt2->error . "</p>";
        }

        $stmt->close();
        $stmt2->close();
        $conn->close();
    }
?>