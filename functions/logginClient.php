<?php
session_start();

require("functions/db_connexion.php");

if (isset($_POST['submit'])) {

    $tab = array($_POST['login'], $_POST['password']);

    //Recherche dans les clients inscrits
    $request = "SELECT * FROM client_inscrit WHERE login_inscrit=? AND mdp_inscrit=?";
    $prepare = $ct->prepare($request);
    $execute = $prepare->execute($tab);
    $nb_ligne = $prepare->fetchColumn();

    //Recherche dans les clients premium
    $request_premium = "SELECT * FROM client_premium WHERE login_premium=? AND mdp_premium=?";
    $prepare_premium = $ct->prepare($request_premium);
    $execute_premium = $prepare_premium->execute($tab);
    $nb_ligne_premium = $prepare_premium->fetchColumn();
    

    if ($_POST['password']=='' && $_POST['login']=='') {
        $error_msg = "Erreur All";
        header("Location: loginpage?error_all");
    } 

    elseif ($_POST['login']=='') {
        $error_msg = "Erreur Username";
        header("Location: loginpage.php?error_username");
    } 
    
    elseif ($_POST['password']=='') {
        $error_msg = "Erreur Password";
        header("Location: loginpage?error_password");
    } 

    elseif($nb_ligne == FALSE && $_POST['login']!='' && $_POST['password']!=''){
        $error_msg = 'Connexion $_POST et BD erreur';
        header("Location: loginpage?authentification_error");
    }
        
    elseif($nb_ligne != FALSE && $nb_ligne_premium == FALSE && isset($_POST['checkboxRemember'])) {

        $cookie_login = $_POST['login'];
        $cookie_password = $_POST['password'];

        $i = [];

        $array_cookie = array(
            0 => $cookie_login,
            1 => $cookie_password
        );

        $convert_array_cookie = json_encode($array_cookie, true); //Convertir tableau en string

        setcookie("cookiepass", $convert_array_cookie);

        $_SESSION["sessionUSER"] = $_POST['login'];

        $msg = "successconnexion";
        echo $msg;

        header("Location: index?msgcookiesave");
    } 
    
    elseif ($nb_ligne == TRUE && $nb_ligne_premium == FALSE && $_POST['checkboxRemember']!='') {
        $msg = "successconnexion";
        echo $msg;

        header("Location: index?msg");
    }

    //With Client Premium
    elseif($nb_ligne == FALSE && $nb_ligne_premium == FALSE && $_POST['login']!='' && $_POST['password']!=''){
        $error_msg = 'Connexion $_POST et BD erreur';
        header("Location: loginpage?authentification_error");
    }

    elseif($nb_ligne != FALSE && $nb_ligne_premium != FALSE && isset($_POST['checkboxRemember'])) {

        $cookie_login = $_POST['login'];
        $cookie_password = $_POST['password'];

        $i = [];

        $array_cookie = array(
            0 => $cookie_login,
            1 => $cookie_password
        );

        $convert_array_cookie = json_encode($array_cookie, true); //Convertir tableau en string

        setcookie("cookiepass", $convert_array_cookie);

        $_SESSION["sessionUSER"] = $_POST['login'];

        $msg = "successconnexion";
        echo $msg;

        header("Location: index?msgcookiesave&premium");
    } 
    
    elseif ($nb_ligne == TRUE && $nb_ligne_premium == TRUE && $_POST['checkboxRemember']!='') {
        $msg = "successconnexion";
        echo $msg;

        header("Location: index?msg&premium");
    }


}
