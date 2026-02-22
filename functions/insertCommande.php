<?php
    require_once('functions/db_connexion.php');
    require_once('functions/displayWishlist.php');

    if(isset($_POST["submitCom"])){
        $id_commande = "COM_" . rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9);
        $day_commande = date('d-m-y');
        $time_commande=date('H:i:s');
        $info_delivery=0;
        $executions=array();
        do{
            $request_insertCommande = "INSERT INTO commande(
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
    
            $prepare_insertCommande = $ct->prepare($request_insertCommande);
            $tab_insertCommande = array($id_commande,$donnee_wishlist['nom_article'],$donnee_wishlist['nb_article_wishlist_choice'],$donnee_wishlist['prix_article'],$_SESSION['sessionUSER'],"",$day_commande,$time_commande,$info_delivery,$donnee_wishlist['image_article'],"Payer en Cash",1000,"","","","","","");
            
            $execute_insertCommande = $prepare_insertCommande->execute($tab_insertCommande);

            array_push($executions,$execute_insertCommande);
            
        }while($donnee_wishlist= $prepare_wish->fetch());

        if(count(array_unique($executions)) == TRUE){
            // $request_updateArticle = "UPDATE
            // SET "
            $successmsg = "ArticleAjouté";
            if(isset($_GET['msgcookiesave'],$_GET['premium'])){
                header("Location: removeMethod?msgcookiesave&premium&id=".$_SESSION['sessionUSER']);
            } 
            elseif(isset($_GET['msgcookiesave']) && !isset($_GET['premium'])){
                header("Location: removeMethod?msgcookiesave&id=".$_SESSION['sessionUSER']);
            }
        }

     }
     
