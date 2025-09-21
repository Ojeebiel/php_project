<?php
  include __DIR__.'/../controller/session.php';
  include __DIR__.'/../../Doctor/controller/clinic_selection_controller.php'; 
  include __DIR__.'/../controller/book_appointment.php';
  $first_name = $_SESSION["first_name"];
  $last_name = $_SESSION["last_name"];
  include __DIR__.'/../../Homepage_2/controller/edit_profile_controller.php'; 
?>

<!DOCTYPE html>
<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Squada+One&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Squada+One&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu&display=swap" rel="stylesheet">

    <link rel="stylesheet"  href="homepagestyle.css"/>
    <link rel="stylesheet"  href="doctors.css"/>
    <link rel="stylesheet" href="doctors_subpage.css">
    <link rel="stylesheet" href="../../Doctors_Subpage/doctors_subpage.css">

  <title>
   Medical Dashboard
  </title>
 </head>
 <body style="background-color: rgba(249, 249, 249, 0.7);">
  <header class="bg-green-900 text-white flex justify-between items-center p-4">
   <div class="flex items-center">
    <i class="fas fa-home text-2xl">
    </i>
    <form method="POST" class="ml-4 space-x-4 flex items-center">
        <button 
          name="home"
          style="background-color: #004225; color: #facc15; border: none;" 
          class="hover:text-yellow-500 focus:outline-none px-3 py-1 rounded"
        >
          HOME
        </button>

        <button 
          name="records"
          style="background-color: #004225; color: white; border: none;" 
          class="hover:text-yellow-400 focus:outline-none px-3 py-1 rounded"
        >
          RECORDS
        </button>

        <a class="red" style="color: red" href="../controller/logout.php">LOGOUT</a>
    </form>

   </div>
   
   <div class="flex items-center space-x-4">
    <a class="text-white text-xl font-bold" href="#">
     DUE POINT.
    </a>

    <form method="POST">

        <button name="profile" class="user-info" style="background-color: #004225; color: white;" >
          <img alt="User profile picture" height="30" src="https://storage.googleapis.com/a1aa/image/UtJ-qOH-SKeGB90ZXerG0nCFt2zVaszctzknXn5vi48.jpg" width="30"/>
          <div>
            <span>
            <?php echo  $first_name." "." ".$last_name?>
            </span>
            <span class="text-sm">
            User
            </span>
          </div>
        </button>
    </form>
   </div>
  </header>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST['home'])) {
                include __DIR__.'/../../Doctor/view/doctors.php';
            } 
            elseif (isset($_POST['services'])) {
         
                include __DIR__.'/../../Doctors_Subpage/view/doctors_subpage.php';
                
            } 
            elseif (isset($_POST['records'])) {
                include __DIR__.'/../../Medical_Record/view/records.php';
            }
            elseif (isset($_POST['profile'])) {
                include __DIR__.'/../view/edit_profile.php';
            } 
        }
        else {
                include __DIR__.'/../../Doctor/view/doctors.php';
            }
    ?>

   
  <script src="homepagejs.js"></script>
 </body>
</html>