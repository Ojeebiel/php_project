<?php while ($row1 = $result1->fetch_assoc()) { ?>
    <div class="sub_midbox_center1">

        <div class="grid-container">
                <div class="grid-item1">Diagnosis:</div>
                <div class="grid-item"><?php echo $row1['diagnosis']; ?></div>
                <div class="grid-item1">Prescription:</div>

                <div class="grid-item2 grid-container1">
                    <div class="grid-item3"><?php echo $row1['medicine_name']; ?></div>
                    <div class="grid-item3"><?php echo $row1['quantity']; ?> pc</div>
                    <div class="grid-item3"><?php echo $row1['frequency']; ?></div>
                    <div class="grid-item3"><?php echo $row1['note']; ?></div>
                </div>

                <div class="grid-item1">Clinical Result:</div>
                <div class="grid-item">-</div>
                <div class="grid-item1">Identifier:</div>
                <div class="grid-item"><?php echo $row1['medical_history_id']; ?></div>
                <div class="grid-item1">Date of Check-up: </div>
                <div class="grid-item"><?php echo $row1['date_created']; ?></div>
                <div class="grid-item1">Valid until: </div>
                <div class="grid-item"><?php echo $row1['validity']; ?></div>
                <div class="grid-item1">Doctor: </div>
                <div class="grid-item"><?php echo $row1['doctor']; ?></div>
                <div class="grid-item1">Clinic: </div>
                <div class="grid-item"><?php echo $row1['clinic']; ?></div>
        </div>

        <div class="print">
            <div class="click_print">
                <form method="POST" action="classes/GeneratePDF/generatePDF.php"  target="_blank">
                    <input type="hidden" name="textAreaContent" value="<?php echo htmlspecialchars($row1['diagnosis']); ?>">
                    <input type="hidden" name="content" value="<?php echo htmlspecialchars($row1['medicine_name']); ?>">
                    <input type="hidden" name="content_2" value="<?php echo htmlspecialchars($row1['quantity']); ?>">
                    <input type="hidden" name="content_3" value="<?php echo htmlspecialchars($row1['frequency']); ?>">
                    <input type="hidden" name="content_4" value="<?php echo htmlspecialchars($row1['note']); ?>">
                    <input type="hidden" name="content_5" value="<?php echo htmlspecialchars($row1['medical_history_id']); ?>">
                    <input type="hidden" name="content_6" value="<?php echo htmlspecialchars($row1['validity']); ?>">
                    <input type="hidden" name="content_7" value="<?php echo htmlspecialchars($row1['doctor']); ?>">
                    <input type="hidden" name="content_8" value="<?php echo htmlspecialchars($row1['clinic']); ?>">
                    <input type="hidden" name="content_9" value="<?php echo htmlspecialchars($row1['date_created']); ?>">
                    <input type="hidden" name="content_10" value="<?php echo htmlspecialchars($row1['user_id']); ?>">
                    <button type="submit" class="print_btn">Print</button>
                </form>
            </div>

            <div class="click_print">
                <form method="get">

                    <input type="hidden" name="diagnosis" value="<?php echo htmlspecialchars($row1['diagnosis']); ?>">
                    <input type="hidden" name="medicine_name" value="<?php echo htmlspecialchars($row1['medicine_name']); ?>">
                    <input type="hidden" name="quantity" value="<?php echo htmlspecialchars($row1['quantity']); ?>">
                    <input type="hidden" name="frequency" value="<?php echo htmlspecialchars($row1['frequency']); ?>">
                    <input type="hidden" name="note" value="<?php echo htmlspecialchars($row1['note']); ?>">
                    <input type="hidden" name="date_created" value="<?php echo htmlspecialchars($row1['date_created']); ?>">
                    <input type="hidden" name="validity" value="<?php echo htmlspecialchars($row1['validity']); ?>">
                    <input type="hidden" name="doctor" value="<?php echo htmlspecialchars($row1['doctor']); ?>">
                    <input type="hidden" name="clinic" value="<?php echo htmlspecialchars($row1['clinic']); ?>">

                    <input type="hidden" name="medical_history_id" value="<?php echo htmlspecialchars($row1['medical_history_id']); ?>">

                    <?php $diagnosis = $_GET['diagnosis'] ?? ''?>
                    <?php $medicineName = $_GET['medicine_name'] ?? ''?>
                    <?php $medicineName = $_GET['quantity'] ?? ''?>
                    <?php $medicineName = $_GET['frequency'] ?? ''?>
                    <?php $medicineName = $_GET['note'] ?? ''?>
                    <?php $medicineName = $_GET['date_created'] ?? ''?>
                    <?php $medicineName = $_GET['validity'] ?? ''?>
                    <?php $medicineName = $_GET['doctor'] ?? ''?>
                    <?php $medicineName = $_GET['clinic'] ?? ''?>
                    <?php $medical_history_id = $_GET['medical_history_id'] ?? ''?>

                    <button type="submit" name="edit" value="2" class="print_btn">Edit</button>
                </form>
            </div>
            
            <form method="POST" action="" class="click_print">
                <input type="hidden" id="cell_number" name="cell_number" value="+639196046295">
                <input type="hidden" id="message" name="message" value="http://localhost/%233%20Final%20ITP206_Login_and_Registration_Functionality/ADMIN_UI_with%20php/Patients_Appointment/view/classes/GeneratePDF/generatePDF.php?userID=<?php echo htmlspecialchars($row1['user_id']) ?>&AppointmentID=<?php echo htmlspecialchars($row1['medical_history_id']) ?>">
                
                <!-- Notice the name="send_sms" here -->
                <button type="submit" name="sample" >Send SMS</button>
            </form>

        </div>
        
    </div>

<?php } ?>