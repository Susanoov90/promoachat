<?php 
if(isset($_GET['msgcookiesave']) || isset($_GET['msgcookiesave'],$_GET['premium'])){
    if(!isset($_SESSION['sessionUSER'])){
        session_start();
    }
    require_once("functions/db_connexion.php");
    require_once("functions/displayData.php");

    //Recherche dans les clients inscrits
    $request_pub = "SELECT * FROM publication ORDER BY day_post DESC, time_post DESC";
    $prepare_pub = $ct->prepare($request_pub);
    $execute_pub = $prepare_pub->execute(array($_SESSION['sessionUSER']));
    $nb_ligne_pub = $prepare_pub->RowCount();

    $request_photo = "SELECT photo_pub FROM publication";
    $prepare_photo = $ct->prepare($request_photo);
    $execute_photo = $prepare_photo->execute();
    $nb_ligne_photo = $prepare_photo->RowCount();



    if($nb_ligne_pub != FALSE){
        $donnee_pub= $prepare_pub->fetch();
        $donnee_json = json_encode($donnee_pub);
        
    }

    if($nb_ligne_photo != FALSE){
        $donnee_photo= $prepare_photo->fetch();

        $donnee_json_2 = json_encode($donnee_photo);
    }

    // $request_affichePP="SELECT profile_picture FROM client_premium WHERE login_premium=?";
    // $prepare_affichePP = $ct->prepare($request_affichePP);
    // $execute_affichePP = $prepare_affichePP->execute(array($donnee_pub['login_user']));
    // $nb_ligne_affichePP = $prepare_affichePP->RowCount();

    // if($nb_ligne_affichePP != FALSE){
    //     $donnee_affichePP= $prepare_affichePP->fetch();
    //     $donnee_json_2 = json_encode($donnee_affichePP);

    // } else{
    //     echo 'ca na pas marché';
    //     var_dump($prepare_affichePP);
    //     var_dump($execute_affichePP);
    //     var_dump($donnee_pub['login_user']);
    // }



}