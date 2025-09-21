
<?php 
    $current_user_id = $_SESSION["user_id"];
    include __DIR__.'/../model/medical_record_model.php';
    include __DIR__.'/../controller/medical_record_controller.php';
?>


<body>
        
    <div style="width: 80vw; margin: auto; padding: 50px; font-family: Arial, sans-serif; background-color:rgba(249, 249, 249, 0.7);">
    
            <!-- Header Bar -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <div style="font-size: 24px; font-weight: bold;">MEDICAL RECORDS</div>
            </div>

            <!-- Record Grid -->
            <?php while ($row = $result->fetch_assoc()) { ?>

                <div style="display: grid; grid-template-columns: 250px 1fr; row-gap: 14px; column-gap: 15px; background-color: #ffffff; padding: 25px; border: 1px solid #ddd; border-radius: 8px;">

                    <div style="font-weight: bold;">Diagnosis:</div>
                    <div><?php echo $row['diagnosis'] ?></div>

                    <div style="font-weight: bold;">Prescription:</div>
                    <div>
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px;">
                            <div><?php echo 'Medicine: '.$row['medicine_name'] ?></div>
                            <div><?php echo 'Quantity: '.$row['quantity'] ?></div>
                            <div><?php echo 'Frequency: '.$row['frequency'] ?></div>
                            <div>-</div>
                        </div>
                    </div>

                
                    <div style="font-weight: bold;">Patient Identifier:</div>
                    <div><?php echo $row['mh_appointmentId'] ?></div>

                    <div style="font-weight: bold;">Date of Check-up:</div>
                    <div><?php echo $row['finished_schedule'] ?></div>

                    <div style="font-weight: bold;">Valid until:</div>
                    <div><?php echo $row['history_validity'] ?></div>

                    <div style="font-weight: bold;">Doctor:</div>
                    <div><?php echo $row['doctor'] ?></div>

                    <div style="font-weight: bold;">Clinic:</div>
                    <div><?php echo $row['clinic'] ?></div>
                </div>
                <br>
            <?php }?>

    </div>
        <script src="doctors.js"></script>
</body>
</html>