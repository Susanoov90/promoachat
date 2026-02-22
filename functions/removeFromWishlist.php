<?php
    require_once("functions/db_connexion.php");
    require_once("functions/displayWishlist.php");
    $id=$_GET['id'];

    if(isset($_POST['submitdelete'])){
        $request_removeWishlist ="DELETE FROM wishlist_article WHERE login_user=?";
        $prepare_removeWishlist = $ct->prepare($request_removeWishlist);
        $execute_removeWishlist = $prepare_removeWishlist->execute(array($id));
        $nb_ligne_removeWishlist = $prepare_removeWishlist->RowCount();
    
        if($execute_removeWishlist == TRUE){
            if(isset($_GET['msgcookiesave'],$_GET['premium'])){
                header("Location: index?msgcookiesave&premium&validateCommande");
            } 
            elseif(isset($_GET['msgcookiesave']) && !isset($_GET['premium'])){
                header("Location: index?msgcookiesave&validateCommande");
            }
        }
    }



