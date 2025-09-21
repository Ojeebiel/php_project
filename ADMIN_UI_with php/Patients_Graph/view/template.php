<?php
session_start();
?>

<?php
// include '../controller/session.php';
include '../model/dbconn.php'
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
        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Assistant&display=swap" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


        
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="template.css">
        <!-- <link rel="stylesheet" href="template2.css"> -->
        <script src="template.js"></script>
        <style>
            #myChart2{
                height: 100% !important;
                width: 100% !important;
            }
            .container111{
                font-size: large;
                margin-top: 10px;
                border: 1px black solid;
                height: 50vh;
                width: 25vw;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                background-color:white;
            }
        </style>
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
                            <!-- <?php include 'classes/Patient_Appointments_Bar/patients_appointment_bar.php' ?> -->


                            <?php include 'classes/Patient_Information/view/patient_information.php' ?>
                             
                     
                        </div>
                    </div>
           
            </div>
         

    </body>
    
<!-- <script>
    let data = <?php echo $json_data; ?>;
</script>

<script src="classes/Patient_Appointments_Bar/template1.js"></script> -->
</html>