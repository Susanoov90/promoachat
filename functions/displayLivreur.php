<?php
    if(isset($_GET['msgLivreur'])){
        if(!isset($_SESSION['livreurUser'])){
            session_start();
        }
        require_once("functions/db_connexion.php");
    
        $request_displayLivreur = "SELECT * FROM livreur WHERE login_livreur = ?";
        $prepare_displayLivreur = $ct->prepare($request_displayLivreur);
        $execute_displayLivreur = $prepare_displayLivreur->execute(array($_SESSION['livreurUser']));
        $nb_ligne_displayLivreur = $prepare_displayLivreur->RowCount();
        
        if($nb_ligne_displayLivreur != FALSE){
            $donnee_displayLivreur= $prepare_displayLivreur->fetch();
    
            $donnee_json_all = json_encode($donnee_displayLivreur);
    
        }
    
    }