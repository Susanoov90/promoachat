<?php
    if(!isset($_SESSION['sessionUSER'])){
        session_start();
    } 
    if(isset($_SESSION['sessionUSER'])){
        require_once("functions/db_connexion.php");

        $request_number="SELECT COUNT(id_wishlist) AS nbTotalWishlist FROM wishlist_article WHERE login_user=?";
        $prepare_number = $ct->prepare($request_number);
        $execute_number = $prepare_number->execute(array($_SESSION['sessionUSER']));
        $nb_ligne_number = $prepare_number->RowCount();
    
        if($nb_ligne_number != FALSE){
            $donnee_number= $prepare_number->fetch();
            $donnee_number_json= json_encode($donnee_number);
        }
    
    }   

