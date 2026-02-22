<?php
if(isset($_GET['msgcookiesave']) || isset($_GET['msgcookiesave'],$_GET['premium'])){

    require_once("functions/db_connexion.php");

    //Recherche dans les commandes
    $request_displayCommande = "SELECT * FROM commande WHERE login_user=?";
    $prepare_displayCommande = $ct->prepare($request_displayCommande);
    $execute_displayCommande = $prepare_displayCommande->execute(array($_SESSION['sessionUSER']));
    $nb_ligne_displayCommande = $prepare_displayCommande->RowCount();

    if($nb_ligne_displayCommande != FALSE){
        $donnee_displayCommande= $prepare_displayCommande->fetch();

        $donnee_json_displayCommande = json_encode($donnee_displayCommande);

    }

    //Recherche groupée des commandes
    // $request_groupeCommande = "SELECT * FROM commande WHERE id_commande=? AND login_user=?";
    // $prepare_groupeCommande = $ct->prepare($request_groupeCommande);
    // $execute_groupeCommande = $prepare_groupeCommande->execute(array($donnee_displayCommande['id_commande'],$_SESSION['sessionUSER']));
    // $nb_ligne_groupeCommande = $prepare_groupeCommande->RowCount();

    // if($nb_ligne_groupeCommande != FALSE){
    //     $donnee_groupeCommande= $prepare_groupeCommande->fetch();

    //     $donnee_json_groupeCommande = json_encode($donnee_groupeCommande);

    // }

    //Recherche du nombre total de commande pour notification
    $request_numberCommande="SELECT COUNT(id_commande) AS nbTotalCommande FROM commande WHERE login_user=?";
    $prepare_numberCommande = $ct->prepare($request_numberCommande);
    $execute_numberCommande = $prepare_numberCommande->execute(array($_SESSION['sessionUSER']));
    $nb_ligne_numberCommande = $prepare_numberCommande->RowCount();

    if($nb_ligne_numberCommande != FALSE){
        $donnee_numberCommande= $prepare_numberCommande->fetch();
        $donnee_numberCommande_json= json_encode($donnee_numberCommande);
    }

    if(isset($_GET['getDeliverPosFor'])){
        $request_ForTheDeliver = "SELECT * FROM commande WHERE id_commande=? AND login_user=?";
        $prepare_ForTheDeliver = $ct->prepare($request_ForTheDeliver);
        $execute_ForTheDeliver = $prepare_ForTheDeliver->execute(array($_GET['getDeliverPosFor'],$_SESSION['sessionUSER']));
        $nb_ligne_ForTheDeliver = $prepare_ForTheDeliver->RowCount();
    
        if($nb_ligne_ForTheDeliver != FALSE){
            $donnee_ForTheDeliver= $prepare_ForTheDeliver->fetch();
            $donnee_ForTheDeliver_json= json_encode($donnee_ForTheDeliver);
        }
    
    }
    
    
}