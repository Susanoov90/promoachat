<?php
    // session_start();
    require_once("functions/db_connexion.php");

    if(isset($_GET['msgcookiesave']) || isset($_GET['admin'])){
    //Recherche dans wishlist Article
    $request_wish = "SELECT * FROM wishlist_article WHERE login_user=?";
    $prepare_wish = $ct->prepare($request_wish);
    $execute_wish = $prepare_wish->execute(array($_SESSION['sessionUSER']));
    $nb_ligne_wish = $prepare_wish->RowCount();

    if($nb_ligne_wish != FALSE){
        $donnee_wishlist= $prepare_wish->fetch();
        $donnee_wishlist_json = json_encode($donnee_wishlist);
    }
}
