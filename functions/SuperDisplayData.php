<?php 
    if (!isset($_SESSION['adminUser'])) {
    session_start();
    }
    require_once("functions/db_connexion.php");

    //Recherche dans les clients inscrits qui ne sont pas premium
    $request_AdminSelect = "SELECT * FROM client_inscrit AS A LEFT JOIN client_premium AS B ON A.login_inscrit=B.login_premium WHERE B.login_premium is NULL";
    $prepare_AdminSelect = $ct->prepare($request_AdminSelect);
    $execute_AdminSelect = $prepare_AdminSelect->execute();
    $nb_ligne_AdminSelect = $prepare_AdminSelect->RowCount();

    if($nb_ligne_AdminSelect != FALSE){
        $donnee_AdminSelect= $prepare_AdminSelect->fetch();

        $donnee_json_AdminSelect = json_encode($donnee_AdminSelect);

    }

    //Recherche le nombre de clients inscrits qui ne sont pas premium 
    $request_CountAdminSelect = "SELECT COUNT(id_inscrit) AS nbInscrit FROM client_inscrit AS A LEFT JOIN client_premium AS B ON A.login_inscrit=B.login_premium WHERE B.login_premium is NULL";
    $prepare_CountAdminSelect = $ct->prepare($request_CountAdminSelect);
    $execute_CountAdminSelect = $prepare_CountAdminSelect->execute();
    $nb_ligne_CountAdminSelect = $prepare_CountAdminSelect->RowCount();

    if($nb_ligne_CountAdminSelect != FALSE){
        $donnee_CountAdminSelect= $prepare_CountAdminSelect->fetch();

        $donnee_json_CountAdminSelect = json_encode($donnee_CountAdminSelect);

    }
    

    //Recherche dans les clients premium pour completer le precedent select
    $request_AdminPremiumSelect = "SELECT * FROM client_premium";
    $prepare_AdminPremiumSelect = $ct->prepare($request_AdminPremiumSelect);
    $execute_AdminPremiumSelect = $prepare_AdminPremiumSelect->execute();
    $nb_ligne_AdminPremiumSelect = $prepare_AdminPremiumSelect->RowCount();

    if($nb_ligne_AdminPremiumSelect != FALSE){
        $donnee_AdminPremiumSelect= $prepare_AdminPremiumSelect->fetch();

        $donnee_json_AdminPremiumSelect = json_encode($donnee_AdminPremiumSelect);

    }

    //Recherche le nombre de clients premium pour completer le precedent select
    $request_CountAdminPremium = "SELECT COUNT(id_premium) AS nbPremium FROM client_premium";
    $prepare_CountAdminPremium = $ct->prepare($request_CountAdminPremium);
    $execute_CountAdminPremium = $prepare_CountAdminPremium->execute();
    $nb_ligne_CountAdminPremium = $prepare_CountAdminPremium->RowCount();

    if($nb_ligne_CountAdminPremium != FALSE){
        $donnee_CountAdminPremium= $prepare_CountAdminPremium->fetch();

        $donnee_json_CountAdminPremium = json_encode($donnee_CountAdminPremium);

    }

    //Recherche des administrateurs
    $request_OnlyAdministrator = "SELECT * FROM administrator";
    $prepare_OnlyAdministrator = $ct->prepare($request_OnlyAdministrator);
    $execute_OnlyAdministrator = $prepare_OnlyAdministrator->execute();
    $nb_ligne_OnlyAdministrator = $prepare_OnlyAdministrator->RowCount();

    if($nb_ligne_OnlyAdministrator != FALSE){
        $donnee_OnlyAdministrator= $prepare_OnlyAdministrator->fetch();

        $donnee_json_OnlyAdministrator = json_encode($donnee_OnlyAdministrator);

    }
    
    //Recherche des livreurs
    $request_OnlyLivreur = "SELECT * FROM livreur";
    $prepare_OnlyLivreur = $ct->prepare($request_OnlyLivreur);
    $execute_OnlyLivreur = $prepare_OnlyLivreur->execute();
    $nb_ligne_OnlyLivreur = $prepare_OnlyLivreur->RowCount();

    if($nb_ligne_OnlyLivreur != FALSE){
        $donnee_OnlyLivreur= $prepare_OnlyLivreur->fetch();

        $donnee_json_OnlyLivreur = json_encode($donnee_OnlyLivreur);

    }
    
    //Recherche des articles retrouvés en liste de souahits


    $request_WishlistSauvegarde = "SELECT SUM(nb_article_wishlist_choice) AS TotalInSauvegarde, nom_article FROM sauvegarde_wishlist_article GROUP BY nom_article ORDER BY TotalInSauvegarde DESC";
    $prepare_WishlistSauvegarde = $ct->prepare($request_WishlistSauvegarde);
    $execute_WishlistSauvegarde = $prepare_WishlistSauvegarde->execute();
    $nb_ligne_WishlistSauvegarde = $prepare_WishlistSauvegarde->RowCount();

    if($nb_ligne_WishlistSauvegarde != FALSE){
        $donnee_WishlistSauvegarde= $prepare_WishlistSauvegarde->fetch();
        $donnee_json_WishlistSauvegarde = json_encode($donnee_WishlistSauvegarde);

    }




    