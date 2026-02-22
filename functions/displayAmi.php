<?php
    if(isset($_GET['msgcookiesave']) || isset($_GET['msgcookiesave'],$_GET['premium'])){
        if(!isset($_SESSION['sessionUSER'])){
            session_start();
        }
        require_once("functions/db_connexion.php");
        require_once("functions/displayData.php");

        //Recherche dans la table d'ami
        $request_ami = "SELECT * FROM amis WHERE login_premium=?";
        $prepare_ami = $ct->prepare($request_ami);
        $execute_ami = $prepare_ami->execute(array($_SESSION['sessionUSER']));
        $nb_ligne_ami = $prepare_ami->RowCount();

        if($nb_ligne_ami != FALSE){
            $donnee_ami= $prepare_ami->fetch();
            $donnee_json = json_encode($donnee_ami);
            
        }

        //Trouver nombre de followers
        $request_nbami="SELECT COUNT(ami_login) AS nbTotalAmi FROM amis WHERE login_premium=?";
        $prepare_nbami = $ct->prepare($request_nbami);
        $execute_nbami = $prepare_nbami->execute(array($_SESSION['sessionUSER']));
        $nb_ligne_nbami = $prepare_nbami->RowCount();
    
        if($nb_ligne_nbami != FALSE){
            $donnee_nbami= $prepare_nbami->fetch();
            $donnee_nbami_json= json_encode($donnee_nbami);
        }

        //Trouver nombre de followings
        $request_nbfollowing="SELECT COUNT(login_premium) AS nbTotalfollowing FROM amis WHERE ami_login=?";
        $prepare_nbfollowing = $ct->prepare($request_nbfollowing);
        $execute_nbfollowing = $prepare_nbfollowing->execute(array($_SESSION['sessionUSER']));
        $nb_ligne_nbfollowing = $prepare_nbfollowing->RowCount();
    
        if($nb_ligne_nbfollowing != FALSE){
            $donnee_nbfollowing= $prepare_nbfollowing->fetch();
            $donnee_nbfollowing_json= json_encode($donnee_nbfollowing);
        }

        //Verifie le following
    

    }    
    