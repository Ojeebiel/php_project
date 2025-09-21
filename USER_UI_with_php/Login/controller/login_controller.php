<?php 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $username = trim($_POST['email_address']);
  $password = $_POST['password'];


  $stmt = $conn->prepare("SELECT user_id, first_name, middle_name, last_name, sex, address_postal, address_province, address_city_municipality, address_barangay, address_purok_village, address_street_address, email_address, password, cellphone_number, previleges FROM group7_a_accounts WHERE email_address = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows > 0) {
    $stmt->bind_result($user_id, $first_name, $middle_name, $last_name, $sex, $address_postal, $address_province, $address_city_municipality, $address_barangay, $address_purok_village, $address_street_address, $email_address, $hashed_password, $cellphone_number, $previleges);
    $stmt->fetch();

    /* echo "Entered Password: " . $password . "<br>";
    echo "Stored Hashed Password: " . $hashed_password . "<br>";*/

    if ($password === $hashed_password) {
        $_SESSION["user_id"] = $user_id;
        $_SESSION["first_name"] = $first_name;
        // $_SESSION["middle_name"] = $middle_name;
        $_SESSION["last_name"] = $last_name;
        $_SESSION["sex"] = $sex;

        $_SESSION["address_postal"] = $address_postal;
        $_SESSION["address_province"] = $address_province;
        $_SESSION["address_city_municipality"] = $address_city_municipality;
        $_SESSION["address_purok_village"] = $address_purok_village;
        $_SESSION["address_street_address"] = $address_street_address;

        $_SESSION["email_address"] = $email_address;
        $_SESSION["hashed_password"] = $hashed_password;
        $_SESSION["cellphone_number"] = $cellphone_number;
        $_SESSION["previleges"] = $previleges;


        header("Location: Homepage/Homepage_2/view/homepage.php");
        exit();
    } else {
      echo "<script>alert('Error: Invalid Password.'); window.history.back();</script>";
      exit();
  
    }
  } 
  else{
    echo "<script>alert('Error: Email Not Found.'); window.history.back();</script>";
    exit();
  }
  $stmt->close();

}

?>