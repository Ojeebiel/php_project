<?php
session_start();
include '../controller/session.php';
include '../model/dbconn.php';
include __DIR__.'/../controller/patients_appointment_controller.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Squada+One&display=swap" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Ubuntu&display=swap" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="template.css">
        <script src="template.js"></script>
    </head>
    <body>
        <div class="level_1_container_1">
            
            <!-- Left Navbar -->
            <?php include 'classes/Navigation_Bar/navbar.php' ?>
        
            <div class="level_2_sub_container_1">

                <!-- Upper Navbar -->
                <?php include 'classes//Navigation_Bar_2/navbar.php' ?>

                <div class="level_3_sub_container_1_parent_section_2">

                    <!-- Patient Appoinments Scroll Bar -->
                    <?php include 'classes/Patient_Appointments_Bar/view/patients_appointment_bar.php' ?>

                    <!-- Patient Information -->
                    <?php include 'classes/Patient_Information/view/patient_information.php' ?>
                        
                </div>
            </div>       
        </div>
    </body>
</html>