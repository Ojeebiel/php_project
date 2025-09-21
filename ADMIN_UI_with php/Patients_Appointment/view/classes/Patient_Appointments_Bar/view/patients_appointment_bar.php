<?php
    $user_id_now = $_SESSION["user_id"];
    include 'classes/Patient_Appointments_Bar/model/patients_appointment_bar_model.php';
    include 'classes/Patient_Appointments_Bar/controller/patients_appointment_bar_controller_2.php';
    include 'classes/Patient_Appointments_Bar/controller/sms_reminder_philsms.php';
    // include 'classes/Patient_Appointments_Bar/controller/sample.php';
    $doctor_first_name = $_SESSION["first_name"];
    $doctor_last_name = $_SESSION["last_name"];
?>

<div class="level_4_sub_container_1_child_section_2">

    <div class="flex">
        <div id="container">
            
        <?php while ($row = $result->fetch_assoc()) { 
            $schedule = $row['schedule'];
            $appointmentId = $row['appointment_id'];
            $userId = $row['user_id'];
            $existingPatient = $row['existing_patient'];
            $clinic = $row['clinic'];
            $reason = $row['reason'];
            $sex = $row['sex'];
            $cellphoneNumber = $row['cellphone_number'];
            $emailAddress = $row['email_address'];
            $doctor_id = $_SESSION["user_id"];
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
                
                <div class="dropdown">
                    <button class="dropdown-button" onclick="toggleDropdown(this)">
                        <img src="../resources/svg/Group 295.svg" alt="">
                    </button>
                    <div class="dropdown-content">

                        <!-- Prescribe Button -->
                            <button onclick="document.getElementById('<?php echo $prescribeModalId; ?>').style.display='block'">
                                Prescribe
                            </button><br>
                            <div id="<?php echo $prescribeModalId; ?>" class="modal_appointments" onclick="this.style.display='none'">
                                <div class="modal-box_appointments" onclick="event.stopPropagation()">
                                    <form method="post" action="">

                                        <input type="hidden" name="action" value="form1">
                                        <input type="hidden" name="userID" value=<?php echo $row['user_id'] ?>>
                                        <input type="hidden" name="appointment_id" value=<?php echo $row['appointment_id'] ?>>

                                        <label>Diagnosis:</label>
                                        <input type="text" name="diagnosis" required>

                                        <label>Medicine:</label>
                                        <input type="text" name="medicine" required>

                                        <label>Quantity:</label>
                                        <input type="text" name="quantity" required>

                                        <label>Frequency:</label>
                                        <input type="text" name="frequency" required>

                                        <label>Note:</label>
                                        <input type="text" name="note" required>

                                        <label>Validity:</label>
                                        <input type="date" name="validity" required>

                                        <input type="hidden" name="doctor" value="<?php echo 'Dr. ' . $doctor_first_name . ' ' . $doctor_last_name; ?>">

                                        <label>Clinic:</label>
                                        <input type="text" name="clinic" required> 
                            
                                        <input type="submit" value="Submit Form 1">

                                    </form>
                                </div>
                            </div>
                        <!-- Prescribe Button -->

                        <!-- Follow-up Button -->    
                            <button onclick="document.getElementById('<?php echo $followupModalId; ?>').style.display='block'">
                                Follow-up
                            </button>

                            <form method="post" style="margin-bottom: 0px;">

                                <input type="hidden" id="cell_number" name="cell_number" value="<?php echo $row['cellphone_number'] ?>">
                                <input type="hidden" id="message" name="message" value="Hello <?php echo $row['full_name']; ?> just a reminder of your appointment on <?php echo $row['formatted_schedule']; ?>, thank you.">
                                <button type="submit" name="send_sms">Send SMS</button>

                            </form>

                            <div id="<?php echo $followupModalId; ?>" class="modal_appointments" onclick="this.style.display='none'">
                                <div class="modal-box_appointments" onclick="event.stopPropagation()">
                                    <form onsubmit="event.preventDefault();">

                                        <input type="hidden" name="action" value="followup">
                                        <label for="<?php echo $followupInputId; ?>">Select follow-up date:</label>
                                        <input type="date" name="followupDate" id="<?php echo $followupInputId; ?>" required>
                                        <input type="hidden" name="appointmentId" value="<?php echo $appointmentId; ?>">
                                        <input type="hidden" name="userId" value="<?php echo $userId; ?>">
                                        <input type="hidden" name="existingPatient" value="<?php echo $existingPatient; ?>">
                                        <input type="hidden" name="clinic" value="<?php echo $clinic; ?>">
                                        <input type="hidden" name="reason" value="<?php echo $reason; ?>">
                                        <input type="hidden" name="sex" value="<?php echo $sex; ?>">
                                        <input type="hidden" name="cellphoneNumber" value="<?php echo $cellphoneNumber; ?>">
                                        <input type="hidden" name="emailAddress" value="<?php echo $emailAddress; ?>">
                                        <input type="hidden" name="doctor_id" value="<?php echo $doctor_id; ?>">

                                        <br>
                                        <button type="button"
                                            onclick="submitFollowUpDate(
                                                '<?php echo $followupInputId; ?>',
                                                '<?php echo $appointmentId; ?>',
                                                '<?php echo $userId; ?>',
                                                '<?php echo $existingPatient; ?>',
                                                '<?php echo $clinic; ?>',
                                                '<?php echo $reason; ?>',
                                                '<?php echo $sex; ?>',
                                                '<?php echo $cellphoneNumber; ?>',
                                                '<?php echo $emailAddress; ?>',
                                                '<?php echo $doctor_id; ?>',
                                                '<?php echo $responseId; ?>'
                                            )">Submit</button>

                                        <p id="<?php echo $responseId; ?>"></p>

                                        <button type="button" onclick="document.getElementById('<?php echo $followupModalId; ?>').style.display='none'">Close</button>
                                    </form>
                                </div>
                            </div>
                        <!-- Follow-up Button -->

                        <!-- Delete Button -->
                            <button onclick="sendAction(<?php echo $row['appointment_id']; ?>, <?php echo $userId; ?>, <?php echo $doctor_id; ?>, '<?php echo $schedule ?>', 'delete')">Delete</button><br>
                        <!-- Delete Button -->

                        <!-- Finish Appointment Button -->
                            <button onclick="sendAction(<?php echo $row['appointment_id']; ?>, <?php echo $userId; ?>, <?php echo $doctor_id; ?>, '<?php echo $schedule ?>', 'finish')">Finish</button><br>
                            <script src="classes/Patient_Appointments_Bar/view/sendAction.js"></script>
                        <!-- Finish Appointment Button -->
                    </div>
                </div>
            </div>

            <!-- Patient Name -->
            <div class="level_5_sub_container_1_child_section_2_item_2"> 
                <?php echo $row['full_name']; ?>
            </div>

            <!-- Appointment Date -->
            <div class="level_5_sub_container_1_child_section_2_item_3">
                <div>
                    Booked: <br> <?php echo $row['schedule']; ?>
                </div>
                <button class="level_6_sub_container_1_child_section_2_item_1_button_1" onclick="loadPatientInfo('<?php echo $row['user_id']; ?>')"><img src="../resources/svg/Vector2.svg" alt="" id="right_arrow">
                </button>
                <script src="classes/Patient_Appointments_Bar/view/loadPatientInfo.js"></script>
            </div>
        </div>

        <?php } ?>

        <script src="classes/Patient_Appointments_Bar/view/submitPrescription.js"></script>
        <script src="classes/Patient_Appointments_Bar/view/submitFollowUpDate.js"></script>
        <script src="classes/Patient_Appointments_Bar/view/toggleDropdown.js"></script>
        <script src="classes/Patient_Appointments_Bar/view/addEventListener.js"></script>

        </div>
    </div>
</div>
