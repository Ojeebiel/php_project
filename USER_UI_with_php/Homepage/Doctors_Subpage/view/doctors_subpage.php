
<?php 

    include __DIR__.'/../controller/doctors_subpage_controller.php';

?>

            <div id="midbox_center">
  
                
                <div class="doctor_info">
                    <div id="c1">
                        <img src="../../Doctors_Subpage/resources/images/docdai.png" alt="" id="image1">
                    </div>

                    <div id="c2">

                        <div>
                            <p class="squada-one-regular font_color_1" id="doc_name">Dr. <?php $row6 = $result6->fetch_assoc(); echo $row6['full_name']; ?></p>
                            <p class="ubuntu-family font_color_1" id="doc_title">MD, FPSO-HNS</p>
                        </div>

                        <div>
                            <div class="flex">
                                <button class="ubuntu-family  font_color_1" id="announcements">Announcements <img src="svg/File_dock_fill.svg" alt="" id="announcements_logo"></button>
                            </div>
                            
                        </div>

                        <div>
                            <p class="ubuntu-family  font_color_1 weight_800 ">Specialty</p>
                            <p class="ubuntu-family  font_color_1 p_margin_top">
                                <?php 
                                    while($row1 = $result->fetch_assoc()) {echo $row1['specialty'] . "<br>"; }
                                ?>
                            </p>
                        </div>

                        <div>
                            <p class="ubuntu-family  font_color_1 weight_800">Consultation Availability</p>
                            <p class="ubuntu-family  font_color_1 p_margin_top"><img src="svg/Done_round.svg" alt="" id="check_logo">In-Person</p>
                            <p class="ubuntu-family  font_color_1 p_margin_top"><img src="svg/Close_round.svg" alt="" id="x_logo">Online</p>
                        </div>

                        <div>
                            <p class="ubuntu-family  font_color_1 weight_800">Certifications</p>
                            <ul class="ubuntu-family  font_color_1 p_margin_top">
                                <?php 
                                    while($row2 = $result2->fetch_assoc()) 
                                    {echo "<li>" .$row2['certification'] ."</li>"."<br>"; }
                                ?>
                            </ul>
                        </div>

                        <div>
                            <p class="ubuntu-family  font_color_1 weight_800">Experience</p>
                            <p class="ubuntu-family  font_color_1 p_margin_top"><?php $row5 = $result5->fetch_assoc(); echo $row5['experience']?></p>
                        </div>
                        
                        <div>
                            <p class="ubuntu-family  font_color_1 weight_800">Affliations</p>
                            <ul class="ubuntu-family  font_color_1 p_margin_top">
                                <?php 
                                    while ($row3 = $result3->fetch_assoc()) {
                                        echo "<li>" . $row3['affiliation'] . "</li>"."<br>";
                                    }
                                ?>
                            </ul>
                        </div>
                        <div>
                            <p class="ubuntu-family  font_color_1 weight_800 ">FAQ's</p>
                            <ol class="ubuntu-family  font_color_1 p_margin_top">
                                <?php while($row4 = $result4->fetch_assoc()){?>
                                <li><?php echo $row4['question']?>
                                    <ul>
                                        <li><?php echo $row4['answer']?></li>
                                    </ul>
                                </li>
                                <br>
                                <?php }?>
                            </ol>
                            
                        </div>
                        <div>
                            <p class="ubuntu-family  font_color_1 weight_800 " style="font-size: 30px;">Clinics</p>
                            <div style="display: flex; flex-wrap: wrap; justify-content: flex-start; gap: 10px; width:50vw;">
                                <div class="clinics">
                                    
                                    <div id="sub_clinics">
                                        <div>
                                            <?php while($row7 = $result7->fetch_assoc()){?>
                                            <div class="ubuntu-family weight_800" id="clinic_name"><?php echo $row7['clinic_name'] ?></div>

                                            <div class="ubuntu-family weight_800" id="clinic_location"><?php echo $row7['clinic_address'] ?></div><br>

                                            <div class="ubuntu-family weight_800" id="clinic_days">Monday to Thursday, Saturday</div>

                                            <div class="ubuntu-family" id="clinic_time">10:00 AM - 4:00 PM</div>
                                            
                                            <div class="ubuntu-family" id="clinic_service">(Walk-in and Appointment)</div>

                                            <div class="class_sub_clinics">
                                                <div><div class="ubuntu-family weight_800" id="clinic_fee">Fee: <?php echo $row7['clinic_fee'] ?></div></div>
                                                
                                                <div class="book"><button id="clinic_book" class="ubuntu-family weight_800">BOOK HERE</button></div>
                                            </div>
                                            <?php }?>
                                        </div>
                                        <div id="myModal" class="modal">

                                            <!-- Modal content -->
                                            <div class="">
                                 
                                                <form id="appointmentForm" style="max-width: 550px; margin: auto; padding: 30px; border: 1px solid #ccc; border-radius: 12px; background-color: #d9e6d9; box-shadow: 0 6px 12px rgb(0, 0, 0); font-family: Arial, sans-serif; font-size: 18px;">
                                                    <span class="close" style="float: right; font-size: 24px; cursor: pointer;">&times;</span>

                                                    <h2 style="text-align: center; margin-bottom: 25px; color: #333; font-size: 26px;">Book Appointment</h2>

                                                    <label style="display: block; margin-bottom: 10px; color: #555;">Schedule:</label>
                                                    <input type="date" id="schedule" name="schedule" required 
                                                        style="width: 100%; padding: 14px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 8px; font-size: 16px;">

                                                    <input type="hidden" name="services" value="<?php echo $service ?>">

                                                    <label style="display: block; margin-bottom: 10px; color: #555;">Enter Your Reason:</label>
                                                    <input type="text" id="reason" name="reason" placeholder="Enter here" 
                                                        style="width: 100%; padding: 14px; margin-bottom: 25px; border: 1px solid #ccc; border-radius: 8px; font-size: 16px;">

                                                    <button type="submit" name="book_appointment" 
                                                        style="width: 100%; background-color: #4CAF50; color: white; padding: 14px; border: none; border-radius: 10px; font-size: 18px; cursor: pointer; transition: background-color 0.3s;">
                                                        Book Appointment
                                                    </button>
                                                </form>
                                                <script>
                                                    document.getElementById("appointmentForm").addEventListener("submit", function(event) {
                                                        event.preventDefault();

                                                        const form = this;
                                                        const formData = new FormData(form);
                                                        formData.append("book_appointment", "1");

                                                        const xhr = new XMLHttpRequest();
                                                        xhr.open("POST", window.location.href, true); // Self-submit to same PHP file
                                                        xhr.onload = function() {
                                                            console.log("Response: [" + xhr.responseText + "]");
                                                            if (xhr.status === 200 && xhr.responseText.trim() === "success") {
                                                                alert("Success");
                                                                location.reload();
                                                            } else {
                                                                alert("Failed to AEbook appointment.");
                                                            }
                                                        };
                                                        xhr.send(formData);
                                                    });
                                                </script>
                            
                                            </div>
                                        </div>
                                                                                
                                    </div>
                                    
                                    
                                </div>
                                
                                
                            </div>
                            
                            
                        </div>    
                    </div>

                   
                </div>
                
                

            </div>
            <script>
                // Get the modal
                var modal = document.getElementById("myModal");
                                
                // Get the button that opens the modal
                var btn = document.getElementById("clinic_book");
                
                // Get the <span> element that closes the modal
                var span = document.getElementsByClassName("close")[0];
                
                // When the user clicks the button, open the modal 
                btn.onclick = function() {
                  modal.style.display = "block";
                }
                
                // When the user clicks on <span> (x), close the modal
                span.onclick = function() {
                  modal.style.display = "none";
                }
                
                // When the user clicks anywhere outside of the modal, close it
                window.onclick = function(event) {
                  if (event.target == modal) {
                    modal.style.display = "none";
                  }
                }


                var coll = document.getElementsByClassName("collapsible");
                var i;

                for (i = 0; i < coll.length; i++) {
                coll[i].addEventListener("click", function() {
                    this.classList.toggle("active");
                    var content = this.nextElementSibling;
                    if (content.style.display === "block") {
                    content.style.display = "none";
                    } else {
                    content.style.display = "block";
                    }
                });
                }

                document.querySelectorAll(".radio-toggle").forEach(function(radio) {
                radio.addEventListener("click", function() {
                    if (this.checked) {
                        if (this.dataset.clicked === "true") {
                            this.checked = false; // Uncheck when clicked again
                            this.dataset.clicked = "false";
                        } else {
                            this.dataset.clicked = "true";
                        }
                    }
                });
                });
        </script>