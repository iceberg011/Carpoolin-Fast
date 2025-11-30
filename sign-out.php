<?php
    session_start();
    session_unset();  
    session_destroy(); 
    header("Location: 01_landing_page.php"); 
    exit();
?>
