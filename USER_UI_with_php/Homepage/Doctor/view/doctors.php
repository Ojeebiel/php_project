<div id="midbox_center">
    
    <div id="doctor">
        <?php 
            while ($row = $result->fetch_assoc()) { 
                include "doctor_choices.php";  
            }
        ?>
    </div>

</div>
<script src="doctors.js"></script>
