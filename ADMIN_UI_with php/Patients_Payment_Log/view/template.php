<?php
    include '../controller/session.php';
    include __DIR__.'/../model/payment_log_model.php';
    include __DIR__.'/../controller/payment_log_controller.php';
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
        <style>
            #delete_button_payment{
            justify-content: space-around;
            }

        </style>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="template.css">
    </head>
    <body>
        <div class="level_1_container_1">
            <div class="level_2_navigation_bar_1">
                <div class="level_3_sub_navigation_bar_1">
                    <div class="level_4_sub_navigation_bar_1_item_1">DUE POINT</div>
                    <div class="level_4_sub_navigation_bar_1_item_2"><div>Room 409 Clinic, Riverside MAB Bldg.</div></div>
                    <div class="level_4_sub_navigation_bar_1_item_3">Homepage</div>

                    <div class="level_4_sub_navigation_bar_1_parent_item_1">Clinic</div>

                    <div class="level_4_sub_navigation_bar_1_child_item_1"><a href="../../Patients_Appointment/view/template.php">All Appointments</a></div>

                    <div class="level_4_sub_navigation_bar_1_parent_item_1">Patients</div>

                    <div class="level_4_sub_navigation_bar_1_child_item_1"><a href="../../Patients_Medical_Records/view/template.php">Patient Medical Records</a></div>


                    <div class="level_4_sub_navigation_bar_1_parent_item_1">Payments</div>

                    <div class="level_4_sub_navigation_bar_1_child_item_1"><a href="../../Patients_Payment_Log/view/template.php">Payment Log</a></div>

                    <div class="level_4_sub_navigation_bar_1_parent_item_1">Service</div>

                    <div class="level_4_sub_navigation_bar_1_child_item_1"><a href="../../Patients_Graph/view/template.php">User's Graph</a></div>

                    <div class="level_4_sub_navigation_bar_1_child_item_2"><a href="../../Login/controller/logout.php" class="red">Logout</a></div>
                </div>
            </div>
            <div class="level_2_sub_container_1">
                <div class="level_3_sub_container_1_parent_section_1">
                    <div class="level_4_sub_container_1_child_section_1">
                        <div class="level_5_sub_container_1_child_section_1_item_1">
                            <button class="level_6_sub_container_1_child_section_1_item_1_button_1"><img src="svg/union-1.svg" alt=""></button>
                            Patients
                        </div>
                    </div>
                    <div class="level_4_sub_container_1_child_section_1">

                        
                        <form action="##" class="form_searchbar">
                            
                            <input type="text" placeholder="Search..." name="search" class="searchbar">  
                            <button>
                                <img src="svg/Vector1.svg" alt="" class="search_bar_logo">
                            </button>  
                        </form>


                    </div>
                    <div class="level_4_sub_container_1_child_section_1">
                        <div class="level_5_sub_container_1_child_section_1_item_3">
                            <img src="../resources/docowen.png" alt="" class="level_6_sub_container_1_child_section_1_item_3_image_1">

                            
                            <div class="profile_container">
                                <a href="">
                                    <div class="level_7_sub_container_1_child_section_1_item_3_doctor_name"><?php echo $_SESSION["first_name"] . " " . $_SESSION["last_name"]?></div>
                                    <div class="level_7_sub_container_1_child_section_1_item_3_specialization">Pediatrics</div>
                                </a>

                            </div>
                        
                        </div>
                    </div>
                </div>
                <!--HEADER-->
                <!--END-->
                


                <!--START-->
                <!--LOWER SECTION-->
                <div class="level_3_sub_container_1_parent_section_2">
                    <div class="grid-container grid-header">
                        <div class="grid-item header">PATIENT NAME<button  class="grid-item-btn"><img src="svg/union-.svg" alt=""></button></div>
                        <div class="grid-item header-middle">DATE & TIME<button  class="grid-item-btn"><img src="svg/union-.svg" alt=""></button></div>
                        <div class="grid-item header-middle">DESCRIPTION<button  class="grid-item-btn"><img src="svg/union-.svg" alt=""></button></div>
                        <div class="grid-item header-middle">AMOUNT CREDIT<button  class="grid-item-btn"><img src="svg/union-.svg" alt=""></button></div>
                        <div class="grid-item header-middle">REFERENCE NO.<button  class="grid-item-btn"><img src="svg/union-.svg" alt=""></button></div>
                        <div class="grid-item header2">MODE OF PAYMENT<button class="grid-item-btn"><img src="svg/union-.svg" alt=""></button></div>
                    </div>
                            <?php while ($row = $result->fetch_assoc()) { ?>

                    <div class="grid-body-scroll">
                        <div class="grid-container grid-body">
                            <div class="grid-item" id="delete_button_payment" style="display: grid; grid-template-columns: auto 1fr; align-items: center; gap: 8px;">

                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="form_type" value="delete_payment">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" style="font-size: 12px; padding: 2px 6px; border: 1px solid black; background: none; border-radius: 4px; cursor: pointer;">
                                        Delete
                                    </button>
                                </form>

                                <span style="font-size: 14px;"><?php echo $row['patient_name']; ?></span>

                            </div>

                            <div class="grid-item"><?php echo $row['date_only'].' '.$row['time_only'] ?></div>
                            <div class="grid-item"><?php echo $row['description']; ?></div>
                            <div class="grid-item"><?php echo $row['amount_credit']; ?></div>
                            <div class="grid-item"><?php echo $row['reference_no']; ?></div>
                            <div class="grid-item"><?php echo $row['payment_mode']; ?></div>
                        </div>
                        
                    </div>

                                                        <?php } ?>

                </div>


                <button class="add-btn" onclick="togglePopup()">+</button>

                <div id="popup-box">
                    <div class="popup-header">

                        <button class="close-btn" onclick="togglePopup()">×</button>
                    </div>
                
                <form method="POST" >
                    <input type="hidden" name="form_type" value="payment_log">     

                    <label>Patient</label><br>
                    <input type="text" name="patient_name" placeholder="Enter patient name..." required><br>


                    <label>Description</label>
                    <input type="text" name="description" placeholder="Enter clinical result..." required><br>

                    <label>Amount Credit</label>
                    <input type="text" name="amount_credit" placeholder="Enter amount..." required><br>

                    <label>Reference No.</label>
                    <input type="text" name="reference_no" placeholder="Enter reference no..." required><br>

                    <label>Mode of Payment</label>
                    <input type="text" name="payment_mode" placeholder="Enter payment mode..." required>

                    <div class="add-med-payment">
                        <button type="submit" class="add-med-payment-btn">ADD PAYMENT LOG</button>
                    </div>
                </form>

                
                </div>




            </div>
        </div>
        <script src="script.js"></script>
    </body>
</html>