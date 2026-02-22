<?php  
    require_once("functions/db_connexion.php");
    require_once("functions/displayData.php");
    require_once("functions/displayLivreur.php");

    if(isset($_GET['msgcookiesave']) || isset($_GET['msgcookiesave'],$_GET['premium'])){
        if(!isset($_SESSION['sessionUSER'])){
            session_start();
        }
    }

    if(isset($_POST['submitPosition'])){
        $request_giveLocalisationUser = "UPDATE client_premium
        SET longitude_premium=?,
        latitude_premium=?,
        accuracy_premium=?

        WHERE login_premium=?";
        $prepare_giveLocalisationUser = $ct->prepare($request_giveLocalisationUser);
        $tab_giveLocalisationUser = array($_POST['inputLong'],$_POST['inputLat'],$_POST['inputAccu'],$_SESSION['sessionUSER']);
        $execute_giveLocalisationUser = $prepare_giveLocalisationUser->execute($tab_giveLocalisationUser);

        $request_giveToCommande = "UPDATE commande
        SET longitude_premium=?,
        latitude_premium=?,
        accuracy_premium=?

        WHERE login_user=? AND id_commande=?";
        $prepare_giveToCommande = $ct->prepare($request_giveToCommande);
        $tab_giveToCommande = array($_POST['inputLong'],$_POST['inputLat'],$_POST['inputAccu'],$_SESSION['sessionUSER'],$_POST['idCommande']);
        $execute_giveToCommande = $prepare_giveToCommande->execute($tab_giveToCommande);


        if($execute_giveLocalisationUser == TRUE && $execute_giveToCommande == TRUE){
        $share_success = "PositionPartagé";

        header("Location: delivery_UserFront?msgcookiesave&premium&share_success");
        } else {
            echo 'ca na pas marché';
        }

    }
    
                


    