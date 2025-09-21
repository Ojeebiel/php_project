<?php
include __DIR__.'/../controller/session.php';
include "../model/dbconn.php";
include "../controller/signup_conn.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Due Point</title>
  <link href="https://fonts.googleapis.com/css2?family=Squada+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="proto.css"> 
</head>
<body>
  <header>
    <div class="navbar">
      <nav class="nav-left">
        <ul>
          <li class="active">HOME</li>
          <li>SERVICES</li>
          <li>RECORDS</li>
        </ul>
      </nav>
      <div class="logo">DUE POINT.</div>
      <div class="menu-icon">
        <div></div>
        <div></div>
        <div></div>
      </div>
    </div>
    <div class="divider"></div>
  </header>
  <main>
    <div class="text-container">
        <div class="why-use">
          <h2>WHY USE DUE POINT.?</h2>
        </div>
        <div class="your-appointment">
          <h2>YOUR APPOINTMENT ON POINT.</h2>
        </div>
      </div>
    <section class="panels">

      <!-- Left Panel -->
     <div class="panel left-panel" style="background-image: url('../resources/1.png'); background-size: cover; background-position: center;">
        <div class="panel-content">
          <div class="buttons">
            <button>Patient Reservation</button>
            <button>Clinic Hours</button>
            <button>Record Keeping</button>
            <button>Seeking Specialist</button>
          </div>
        </div>
      </div>

  <!-- Middle Panel -->
  <div class="panel middle-panel" style="background-image: url('../resources/2.png'); background-size: cover; background-position: center;">
  <div class="panel-content">
    <div class="sign-up">
      <h3>CREATE AN ACCOUNT</h3>

      <form method="POST">
        <label>Full Name</label>
        <input type="text" name="first_name" placeholder="Enter your first name...">
        <input type="text" name="middle_name" placeholder="Enter your middle name...">
        <input type="text" name="last_name" placeholder="Enter your last name...">
        <input type="text" name="suffix" placeholder="Enter your suffix...">


        <label>Email Address</label>
        <input type="email" name="email_address" placeholder="Enter your email...">

        <label>Phone Number</label>
        <input type="tel" name="phone_number" placeholder="Enter your phone number..." pattern="[0-9]{10}">

        <label>Sedfx</label>
        <select name="sex">
          <option value="" disabled selected>Select your sex</option>
          <option value="male">Male</option>
          <option value="female">Female</option>
        </select>
        
        <label>Address</label>
        <input name="address_postal" type="text" placeholder="Enter Postal Code">

        <input name="address_province" type="text" placeholder="Enter Province">

        <input name="address_city_municipality" type="text" placeholder="Enter City/Municipality">
        <input name="address_barangay" type="text" placeholder="Enter Barangay">

        <input name="address_purok_village" type="text" placeholder="Enter Purok/Village">
        
        <input name="address_street_address" type="text" placeholder="Enter Street Address">


        <label>Password</label>
        <input name="password" type="password" placeholder="Enter your password...">

        <label>Confirm Password</label>
        <input name="confirm_password" type="password" placeholder="Confirm your password...">

        <button type="submit">SIGN UP</button>
      </form>

    <div class="social-login">
        <button class="google">Continue with Google</button>
        <button class="facebook">Continue with Facebook</button>
      </div>
      <p>Already have an account? <a href="../../index.php">Sign in</a></p>
    </div>
  </div>
</div>
      <!-- Right Panel -->
         <div class="panel right-panel" style="background-image: url('../resources/3.png'); background-size: cover; background-position: center;">
        <div class="panel-content">
        </div>
      </div>
    </section>
  </main>
</body>
</html>