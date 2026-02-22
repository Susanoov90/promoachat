<?php
    require_once("functions/db_connexion.php");
    require_once("functions/displayWishlist.php");

    if(isset($_POST['submitOnlyOneArticle'])){
        $request_removeOnlyOneArticle ="DELETE FROM wishlist_article WHERE id_wishlist=?";
        $prepare_removeOnlyOneArticle = $ct->prepare($request_removeOnlyOneArticle);
        $execute_removeOnlyOneArticle = $prepare_removeOnlyOneArticle->execute(array($_POST['idWish']));
        $nb_ligne_removeOnlyOneArticle = $prepare_removeOnlyOneArticle->RowCount();
    
        if($execute_removeOnlyOneArticle == TRUE){
            if(isset($_GET['msgcookiesave'],$_GET['premium'])){
                header("Location: wishlist_article?msgcookiesave&premium&deleteSuccess");
            } 
            elseif(isset($_GET['msgcookiesave']) && !isset($_GET['premium'])){
                header("Location: wishlist_article?msgcookiesave&deleteSuccess");
            }
        }

    }