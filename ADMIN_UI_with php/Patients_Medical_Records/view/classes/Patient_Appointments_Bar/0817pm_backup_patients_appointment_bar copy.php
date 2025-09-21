<?php
    include 'model/patients_appointment_bar_model.php';
    include 'controller/patients_appointment_bar_controller_2.php';
?>

<?php
    include "controller/sms_reminder_philsms.php";
    include 'controller/sample.php';
?>

<?php

$user_id_now = $_SESSION["user_id"];

echo $user_id_now;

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
            
            // $appointmentId = $row['appointment_id'];
            // $userId = $row['user_id'];
            // $existingPatient = $row['existing_patient'];
            // $clinic = $row['clinic'];
            // $reason = $row['reason'];
            // $sex = $row['sex'];
            // $cellphoneNumber = $row['cellphone_number'];
            // $emailAddress = $row['email_address'];


            // $prescribeModalId = "prescribeModal_" . $appointmentId;
            // $prescribeInputId = "prescription_" . $appointmentId;
            // $medicineId = "medicine_" . $appointmentId;
            // $quantityId = "quantity_" . $appointmentId;
            // $frequencyId = "frequency_" . $appointmentId;
            // $validityId = "validity_" . $appointmentId;
            // $doctorId = "doctor_" . $appointmentId;
            // $clinicId = "clinic_" . $appointmentId;

            // $followupModalId  = "followupModal_" . $appointmentId;
            // $followupInputId  = "followupDate_" . $appointmentId;
            // $responseId = "responseMessage_" . $appointmentId;
            ?>

            

            <div class="dynamic_div_container">
                <div class="level_5_sub_container_1_child_section_2_item_1">
                    <img src="../resources/cenald.png" alt="" class="level_6_sub_container_1_child_section_2_item_1_image_1">
                    
                    <!-- Here -->
                <!--
                    <div class="dropdown">
                        <button class="dropdown-button" onclick="toggleDropdown(this)">
                            <img src="../resources/svg/Group 295.svg" alt="">
                        </button>
                        <div class="dropdown-content">
                        

                                <button onclick="document.getElementById('<?php echo $prescribeModalId; ?>').style.display='block'">
                                    Prescribe
                                </button><br>
                                <div id="<?php echo $prescribeModalId; ?>" class="modal_appointments" onclick="this.style.display='none'">
                                    <div class="modal-box_appointments" onclick="event.stopPropagation()">
                                    <form method="post" action="">
                                    

                                    
                                            <input type="hidden" name="action" value="form1">

                                            <input type="hidden" name="userID" value=<?php echo $row['user_id'] ?>>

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

                                            <label>Doctor:</label>
                                            <input type="text" name="doctor" required>

                                            <label>Clinic:</label>
                                            <input type="text" name="clinic" required> 
                                        

                                
                                            <input type="submit" value="Submit Form 1">

                                        </form>
                                    </div>
                                </div>
            
                           



                         
                                
                                <button onclick="document.getElementById('<?php echo $followupModalId; ?>').style.display='block'">
                                    Follow-up
                                </button>


                                <form method="post" action="" style="margin-bottom: 0px;">
                                    <input type="hidden" id="cell_number" name="cell_number" value="+639196046295">
                                    <input type="hidden" id="message" name="message" value="Hello <?php echo $row['full_name']; ?> just a reminder of your appointment on <?php echo $row['schedule']; ?>, thank you.">
                                    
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
                                                    '<?php echo $responseId; ?>'
                                                )">Submit</button>

                                            <p id="<?php echo $responseId; ?>"></p>

                                            <button type="button" onclick="document.getElementById('<?php echo $followupModalId; ?>').style.display='none'">Close</button>
                                        </form>
                                    </div>
                                </div>
                    



                            <button onclick="sendAction(<?php echo $row['appointment_id']; ?>, <?php echo $user_id_now; ?>, 'delete')">Delete</button><br>
                            <button onclick="sendAction(<?php echo $row['appointment_id']; ?>, <?php echo $user_id_now; ?>, 'finish')">Finish</button><br>
                        
                      


                            <script>
                                function sendAction(id, user_id, action) {
                                    const formData = new FormData();
                                    formData.append('id', id);
                                    formData.append('user_id', user_id);
                                    formData.append('action', action);

                                    fetch('classes/Patient_Appointments_Bar/controller/patients_appointment_bar_controller.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(res => res.text())
                                    .then(msg => {
                                        alert(msg);          
                                        location.reload();   
                                    });
                                }
                            </script>

                        
                            
                        </div>
                    </div>
                -->
                 



                </div>

                <div class="level_5_sub_container_1_child_section_2_item_2"> Wardell Curry
                </div>


                <div class="level_5_sub_container_1_child_section_2_item_3">
                    <div>Booked: May 20, 2025</div>


                <!-- <button class="level_6_sub_container_1_child_section_2_item_1_button_1" onclick="loadPatientInfo('<?php echo $row['user_id']; ?>')"><img src="../resources/svg/Vector2.svg" alt="" id="right_arrow"> -->
                <button class="level_6_sub_container_1_child_section_2_item_1_button_1"><img src="../resources/svg/Vector2.svg" alt="" id="right_arrow">

                </button>

                <!-- <script>
                    function loadPatientInfo(userId) {
                        const xhr = new XMLHttpRequest();
                        xhr.open("POST", "classes/Patient_Information/patient_information.php", true);
                        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

                        xhr.onload = function () {
                            if (this.status === 200) {
                                document.getElementById("patient-info-container").innerHTML = this.responseText;
                            } else {
                                alert("Failed to load patient information.");
                            }
                        };

                        xhr.send("user_id=" + encodeURIComponent(userId));
                    }
                </script> -->

                </div>
            </div>

        <?php } ?>

        <!-- <script>
            function submitPrescription(inputId, appointmentId) {
                const diagnosis = document.getElementById(diagnosisId).value;
                const medicine = document.getElementById(medicineId).value;
                const quantity = document.getElementById(quantityId).value;
                const frequency = document.getElementById(frequencyId).value;
                const validity = document.getElementById(validityId).value;
                const doctor = document.getElementById(doctorId).value;
                const clinic = document.getElementById(clinicId).value;
                const userId = document.getElementById(userIdId).value;
                const note = document.getElementById(noteId).value;



                if (!diagnosis || !medicine || !quantity || !frequency || !validity || !doctor || !clinic || !userId || !note) {
                    alert("Missing diagnosis or appointment ID.");
                    return;
                }

                const params = new URLSearchParams({
                    diagnosis,
                    medicine_name: medicine,
                    quantity,
                    frequency,
                    validity,
                    doctor,
                    clinic,
                    appointmentId,
                    userId,
                    note,
                    action: 'prescribe'
                });


                fetch('classes/Patient_Appointments_Bar/prescription_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: params.toString()
                })
                .then(response => response.text())
                .then(data => {
                    alert(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("An error occurred.");
                });
            }

            function submitFollowUpDate(inputId, appointmentId, userId, existingPatient, clinic, reason, sex, cellphoneNumber, emailAddress, responseId) {
                const date = document.getElementById(inputId).value;

                if (!date || !appointmentId) {
                    alert("Missing date or appointment ID.");
                    return;
                }

                const params = new URLSearchParams({
                    followupDate: date,
                    appointmentId: appointmentId,
                    userId: userId,
                    existingPatient: existingPatient,
                    clinic: clinic,
                    reason: reason,
                    sex: sex,
                    cellphoneNumber: cellphoneNumber,
                    emailAddress: emailAddress
                });

                params.append("action", "followup");

                fetch('classes/Patient_Appointments_Bar/controller/patients_appointment_bar_controller.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: params.toString()
                })
                .then(response => response.text())
                .then(data => {
                    document.getElementById(responseId).innerText = data;
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById(responseId).innerText = "An error occurred.";
                });
            }
        </script>


        <script>
            function toggleDropdown(button) {
                // Close all dropdowns
                document.querySelectorAll('.dropdown-content').forEach(menu => {
                if (menu !== button.nextElementSibling) {
                    menu.classList.remove('show');
                }
                });

                // Toggle the one related to the clicked button
                const dropdown = button.nextElementSibling;
                dropdown.classList.toggle('show');
            }

            window.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-content').forEach(menu => {
                    menu.classList.remove('show');
                });
                }
            });
        </script> -->

        </div>
    </div>
</div>
