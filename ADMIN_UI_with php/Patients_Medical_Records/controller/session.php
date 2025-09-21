<?php

    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");

    if (!isset($_SESSION["email_address"])) {
        header("Location: ../../index.php");
        exit();
    }

    if (!isset($_SERVER['HTTP_REFERER'])) {
        //die("Access Denied: Direct URL access is not allowed.");
        header("Location: ../../index.php");
        exit();
    }

    include '../model/dbconn.php'

?>