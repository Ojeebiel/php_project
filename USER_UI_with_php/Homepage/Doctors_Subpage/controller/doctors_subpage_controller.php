<?php 

    $service = $_POST['services'];
    include __DIR__.'/../model/doctor_subpage_model.php';

    $sql = "select s.specialty from group7_a_accounts as acc join group7_a_doctor_specialty as s on s.user_id = acc.user_id where acc.user_id = '$service';";
    $result = $conn->query($sql);

    $sql2 = "select c.certification from group7_a_accounts as acc join group7_a_certifications as c on c.user_id = acc.user_id  where acc.user_id = '$service';";
    $result2 = $conn->query($sql2);

    $sql3 = "select a.affiliation from group7_a_accounts as acc join group7_a_affiliations as a on a.user_id = acc.user_id  where acc.user_id = '$service';";
    $result3 = $conn->query($sql3);

    $sql4 = "select f.question, f.answer from group7_a_accounts as acc join group7_a_faqs as f on f.user_id = acc.user_id where acc.user_id = '$service';";
    $result4 = $conn->query($sql4);

    $sql5 = "select e.experience from group7_a_accounts as acc join group7_a_experience as e on e.user_id = acc.user_id where acc.user_id = '$service';";
    $result5 = $conn->query($sql5);

    $sql6 = "select CONCAT(first_name, ' ', middle_name, ' ', last_name) as full_name from group7_a_accounts where user_id = '$service';";
    $result6 = $conn->query($sql6);

    $sql7 = "SELECT ci.clinic_name, ci.clinic_address, ci.clinic_fee FROM group7_a_clinic_info as ci JOIN group7_a_accounts as acc ON acc.user_id = ci.user_id where ci.user_id = '$service';";
    $result7 = $conn->query($sql7);


?>
