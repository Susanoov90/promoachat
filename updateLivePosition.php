<?php
    if (isset($_GET['msgLivreur'])) {
        if (!isset($_SESSION['livreurUser'])) {
            session_start();
        }
        require_once("functions/db_connexion.php");
        require_once("functions/displayLivreur.php");
        echo "11";
        echo $_POST['lng_forAjax']." "."oklm";
            
            $message = $_POST['lng_forAjax']." ".$_POST['lat_forAjax']." ". $_POST['accuracy_forAjax'];
            file_put_contents('test.txt', $message);
            echo file_get_contents('test.txt');
            // if (isset($_GET['positionUserActually'], $_GET['DeliveryCourse'])) {
            //     if (isset($_POST['lng_forAjax'], $_POST['lat_forAjax'], $_POST['accuracy_forAjax'])) {
            //         $request_giveLocalisationLivreur = "UPDATE commande
            //         SET login_livreur=?,
            //         longitude_livreur=?,
            //         latitude_livreur=?,
            //         accuracy_livreur=?
            
            //         WHERE id_commande=?";
    
            //         $prepare_giveLocalisationLivreur = $ct->prepare($request_giveLocalisationLivreur);
            //         $tab_giveLocalisationLivreur = array($_SESSION['livreurUser'], $_POST['lng_forAjax'], $_POST['lat_forAjax'], $_POST['accuracy_forAjax'],$_GET['positionUserActually']);
            //         $execute_giveLocalisationLivreur = $prepare_giveLocalisationLivreur->execute($tab_giveLocalisationLivreur);
            //         if($execute_giveLocalisationLivreur == TRUE){
            //             var_dump($execute_giveLocalisationLivreur);
                        
            //         } else{
            //             var_dump($execute_giveLocalisationLivreur);
 
            //         }
            //     }
            // }
        
    }