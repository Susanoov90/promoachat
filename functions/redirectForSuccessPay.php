<?php
    require_once("functions/db_connexion.php");
    require_once("functions/displayWishlist.php");
    require_once("functions/somme_price_wishlist.php");
    require_once("functions/displayData.php");
    require_once("functions/displayNumberWishlist.php");


    if(isset($_GET['msgcookiesave']) || isset($_GET['msgcookiesave'],$_GET['premium'])){
        if(!isset($_SESSION['sessionUSER'])){
            session_start();
        }
    }

    if(isset($_GET['successPay'])){
        $id_commande = "COM_" . rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9);
        $day_commande = date('d-m-y');
        $time_commande=date('H:i:s');
        $info_delivery=0;
        $executions=array();
        do{
            $request_indirectCommande = "INSERT INTO commande(
                id_commande,
                nom_article,
                nb_article_wishlist_choice,
                prix_article,
                login_user,
                login_livreur,
                date_Commande,
                time_Commande,
                delivery_success,
                image_article,
                type_achatCommande,
                prix_livraison,
                longitude_premium,
                latitude_premium,
                accuracy_premium,
                longitude_livreur,
                latitude_livreur,
                accuracy_livreur
            ) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
    
            $prepare_indirectCommande = $ct->prepare($request_indirectCommande);
            $tab_indirectCommande = array($id_commande,$donnee_wishlist['nom_article'],$donnee_wishlist['nb_article_wishlist_choice'],$donnee_wishlist['prix_article'],$_SESSION['sessionUSER'],"",$day_commande,$time_commande,$info_delivery,$donnee_wishlist['image_article'],"Deja Payer Par Mobile Money",1000,"","","","","","",);
            
            $execute_indirectCommande = $prepare_indirectCommande->execute($tab_indirectCommande);

            array_push($executions,$execute_indirectCommande);
            
        }while($donnee_wishlist= $prepare_wish->fetch());

        if(count(array_unique($executions)) == TRUE){
            $successmsg = "ArticleAjouté";
            if(isset($_GET['msgcookiesave'],$_GET['premium'])){
                header("Location: removeMethod?msgcookiesave&premium&id=".$_SESSION['sessionUSER']);
            } 
            elseif(isset($_GET['msgcookiesave']) && !isset($_GET['premium'])){
                header("Location: removeMethod?msgcookiesave&id=".$_SESSION['sessionUSER']);
            }
        }

    }