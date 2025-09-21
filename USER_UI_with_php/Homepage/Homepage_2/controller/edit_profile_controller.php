
<?php

$current_user_id = $_SESSION['user_id'] ?? null;

if (!$current_user_id) {
    echo "User not logged in.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_user_info'])) {
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $suffix = $_POST['suffix'];
    $email = $_POST['email_address'];
    $cellphone = $_POST['cellphone_number'];
    $sex = $_POST['sex'];
    $birthdate = $_POST['birthdate'];
    $province = $_POST['address_province'];
    $city = $_POST['address_city_municipality'];
    $barangay = $_POST['address_barangay'];
    $village = $_POST['address_purok_village'];
    $street = $_POST['address_street_address'];

    $stmt = $conn->prepare("
        UPDATE group7_a_accounts SET 
            first_name=?, middle_name=?, last_name=?, suffix=?, 
            email_address=?, cellphone_number=?, sex=?, birthdate=?, 
            address_province=?, address_city_municipality=?, 
            address_barangay=?, address_purok_village=?, address_street_address=?
        WHERE user_id=?
    ");

    $stmt->bind_param("sssssssssssssi", $first_name, $middle_name, $last_name, $suffix,
        $email, $cellphone, $sex, $birthdate,
        $province, $city, $barangay, $village, $street, $current_user_id);

    if ($stmt->execute()) {
        // Redirect back to home (post-edit)
        header("Location: homepage.php");
        exit;
    } else {
        echo "<p style='color: red;'>Error: " . $stmt->error . "</p>";
    }
  
}

// Fetch current user data
$sql = "SELECT * FROM group7_a_accounts WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$result_profile = $stmt->get_result();
$user = $result_profile->fetch_assoc();

?>