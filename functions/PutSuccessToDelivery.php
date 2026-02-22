<?php
if (isset($_GET['msgLivreur'])) {
    if (!isset($_SESSION['livreurUser'])) {
        session_start();
    }
    require_once("functions/db_connexion.php");

    $success_delivery= 1;

    if (isset($_POST['SuccessToDelivery'],$_GET['positionUserActually'],$_GET['DeliveryCourse'])) {
        $request_SucessDelivery = "UPDATE commande
        SET delivery_success=?

        WHERE id_commande=?";

        $prepare_SucessDelivery = $ct->prepare($request_SucessDelivery);
        $tab_SucessDelivery = array($success_delivery,$_GET['positionUserActually']);
        $execute_SucessDelivery = $prepare_SucessDelivery->execute($tab_SucessDelivery);

        if ($execute_SucessDelivery == TRUE) {
            $update_success = "Position Modifié avec succes, ne vous inquiétez pas du changement brusque. Nous faisons l'efoort de récalibrer votre position au plus vite !";
            echo 'yes ca marche';
            header("Location: CommandeSucessLivreur.php?msgLivreur&ThisDeliveryIsClear");
        } else{
            echo 'ca na pas marche keh';
            var_dump($request_SucessDelivery);
            var_dump($prepare_SucessDelivery);
            var_dump($tab_SucessDelivery);
            var_dump($execute_SucessDelivery);
        }
    } else{
        echo 'ca na pas marche hein';
    }
}
