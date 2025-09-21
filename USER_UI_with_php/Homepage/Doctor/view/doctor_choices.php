<div id="doctor_choices">
                    
    <div id="doctor_choices_div">
        <div id="doctor_choices_sub">
            <div class="doctor_choices_sub_1">
                
                <img src="../../Doctor/resources/images/v5_201.png" alt="">
            </div>
            <div class="doctor_choices_sub_2">
                <div class="doctor_choices_sub_2_container">
                    <div class="span_grid squada-one-regular font_color_1" id="doc_name"><?php echo $row['clinic_name']?></div>
                    <div class="span_grid ubuntu-family font_color_1 weight_800"><?php echo $row['clinic_address']?></div>
                    <div class="ubuntu-family font_color_1 weight_800">ENT</div>  

                    <?php 
                        include __DIR__.'/../controller/clinic_selection_controller_2.php';
                    ?>
                    
                    <div style="margin-left: -10%;" class="ubuntu-family font_color_1 weight_800"> <?php while ($row2 = $result1->fetch_assoc()) { echo $row2['day_of_week']." @ ". $row2['start_time']. ' - '.$row2['end_time'].'<br>';}?></div>
                    <div class="ubuntu-family font_color_1 weight_800"> Consultation Fee: <?php echo $row['clinic_fee']?></div>
                    </div>
            </div>
            <div class="doctor_choices_sub_3">
                
                <div class="" style="margin-top: 20vh; margin-left: -2vw;">
                    <form method="POST">
                        <button class="ubuntu-family weight_800" type="submit" name="services" value="<?php echo $row['user_id']; ?>" 
                                style="background-color: #004225; color: white; padding: 20px 30px; 
                                    border: none; cursor: pointer; 
                                    font-size: 16px; transition: background-color 0.3s ease; font-size:1.5rem;">
                            Enter
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

</div>
