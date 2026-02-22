<?php 

    if(isset($_POST['submitDeconnectClient'])){
        session_destroy();
        header('Location: loginpage.php');
    } elseif(isset($_POST['submitDeconnectSuperAdmin'])){
        session_destroy();
        header('Location: log_SuperAdmin.php');
    } elseif(isset($_POST['submitDeconnectLivreur'])){
        session_destroy();
        header('Location: log_delivery.php');
    } 

