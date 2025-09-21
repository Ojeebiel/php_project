<div class="click_print">
    <form method="POST" action="classes/GeneratePDF/generatePDF.php">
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

    

        <button type="submit" class="print_btn">Print</button>
    </form>
</div>

<div class="click_print">
    <form method="get">
        
        <button type="submit" name="edit" value="2" class="print_btn">Edit</button>
    </form>
</div>
