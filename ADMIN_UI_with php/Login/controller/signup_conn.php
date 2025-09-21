<?php

  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $first_name = $_POST["first_name"];
      $middle_name = $_POST["middle_name"];
      $last_name = $_POST["last_name"];
      $suffix= $_POST["suffix"];

      $email_address = $_POST["email_address"];
      $phone_number = $_POST["phone_number"];
      $sex = $_POST["sex"];
      
      $address_postal = $_POST["address_postal"];
      $address_province = $_POST["address_province"];
      $address_city_municipality = $_POST["address_city_municipality"];
      $address_barangay = $_POST["address_barangay"];
      $address_purok_village = $_POST["address_purok_village"];
      $address_street_address = $_POST["address_street_address"];


      $password = $_POST["password"];
      $confirm_password = $_POST["confirm_password"];
      $previleges = 0;

    
      $hashed_password = password_hash($password, PASSWORD_BCRYPT);

      /*----------------------------*/
      $check_email = $conn->prepare("SELECT email_address FROM group7_a_accounts WHERE email_address = ?");
      $check_email->bind_param("s", $email_address);
      $check_email->execute();
      $check_email->store_result();
      if ($check_email->num_rows > 0) {
        echo "<script>alert('Error: This email is already registered. Please use another email.'); window.history.back();</script>";
        exit();
      }
      $check_email->close();


      /*----------------------------*/
      $check_phone_number = $conn->prepare("SELECT cellphone_number FROM group7_a_accounts WHERE cellphone_number = ?");
      $check_phone_number->bind_param("s", $phone_number);
      $check_phone_number->execute();
      $check_phone_number->store_result();
      if ($check_phone_number->num_rows > 0) {
        echo "<script>alert('Error: This phone number is already registered. Please use a different phone number.'); window.history.back();</script>";
        exit();  }
      $check_phone_number->close();

        /*----------------------------*/
        $check_password = $conn->prepare("SELECT password FROM group7_a_accounts WHERE password = ?");
        $check_password->bind_param("s", $password);
        $check_password->execute();
        $check_password->store_result();
        if ($check_password->num_rows > 0) {
          echo "<script>alert('Error: This password is already in use. Please choose a different password.'); window.history.back();</script>";
          exit();  }
        $check_password->close();



      if ($password !== $confirm_password) {
        echo "Passwords do not match! Try again.";
      } 
      else{
        $stmt = $conn->prepare("INSERT INTO group7_a_accounts (sex, email_address, password, cellphone_number ,previleges, address_postal, address_province, address_city_municipality, address_barangay, address_purok_village, address_street_address, first_name, middle_name, last_name, suffix) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("ssssissssssssss", $sex, $email_address, $password, $cellphone_number, $previleges, $address_postal, $address_province, $address_city_municipality, $address_barangay, $address_purok_village, $address_street_address, $first_name, $middle_name, $last_name, $suffix);

        $stmt->execute();

        echo "<script>
                  alert('Registration Successful!.'); 
                  window.location.href='../../index.php';
            </script>";
        exit();


      }
    
  }
  $conn->close();

?>