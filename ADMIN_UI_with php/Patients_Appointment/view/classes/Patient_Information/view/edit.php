
<?php include __DIR__.'/../controller/edit_controller.php' ?>


<form method="post" action="" style="height: 100%; width: 85%; border: 0px solid black; overflow-y:scroll">
    <input type="hidden" name="medical_history_id" value="<?php echo htmlspecialchars($_GET['medical_history_id']); ?>">

    <br>
    <label for="medicine_name"> Medicine Name:  </label><br>
    <input type="hidden" name="medicine_name" value="<?php echo htmlspecialchars($_GET['medicine_name']); ?>">
    <input type="text" name="medicine_name" value="<?php echo htmlspecialchars($_GET['medicine_name']); ?>" placeholder="medicine_name">


    <br><br>
    <label for="diagnosis"> Diagnosis:  </label><br>
    <input type="hidden" name="diagnosis" value="<?php echo htmlspecialchars($_GET['diagnosis']); ?>">
    <input type="text" name="diagnosis" value="<?php echo htmlspecialchars($_GET['diagnosis']); ?>" placeholder="diagnosis">

    <br><br>
    <label for="quantity"> Quantity:  </label><br>
    <input type="hidden" name="quantity" value="<?php echo htmlspecialchars($_GET['quantity']); ?>">
    <input type="text" name="quantity" value="<?php echo htmlspecialchars($_GET['quantity']); ?>" placeholder="quantity">

    <br><br>
    <label for="frequency"> Frequency:  </label><br>
    <input type="hidden" name="frequency" value="<?php echo htmlspecialchars($_GET['frequency']); ?>">
    <input type="text" name="frequency" value="<?php echo htmlspecialchars($_GET['frequency']); ?>" placeholder="frequency">
    
    <br><br>
    <label for="note"> Note:  </label><br>
    <input type="hidden" name="note" value="<?php echo htmlspecialchars($_GET['note']); ?>">
    <input type="text" name="note" value="<?php echo htmlspecialchars($_GET['note']); ?>" placeholder="note">

    <br><br>
    <label for="date_created"> Date Created:  </label><br>
    <input type="hidden" name="date_created" value="<?php echo htmlspecialchars($_GET['date_created']); ?>">
    <input type="text" name="date_created" value="<?php echo htmlspecialchars($_GET['date_created']); ?>" placeholder="date_created">

    <br><br>
    <label for="validity"> Validity:  </label><br>
    <input type="hidden" name="validity" value="<?php echo htmlspecialchars($_GET['validity']); ?>">
    <input type="text" name="validity" value="<?php echo htmlspecialchars($_GET['validity']); ?>" placeholder="validity">

    <br><br>
    <label for="doctor"> Doctor:  </label><br>
    <input type="hidden" name="doctor" value="<?php echo htmlspecialchars($_GET['doctor']); ?>">
    <input type="text" name="doctor" value="<?php echo htmlspecialchars($_GET['doctor']); ?>" placeholder="doctor">

    <br><br>
    <label for="clinic"> Clinic:  </label><br>
    <input type="hidden" name="clinic" value="<?php echo htmlspecialchars($_GET['clinic']); ?>">
    <input type="text" name="clinic" value="<?php echo htmlspecialchars($_GET['clinic']); ?>" placeholder="clinic">

    <button type="submit" class="btn_edit" name="save">Save</button>
</form>
