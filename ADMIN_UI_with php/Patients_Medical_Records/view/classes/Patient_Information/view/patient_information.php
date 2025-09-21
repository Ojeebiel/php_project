
<?php
    include __DIR__.'/../model/patient_information_model.php';
    include __DIR__.'/../controller/patient_information_controller_2.php';
    include __DIR__.'/../controller/patient_information_controller.php';
    $row = $result->fetch_assoc(); 
?>

<?php
    $view = $_GET['edit'] ?? '1';

    if ($view === '1') { ?>
    <div class="level_4_sub_container_1_child_section_3" id="patient-info-container">

        <!--  -->
            <div class="level_5_sub_container_1_child_section_3_sub_section_1">
                <div class="level_6_sub_container_1_child_section_3_sub_section_1">
                    <div class="level_6_sub_container_1_child_section_3_sub_section_1_item_1">
                    <img src="../resources/docowen.png" alt="" class="level_7_sub_container_1_child_section_3_sub_section_1_item_1_image_1">

                    <div class="level_7_sub_container_1_child_section_3_sub_section_1_item_1_information_1">
                        <div><?php echo $row['full_name']; ?></div>
                        <div>Joined Since: 04/21/2024</div>
                    </div>
                    </div>
                    <div class="level_7_sub_container_1_child_section_3_sub_section_1_item_1_image_2">
                    <img src="../resources/svg/Group 303.svg" alt="">
                    <img src="../resources/svg/Group 304.svg" alt="">
                    <img src="../resources/svg/Group 305.svg" alt="">
                    <img src="../resources/svg/Group 315.svg" alt="">
                    </div>
                </div>
                
                <div class="level_6_sub_container_1_child_section_3_sub_section_2">
                    <div class="level_7_sub_container_1_child_section_3_sub_section_1">
                    <div class="level_8_sub_container_1_child_section_3_sub_section_1_image_1"></div>
                    <div class="level_8_sub_container_1_child_section_3_sub_section_1_information_1">
                        <div class="level_9_sub_container_1_child_section_3_sub_section_1_information_1_demographics">
                        <img src="../resources/svg/GenderMale.svg" alt="">Sex
                        </div>
                        <div class="level_9_sub_container_1_child_section_3_sub_section_1_information_1_demographics_info"><?php echo $row['sex']; ?></div>

                        <div class="level_9_sub_container_1_child_section_3_sub_section_1_information_1_demographics">
                        <img src="../resources/svg/Strawberry Cake.svg" alt="">Birthday
                        </div>
                        <div class="level_9_sub_container_1_child_section_3_sub_section_1_information_1_demographics_info"><?php echo $row['birthdate']; ?></div>

                        <div class="level_9_sub_container_1_child_section_3_sub_section_1_information_1_demographics">
                        <img src="../resources/svg/Group 297.svg" alt="">Contact Number
                        </div>
                        <div class="level_9_sub_container_1_child_section_3_sub_section_1_information_1_demographics_info"><?php echo $row['cellphone_number']; ?></div>

                        <div class="level_9_sub_container_1_child_section_3_sub_section_1_information_1_demographics">
                        <img src="../resources/svg/mail.svg" alt="">Email
                        </div>
                        <div class="level_9_sub_container_1_child_section_3_sub_section_1_information_1_demographics_info"><?php echo $row['email_address']; ?></div>

                        <div class="level_9_sub_container_1_child_section_3_sub_section_1_information_1_demographics">
                        <img src="../resources/svg/Attachment, pin, vertical.svg" alt="">Messenger
                        </div>
                        <div></div>
                    </div>
                    </div>
                    <div class="level_7_sub_container_1_child_section_3_sub_section_2">
                    <div class="level_8_sub_container_1_child_section_3_sub_section_2_header_1">Appointment Schedule</div>
                    <div class="level_8_sub_container_1_child_section_3_sub_section_2_group_1">
                        <div class="level_9_sub_container_1_child_section_3_sub_section_2_group_1">
                            <div class="level_10_sub_container_1_child_section_3_sub_section_2_sub_group_1">
                                <div class=""><img src="../resources/svg/Group 366.svg" alt=""></div>
                                <div><img src="../resources/svg/Group 367.svg" alt=""></div>
                            </div>

                            <div class="level_10_sub_container_1_child_section_3_sub_section_2_sub_group_2">
                                <div class="level_11_sub_container_1_child_section_3_sub_section_2_sub_group_2_item_1">02/05/2025</div>

                                <div class="level_11_sub_container_1_child_section_3_sub_section_2_sub_group_2_item_2">
                                    <div class="level_12_sub_container_1_child_section_3_sub_section_2_sub_group_2_item_1">Preventative Care Visit</div>
                                    <div class="level_12_sub_container_1_child_section_3_sub_section_2_sub_group_2_item_2"><img src="../resources/svg/Rectangle 351.svg" alt="">Dr. Juan Rathbun</div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    
                    </div>
                </div>
            </div>

            <div id="content-area">
        <!--  -->





        <div id="sub_div_2">
            <div class="sub_midbox_center">
            <?php include 'medical_history.php';?>
        </div>  
            
        </div>
    </div>






    <?php } elseif ($view === '2') {
                    include 'edit.php';
                } else {
                    echo "<p>Invalid selection.</p>";
                }
?>