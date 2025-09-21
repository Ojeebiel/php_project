<?php
    include __DIR__.'/../model/patients_appointment_bar_model.php';
    include __DIR__.'/../controller/patients_appointment_bar_controller_2.php';
    include __DIR__.'/../controller/sms_reminder_philsms.php';
    $user_id_now = $_SESSION["user_id"];
?>

<div class="level_4_sub_container_1_child_section_2">
    
    <form action="##" class="form_searchbar">
        <input type="text" placeholder="Search..." name="search" class="searchbar"> 
        <button>
            <img src="../resources/svg/Vector1.svg">
        </button>  
    </form>

    <div class="flex">
        <div id="container">
            
        <?php while ($row = $result->fetch_assoc()) { 
            $appointmentId = $row['appointment_id'];
            $userId = $row['user_id'];
            $sex = $row['sex'];
            $cellphoneNumber = $row['cellphone_number'];
            $emailAddress = $row['email_address'];
            $prescribeModalId = "prescribeModal_" . $appointmentId;
            $prescribeInputId = "prescription_" . $appointmentId;
            $medicineId = "medicine_" . $appointmentId;
            $quantityId = "quantity_" . $appointmentId;
            $frequencyId = "frequency_" . $appointmentId;
            $validityId = "validity_" . $appointmentId;
            $doctorId = "doctor_" . $appointmentId;
            $clinicId = "clinic_" . $appointmentId;
            $followupModalId  = "followupModal_" . $appointmentId;
            $followupInputId  = "followupDate_" . $appointmentId;
            $responseId = "responseMessage_" . $appointmentId;
        ?>

            <div class="dynamic_div_container">
                <div class="level_5_sub_container_1_child_section_2_item_1">
                    <img src="../resources/cenald.png" alt="" class="level_6_sub_container_1_child_section_2_item_1_image_1">
                    
                    <!-- Here -->
                
                    <div class="dropdown">
                        <button class="dropdown-button" onclick="toggleDropdown(this)">
                            <img src="../resources/svg/Group 295.svg" alt="">
                        </button>
                        <div class="dropdown-content">

                            <button onclick="sendAction(<?php echo $row['appointment_id']; ?>, <?php echo $user_id_now; ?>, 'delete')">Delete</button><br>
                            <script src="classes/Patient_Appointments_Bar/view/sendAction.js"></script>

                        </div>
                    </div>
                </div>

                <!-- Patient Name -->
                <div class="level_5_sub_container_1_child_section_2_item_2"> 
                    <?php echo $row['full_name'] ?>
                </div>

                <div class="level_5_sub_container_1_child_section_2_item_3">
                    <div>
                        <br>
                        <div>Check-up Date: <?php echo $row['finished_date'] ?></div> <br>
                        <div>Check-up Time: <?php echo $row['finished_time'] ?></div>
                    </div>
                    
                <button class="level_6_sub_container_1_child_section_2_item_1_button_1" onclick="loadPatientInfo('<?php echo $row['user_id']; ?>', '<?php echo $row['appointment_id'] ?>')">
                    <img src="../resources/svg/Vector2.svg" alt="" id="right_arrow">
                </button>               
                <script src="classes/Patient_Appointments_Bar/view/loadPatientInfo.js"></script>

                </div>
            </div>

        <?php } ?>
    
        <script src="classes/Patient_Appointments_Bar/view/toggleDropdown.js"></script>
        <script src="classes/Patient_Appointments_Bar/view/addEventListener.js"></script>

        </div>
    </div>
</div>
