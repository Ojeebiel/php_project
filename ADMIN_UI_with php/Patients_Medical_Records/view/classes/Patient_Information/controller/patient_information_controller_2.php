<?php 

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
        $user_id = $_POST['user_id'];

        include __DIR__.'/../model/patient_information_model.php';

        $stmt = $mysqli->prepare("SELECT user_id FROM group7_a_accounts WHERE user_id = ?");
        $stmt->bind_param("s", $user_id);
        $stmt->execute();
        $stmt->bind_result($id111);
        $stmt->close();
        $mysqli->close();
    }

?>