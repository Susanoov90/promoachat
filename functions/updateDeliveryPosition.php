<?php
if (isset($_GET['msgLivreur'])) {
    if (!isset($_SESSION['livreurUser'])) {
        session_start();
    }
    require_once("functions/db_connexion.php");
    require_once("functions/displayCommande.php");

    if (isset($_POST['submitPositionForLivreur'],$_GET['positionUserActually'],$_GET['DeliveryCourse'])) {
        $request_KissDelivery = "UPDATE commande
        SET login_livreur=?,
        longitude_livreur=?,
        latitude_livreur=?,
        accuracy_livreur=?

        WHERE id_commande=?";

        $prepare_KissDelivery = $ct->prepare($request_KissDelivery);
        $tab_KissDelivery = array($_SESSION['livreurUser'],$_POST['displayLong'],$_POST['displayLat'],$_POST['displayAccu'],$_GET['positionUserActually']);
        $execute_KissDelivery = $prepare_KissDelivery->execute($tab_KissDelivery);

        if ($execute_KissDelivery == TRUE) {
            $update_success = "Position Modifié avec succes, ne vous inquiétez pas du changement brusque. Nous faisons l'efoort de récalibrer votre position au plus vite !";
            echo 'yes ca marche';
            header("Location: delivery_LivreurFront.php?msgLivreur&positionUserActually=".$_GET['positionUserActually']."&DeliveryCourse&updating");
        } else{
            echo 'ca na pas marche keh';
            var_dump($request_KissDelivery);
            var_dump($prepare_KissDelivery);
            var_dump($tab_KissDelivery);
            var_dump($execute_KissDelivery);
            var_dump($_POST['displayLong']);
            var_dump($_POST['displayLat']);
        }
    } else{
        echo '<h1>chargement...</h1>';
    }
}
