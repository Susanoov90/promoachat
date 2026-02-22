<?php
if(isset($_GET['msgLivreur'])){
    if(!isset($_SESSION['livreurUser'])){
        session_start();
    }
    require_once("functions/db_connexion.php");

    //Recherche dans les commandes
    $request_displayCommande = "SELECT * FROM commande";
    $prepare_displayCommande = $ct->prepare($request_displayCommande);
    $execute_displayCommande = $prepare_displayCommande->execute();
    $nb_ligne_displayCommande = $prepare_displayCommande->RowCount();

    if($nb_ligne_displayCommande != FALSE){
        $donnee_displayCommande= $prepare_displayCommande->fetch();

        $donnee_json_displayCommande = json_encode($donnee_displayCommande);
    }

    //Recherche groupée des commandes
    // $request_groupeCommande = "SELECT * FROM commande WHERE id_commande=?";
    // $prepare_groupeCommande = $ct->prepare($request_groupeCommande);
    // $execute_groupeCommande = $prepare_groupeCommande->execute(array($donnee_displayCommande['id_commande'],));
    // $nb_ligne_groupeCommande = $prepare_groupeCommande->RowCount();

    // if($nb_ligne_groupeCommande != FALSE){
    //     $donnee_groupeCommande= $prepare_groupeCommande->fetch();

    //     $donnee_json_groupeCommande = json_encode($donnee_groupeCommande);

    // }

    //Recherche du nombre total de commande pour notification
    $request_numberCommande="SELECT COUNT(id_commande) AS nbTotalCommande FROM commande";
    $prepare_numberCommande = $ct->prepare($request_numberCommande);
    $execute_numberCommande = $prepare_numberCommande->execute();
    $nb_ligne_numberCommande = $prepare_numberCommande->RowCount();

    if($nb_ligne_numberCommande != FALSE){
        $donnee_numberCommande= $prepare_numberCommande->fetch();
        $donnee_numberCommande_json= json_encode($donnee_numberCommande);
    }

    //Recherche dans les commandes ou la livraison a été effectuée
    $request_WhereSuccessDeli = "SELECT * FROM commande WHERE delivery_success <> 0";
    $prepare_WhereSuccessDeli = $ct->prepare($request_WhereSuccessDeli);
    $execute_WhereSuccessDeli = $prepare_WhereSuccessDeli->execute();
    $nb_ligne_WhereSuccessDeli = $prepare_WhereSuccessDeli->RowCount();

    if($nb_ligne_WhereSuccessDeli != FALSE){
        $donnee_WhereSuccessDeli= $prepare_WhereSuccessDeli->fetch();

        $donnee_json_WhereSuccessDeli = json_encode($donnee_WhereSuccessDeli);

    }
    
    
    
}