<?php
session_start();

require("functions/db_connexion.php");

if (isset($_POST['submitSuperAdmin'])) {

    $tab = array($_POST['login'], $_POST['password']);

    //Recherche dans les clients inscrits
    $request = "SELECT * FROM superadministrator WHERE login_superadministrator=? AND mdp_superadministrator=?";
    $prepare = $ct->prepare($request);
    $execute = $prepare->execute($tab);
    $nb_ligne = $prepare->fetchColumn();

    if ($_POST['password']=='' && $_POST['login']=='') {
        $error_msg = "Erreur All";
        header("Location: log_SuperAdmin?error_all");
    } 

    elseif ($_POST['login']=='') {
        $error_msg = "Erreur Username";
        header("Location: log_SuperAdmin?error_username");
    } 
    
    elseif ($_POST['password']=='') {
        $error_msg = "Erreur Password";
        header("Location: log_SuperAdmin?error_password");
    } 

    elseif($nb_ligne == FALSE && $_POST['login']!='' && $_POST['password']!=''){
        $error_msg = 'Connexion $_POST et BD erreur';
        header("Location: log_SuperAdmin?authentification_error");
    }

    elseif ($nb_ligne != FALSE) {
        $msg = "successconnexion";
        echo $msg;

        $_SESSION['adminUser']=$_POST['login'];

        header("Location: indexSuperAdmin?msg");
    }
        
    // elseif($nb_ligne != FALSE && isset($_POST['checkboxRemember'])) {

    //     $cookie_login = $_POST['login'];
    //     $cookie_password = $_POST['password'];

    //     $i = [];

    //     $array_cookie = array(
    //         0 => $cookie_login,
    //         1 => $cookie_password
    //     );

    //     $convert_array_cookie = json_encode($array_cookie, true); //Convertir tableau en string

    //     setcookie("cookiepass", $convert_array_cookie);

    //     $_SESSION["sessionUSER"] = $_POST['login'];

    //     $msg = "successconnexion";
    //     echo $msg;

    //     header("Location: index?msgcookiesave");
    // } 

}
