
<?php
// session_start();
// header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
// header("Cache-Control: post-check=0, pre-check=0", false);
// header("Pragma: no-cache");

// if (isset($_SESSION["user_id"])) {
//     header("Location: index.php"); 
//     exit();
// }

include __DIR__.'/Login/controller/session_2.php';
include "Login/model/dbconn.php";
include __DIR__.'/Login/controller/login_controller.php';

?>





<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Due Point</title>
  <link href="https://fonts.googleapis.com/css2?family=Squada+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="Login/view/proto.css"> 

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
      <div class="panel left-panel" style="background-image: url('Login/resources/1.png'); background-size: cover; background-position: center;">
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
      <div class="panel middle-panel" style="background-image: url('Login/resources/2.png'); background-size: cover; background-position: center;">
        <div class="panel-content">
          <div class="sign-in">
            <h3>SIGN IN</h3>

            <form method="POST">
              <label>Email Address</label>
              <input name="email_address" type="email" placeholder="Enter your email...">
              <label>Password</label>
              <input name="password" type="password" placeholder="Enter your password...">
              <button type="submit">Sign In</a></button>
            </form>

            <div class="social-login">
              <button class="google">Continue with Google</button>
              <button class="facebook">Continue with Facebook</button>
            </div>
            <p>Already have an account? <a href="Login/view/protoype.php">Sign Up</a></p>
          </div>
        </div>
      </div>
      <!-- Right Panel -->
      <div class="panel right-panel" style="background-image: url('Login/resources/3.png'); background-size: cover; background-position: center;">
        <div class="panel-content">
        </div>
      </div>
    </section>
  </main>
</body>
</html>