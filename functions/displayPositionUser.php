<?php
if (isset($_GET['msgLivreur'])) {
    if (!isset($_SESSION['livreurUser'])) {
        session_start();
    }
    require_once("functions/db_connexion.php");
    require_once("functions/displayCommande.php");



    if (isset($_POST['getHisPosition'])) {
        $id_commande=$_POST['id_commande'];
        //Recuperer position du client à afficher
        $request_displayHisPosition = "SELECT * FROM commande WHERE id_commande = ?";
        $prepare_displayHisPosition = $ct->prepare($request_displayHisPosition);
        $execute_displayHisPosition = $prepare_displayHisPosition->execute(array($_POST['id_commande']));
        $nb_ligne_displayHisPosition = $prepare_displayHisPosition->RowCount();

        if ($nb_ligne_displayHisPosition != FALSE) {
            $donnee_Position = $prepare_displayHisPosition->fetch();
            $donnee_json_displayHisPosition = json_encode($donnee_displayHisPosition);
            header("Location: delivery_LivreurFront.php?msgLivreur&positionUserActually=$id_commande");
        } else{
            echo 'ca na pas marché v1';
        }
    } elseif(isset($_POST['beginLivePosition'])){
        $id_commande=$_POST['id_commande'];
        //Recuperer position du client à afficher
        $request_displayHisPosition = "SELECT * FROM commande WHERE id_commande = ?";
        $prepare_displayHisPosition = $ct->prepare($request_displayHisPosition);
        $execute_displayHisPosition = $prepare_displayHisPosition->execute(array($_POST['id_commande']));
        $nb_ligne_displayHisPosition = $prepare_displayHisPosition->RowCount();

        if ($nb_ligne_displayHisPosition != FALSE) {
            $donnee_Position = $prepare_displayHisPosition->fetch();
            $donnee_json_displayHisPosition = json_encode($donnee_displayHisPosition);
            header("Location: delivery_LivreurFront.php?msgLivreur&positionUserActually=$id_commande&DeliveryCourse");
        } else{
            echo 'ca na pas marché v2 pour deliverycourse la';
        }

    }

    if(isset($_GET['positionUserActually'])){
        $request_getPos = "SELECT * FROM commande WHERE id_commande = ?";
        $prepare_getPos = $ct->prepare($request_getPos);
        $execute_getPos = $prepare_getPos->execute(array($_GET['positionUserActually']));
        $nb_ligne_getPos = $prepare_getPos->RowCount();
    
        if ($nb_ligne_getPos != FALSE) {
            $donnee_getPos = $prepare_getPos->fetch();
            $donnee_json_getPos = json_encode($donnee_getPos);
       } 
    } elseif(isset($_GET['positionUserActually'],$_GET['DeliveryCourse'])){
        $request_getPos = "SELECT * FROM commande WHERE id_commande = ?";
        $prepare_getPos = $ct->prepare($request_getPos);
        $execute_getPos = $prepare_getPos->execute(array($_GET['positionUserActually']));
        $nb_ligne_getPos = $prepare_getPos->RowCount();
    
        if ($nb_ligne_getPos != FALSE) {
            $donnee_getPos = $prepare_getPos->fetch();
            $donnee_json_getPos = json_encode($donnee_getPos);
       } 

    }
}
