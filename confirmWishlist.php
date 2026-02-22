<?php
if (isset($_GET['msgcookiesave']) /*&& isset($_SESSION['msgcookiesave'])*/) {
    session_start();

    include("functions/db_connexion.php");

    if (isset($_POST['submitWish'])) {
        $user = $_POST['user'];
        $image = $_POST['image'];
        $nom_art = $_POST['nom_art'];

        $id_wishlist = "WISHLIST_" . rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9);
        $nb_choice = $_POST['nb_article_choice'];
        $prix = $_POST['prix'] * $_POST['nb_article_choice'];

        //SELECTIONNEZ DANS WISHLIST POUR VOIR SI CA EXISTE
            $request_selectExistant = "SELECT * from wishlist_article WHERE nom_article=? AND login_user=?";
            $prepare_selectExistant = $ct->prepare($request_selectExistant);
            $tab_selectExistant = array($nom_art, $user);

            $execute_selectExistant = $prepare_selectExistant->execute($tab_selectExistant);
            $nb_ligne_selectExistant = $prepare_selectExistant->RowCount();

            if($nb_ligne_selectExistant != FALSE){
                $donnee_selectExistant= $prepare_selectExistant->fetch();
                $donnee_json_selectExistant = json_encode($donnee_selectExistant);

                $new_nb_choice =  $donnee_selectExistant['nb_article_wishlist_choice']+$nb_choice;
                $new_price = $donnee_selectExistant['prix_article']+$prix-1500;

                //Mettre a jour l'article dans la wishlist
                    $request_updateExistant = "UPDATE wishlist_article
                    SET nb_article_wishlist_choice=?,
                    prix_article=?
            
                    WHERE nom_article=? AND login_user=?";

                    $prepare_updateExistant = $ct->prepare($request_updateExistant);
                    $tab_updateExistant = array($new_nb_choice, $new_price, $nom_art, $user);
                    $execute_updateExistant = $prepare_updateExistant->execute($tab_updateExistant);

                    //Mettre a jour la sauvegarde
                        $request_updateSauvegarde = "UPDATE sauvegarde_wishlist_article
                        SET nb_article_wishlist_choice=?,
                        prix_article=?
                
                        WHERE nom_article=? AND login_user=?";
                        
                        $prepare_updateSauvegarde = $ct->prepare($request_updateSauvegarde);
                        $tab_updateSauvegarde = array($new_nb_choice, $new_price, $nom_art, $user);
                        $execute_updateSauvegarde = $prepare_updateSauvegarde->execute($tab_updateSauvegarde);
                    //Fin Mettre a jour la sauvegarde


                    if($execute_updateExistant == TRUE){
                        $successmsg = "WishlistMiseajour!";
                        if(isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && !isset($_GET['admin'])){
                            header("Location: wishlist_article?msgcookiesave");
                        } elseif (isset($_GET['msgcookiesave']) && isset($_GET['premium']) && !isset($_GET['admin'])){
                            header("Location: wishlist_article?msgcookiesave&premium");
                        }    
                    }
                //Fin Mettre a jour l'article dans la wishlist            
            }
        //FIN SELECTIONNEZ DANS WISHLIST POUR VOIR SI CA EXISTE

    
        else {
            $request = "INSERT INTO wishlist_article(id_wishlist, image_article, nom_article, nb_article_wishlist_choice, prix_article, login_user) VALUES(?,?,?,?,?,?)";

            $prepare = $ct->prepare($request);
            $tab = array($id_wishlist, $image, $nom_art, $nb_choice, $prix, $user);
    
            $execute = $prepare->execute($tab);
    
            //Ajout dans la sauvegarde de wishlist
            $request_AnotherWishlist = "INSERT INTO sauvegarde_wishlist_article(id_wishlist, image_article, nom_article, nb_article_wishlist_choice, prix_article, login_user) VALUES(?,?,?,?,?,?)";
    
            $prepare_AnotherWishlist = $ct->prepare($request_AnotherWishlist);
            $tab_AnotherWishlist = array($id_wishlist, $image, $nom_art, $nb_choice, $prix, $user);
            
            $execute_AnotherWishlist = $prepare_AnotherWishlist->execute($tab_AnotherWishlist);
            //Fin Ajout dans la sauvegarde de wishlist
    
            if ($execute == TRUE) {
                $successmsg = "WishlistMiseajour!";
                if(isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && !isset($_GET['admin'])){
                    header("Location: wishlist_article?msgcookiesave");
                } elseif (isset($_GET['msgcookiesave']) && isset($_GET['premium']) && !isset($_GET['admin'])){
                    header("Location: wishlist_article?msgcookiesave&premium");
                }
            } else {
                echo 'Ca na pas marché';
                var_dump($id_wishlist, $image, $nom_art, $nb_choice, $prix, $user, $execute, $prepare, $tab);
            }    
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/customWishWish.css">
    <title>Document</title>
</head>

<body>
    <div class="container h-100 d-flex align-items-center justify-content-center">
        <form action="" class="row align-self-center centerCard" method='post'>
            <div class="card centerCard" style="width: 34rem;">
                <img src="./assets/img/article/real_Article/<?php echo $_SESSION['image_article'] ?>" class="card-img-top" alt="...">
                <div style="display : none">
                    <input name="image" value="<?php echo $_SESSION['image_article'] ?>" type="text">
                    <input name="user" value="<?php echo $_SESSION['sessionUSER'] ?>" type="text">
                    <input name="prix" value="<?php echo $_SESSION['prix_article'] ?>" type="text">
                </div>
                <div class="card-body">
                    <h5 class="card-title">Ajout Wishlist</h5>
                    <p class="card-text">Voulez vous ajouter cet article à votre liste de souhaits ?</p>
                    <p class="card-text">Si oui, alors inscrivez le nombre d'article que vous voulez acheter</p>
                    <div class="inlineUse">
                        <hr>
                        <input style="width: 24rem;" type="number" name="nb_article_choice" id="nb_wishlist" placeholder="Ecrivez le nombre d'article que vous voulez acheter"> <br>
                        <input type="text" name="nom_art" readonly value="<?php echo $_SESSION['nom_article'] ?>"> <br> <br>
                        <!-- <button id="btn" onclick="updatePrice()" class="btn btn-success">Générer le prix</button> -->
                        <hr>
                    </div>
                    <input type="submit" name="submitWish" value="Oui !" class="btn btn-primary">
                    <?php if (isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && !isset($_GET['admin'])) : ?>
                        <a href="shop?msgcookiesave" class="btn btn-danger">Non</a>
                    <?php elseif (isset($_GET['msgcookiesave']) && isset($_GET['premium']) && !isset($_GET['admin'])) : ?>
                        <a href="shop?msgcookiesave&premium" class="btn btn-danger">Non</a>
                    <?php endif; ?>

                </div>
            </div>
        </form>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
</body>

</html>