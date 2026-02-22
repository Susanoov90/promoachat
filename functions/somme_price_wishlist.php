<?php
    require_once("functions/db_connexion.php");

    if(isset($_GET['msgcookiesave']) || isset($_GET['admin'])){
        $request_price="SELECT SUM(prix_article) AS prix_total FROM wishlist_article WHERE login_user=?";
        $prepare_price = $ct->prepare($request_price);
        $execute_price = $prepare_price->execute(array($_SESSION['sessionUSER']));
        $nb_ligne_price = $prepare_price->RowCount();
    
        if($nb_ligne_price != FALSE){
            $donnee_price= $prepare_price->fetch();
            $donnee_price_json= json_encode($donnee_price);
        }
    
    }
