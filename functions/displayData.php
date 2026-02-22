<?php
if(isset($_GET['msgcookiesave']) || isset($_GET['msgcookiesave'],$_GET['premium'])){
    if(!isset($_SESSION['sessionUSER'])){
        session_start();
    }
    require_once("functions/db_connexion.php");

    //Recherche dans les clients inscrits
    $request_1 = "SELECT * FROM client_inscrit WHERE login_inscrit=?";
    $prepare_1 = $ct->prepare($request_1);
    $execute_1 = $prepare_1->execute(array($_SESSION['sessionUSER']));
    $nb_ligne_1 = $prepare_1->RowCount();

    //Recherche dans les clients inscrits
    $request_2 = "SELECT * FROM client_premium WHERE login_premium=?";
    $prepare_2 = $ct->prepare($request_2);
    $execute_2 = $prepare_2->execute(array($_SESSION['sessionUSER']));
    $nb_ligne_2 = $prepare_2->RowCount();

    //Affiche tout de clients premium
    $request_allpremium = "SELECT * FROM client_premium WHERE login_premium <> ?";
    $prepare_allpremium = $ct->prepare($request_allpremium);
    $execute_allpremium = $prepare_allpremium->execute(array($_SESSION['sessionUSER']));
    $nb_ligne_allpremium = $prepare_allpremium->RowCount();

    if($nb_ligne_1 != FALSE && $nb_ligne_2 == FALSE){
        $donnee= $prepare_1->fetch();

        $donnee_json = json_encode($donnee);
    }
    elseif($nb_ligne_1 != FALSE && $nb_ligne_2 != FALSE){
        $donnee_premium= $prepare_2->fetch();

        $donnee_json = json_encode($donnee_premium);

    }

    if($nb_ligne_allpremium != FALSE){
        $donnee_allpremium= $prepare_allpremium->fetch();

        $donnee_json_all = json_encode($donnee_allpremium);

    }
}
