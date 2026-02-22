<?php
if (isset($_GET['msgcookiesave']) || isset($_GET['msgcookiesave'], $_GET['premium']) || isset($_GET['msgcookiesave'], $_GET['admin'])) {
    if (!isset($_SESSION['sessionUSER'])) {
        session_start();
    }
    include("functions/displayWishlist.php");
    include("functions/somme_price_wishlist.php");
    include("functions/displayData.php");
    require("functions/displayNumberWishlist.php");
    include("functions/insertCommande.php");
    require("functions/displayCommande.php");
    include("functions/removeOnlyOneArticle.php");

    $price=$donnee_price['prix_total'];


    // include("pay.php");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="apple-touch-icon" href="assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">

    <!-- Load fonts style after rendering the layout styles -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <script src="https://cdn.fedapay.com/checkout.js?v=1.1.7"></script>
    <script src="https://kit.fontawesome.com/5c7c3a440b.js" crossorigin="anonymous"></script>


    <title>Liste de Souhaits</title>
</head>

<body>
    <!--Modal pour Valider Commande à la livraison-->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Confirmation de la commande</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Etes-vous sur de valider cette commande et de la solder à la livraison main à main avec le livreur ?
                </div>
                <form class="modal-footer" method='post' enctype="multipart/form-data">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">Annuler !</button>
                    <button type="submit" name="submitCom" class="btn btn-success">Valider</button>
                </form>
            </div>
        </div>
    </div>
    <!--Fin Modal-->

    <!-- Start Top Nav -->
    <nav class="navbar navbar-expand-lg bg-dark navbar-light d-none d-lg-block" id="templatemo_nav_top">
        <div class="container text-light">
            <div class="w-100 d-flex justify-content-between">
                <div>
                    <i class="fa fa-envelope mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="mailto:PromoAchat11@gmail.com">PromoAchat11@gmail.com</a>
                    <i class="fa fa-phone mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="tel:+225 0143161627">+225 0143161627 || Cliquer pour contacter le service d'assistance</a>
                </div>
                <div>
                    <a class="text-light" href="https://fb.com/templatemo" target="_blank" rel="sponsored"><i class="fab fa-facebook-f fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="https://twitter.com/" target="_blank"><i class="fab fa-twitter fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="https://www.linkedin.com/" target="_blank"><i class="fab fa-linkedin fa-sm fa-fw"></i></a>
                </div>
            </div>
        </div>
    </nav>
    <!-- Close Top Nav -->


    <!-- Header -->
    <?php if (isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && !isset($_GET['admin'])) : ?>
        <nav class="navbar navbar-expand-lg navbar-light shadow">
            <div class="container d-flex justify-content-between align-items-center">


                <a class="navbar-brand text-success logo h1 align-self-center" href="index.php">
                    <img class="logo__imageLink" src="./assets/img/logo/real3.png" alt="" srcset="">
                </a>


                <!-- <div class="div__forNone">NaN</div> -->
                <!-- <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#templatemo_main_nav" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button> -->

                <div class="align-self-center collapse navbar-collapse flex-fill  d-lg-flex justify-content-lg-between" id="templatemo_main_nav">
                    <div class="flex-fill">
                        <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?msgcookiesave">Accueil</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="about.php?msgcookiesave">A propos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="shop.php?msgcookiesave">Boutique</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="contact.php?msgcookiesave">Contact</a>
                            </li>
                        </ul>
                    </div>
                    <div class="navbar align-self-center d-flex">
                        <!-- <div class="d-lg-none flex-sm-fill mt-3 mb-4 col-7 col-sm-auto pr-3">
                            <div class="input-group">
                                <input type="text" class="form-control" id="inputMobileSearch" placeholder="Search ...">
                                <div class="input-group-text">
                                    <i class="fa fa-fw fa-search"></i>
                                </div>
                            </div>
                        </div> -->
                        <!-- <a class="nav-icon d-none d-lg-inline" href="#" data-bs-toggle="modal" data-bs-target="#templatemo_search">
                            <i class="fa fa-fw fa-search text-dark mr-2"></i>
                        </a> -->
                        <a class="nav-icon position-relative text-decoration-none" href="delivery_UserFront?msgcookiesave">
                            <!-- <i class="fa fa-fw fa-search text-dark mr-2"></i> -->
                            <i class="fa-solid fa-truck"></i>
                            <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark">
                                <?php if (isset($donnee_numberCommande['nbTotalCommande'])) {
                                    echo $donnee_numberCommande['nbTotalCommande'];
                                }  ?>
                            </span>
                        </a>
                        <a class="nav-icon position-relative text-decoration-none" href="wishlist_article.php?msgcookiesave">
                            <i class="fa fa-fw fa-cart-arrow-down text-dark mr-1"></i> <!--Wishlist-->
                            <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark">
                                <?php if (isset($donnee_number['nbTotalWishlist'])) {
                                    echo $donnee_number['nbTotalWishlist'];
                                }  ?>
                            </span>
                        </a>
                        <a class="nav-icon position-relative text-decoration-none" href="userProfile.php?msgcookiesave">
                            <i class="fa fa-fw fa-user text-dark mr-3"></i>
                            <span class="position-absolute top-0 left-100 translate-middle badge text-dark">🟢</span>
                        </a>
                    </div>
                </div>

            </div>
        </nav>
    <?php elseif (isset($_GET['msgcookiesave']) && isset($_GET['premium']) && !isset($_GET['admin'])) : ?>
        <nav class="navbar navbar-expand-lg navbar-light shadow">
            <div class="container d-flex justify-content-between align-items-center">


                <a class="navbar-brand text-success logo h1 align-self-center" href="index.php?msgcookiesave&premium">
                    <img class="logo__imageLink" src="./assets/img/logo/real3.png" alt="" srcset="">
                </a>


                <!-- <div class="div__forNone">NaN</div> -->
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#templatemo_main_nav" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="align-self-center collapse navbar-collapse flex-fill  d-lg-flex justify-content-lg-between" id="templatemo_main_nav">
                    <div class="flex-fill">
                        <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?msgcookiesave&premium">Accueil</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="about.php?msgcookiesave&premium">A propos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="shop.php?msgcookiesave&premium">Boutique</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="contact.php?msgcookiesave&premium">Contact</a>
                            </li>
                        </ul>
                    </div>
                    <div class="navbar align-self-center d-flex">
                        <div class="d-lg-none flex-sm-fill mt-3 mb-4 col-7 col-sm-auto pr-3">
                            <!-- <div class="input-group">
                                <input type="text" class="form-control" id="inputMobileSearch" placeholder="Search ...">
                                <div class="input-group-text">
                                    <i class="fa fa-fw fa-search"></i>
                                </div>
                            </div> -->
                        </div>
                        <a class="nav-icon position-relative text-decoration-none" href="delivery_UserFront?msgcookiesave&premium">
                            <!-- <i class="fa fa-fw fa-search text-dark mr-2"></i> -->
                            <i class="fa-solid fa-truck"></i>
                            <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark">
                                <?php if (isset($donnee_numberCommande['nbTotalCommande'])) {
                                    echo $donnee_numberCommande['nbTotalCommande'];
                                }  ?>
                            </span>
                        </a>
                        <a class="nav-icon position-relative text-decoration-none" href="indexNetwork.php?msgcookiesave&premium">
                            <!-- <i class="fa fa-fw fa-search text-dark mr-2"></i> -->
                            <i class="fa-solid fa-users fa-bounce"></i>
                        </a>
                        <a class="nav-icon position-relative text-decoration-none" href="wishlist_article.php?msgcookiesave&premium">
                            <i class="fa fa-fw fa-cart-arrow-down text-dark mr-1"></i> <!--Wishlist-->
                            <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark">
                                <?php if (isset($donnee_number['nbTotalWishlist'])) {
                                    echo $donnee_number['nbTotalWishlist'];
                                }  ?>
                            </span>
                        </a>
                        <a class="nav-icon position-relative text-decoration-none" href="userProfile.php?msgcookiesave&premium">
                            <i class="fa fa-fw fa-user text-dark mr-3"></i>
                            <span class="position-absolute top-0 left-100 translate-middle badge text-dark">🟣</span>
                        </a>
                    </div>
                </div>

            </div>
        </nav>
    <?php elseif (isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && isset($_GET['admin'])) : ?>
        <nav class="navbar navbar-expand-lg navbar-light shadow">
            <div class="container d-flex justify-content-between align-items-center">


                <a class="navbar-brand text-success logo h1 align-self-center" href="index.php?msgcookiesave&premium">
                    <img class="logo__imageLink" src="./assets/img/logo/real3.png" alt="" srcset="">
                </a>


                <!-- <div class="div__forNone">NaN</div> -->
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#templatemo_main_nav" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="align-self-center collapse navbar-collapse flex-fill  d-lg-flex justify-content-lg-between" id="templatemo_main_nav">
                    <div class="flex-fill">
                        <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?msgcookiesave&premium">Accueil</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="about.php?msgcookiesave&premium">A propos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="shop.php?msgcookiesave&premium">Boutique</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="contact.php?msgcookiesave&premium">Contact</a>
                            </li>
                        </ul>
                    </div>
                    <div class="navbar align-self-center d-flex">
                        <div class="d-lg-none flex-sm-fill mt-3 mb-4 col-7 col-sm-auto pr-3">
                            <!-- <div class="input-group">
                                <input type="text" class="form-control" id="inputMobileSearch" placeholder="Search ...">
                                <div class="input-group-text">
                                    <i class="fa fa-fw fa-search"></i>
                                </div>
                            </div> -->
                        </div>
                        <a class="nav-icon position-relative text-decoration-none" href="indexNetwork.php?msgcookiesave&premium">
                            <!-- <i class="fa fa-fw fa-search text-dark mr-2"></i> -->
                            <i class="fa-solid fa-users fa-bounce"></i>
                        </a>
                        <a class="nav-icon position-relative text-decoration-none" href="wishlist_article.php?msgcookiesave&premium">
                            <i class="fa fa-fw fa-cart-arrow-down text-dark mr-1"></i> <!--Wishlist-->
                            <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark">
                                <?php if (isset($donnee_number['nbTotalWishlist'])) {
                                    echo $donnee_number['nbTotalWishlist'];
                                }  ?>
                            </span>
                        </a>
                        <a class="nav-icon position-relative text-decoration-none" href="userProfile.php?msgcookiesave&premium">
                            <i class="fa fa-fw fa-user text-dark mr-3"></i>
                            <span class="position-absolute top-0 left-100 translate-middle badge text-dark">🟤</span>
                        </a>
                    </div>
                </div>

            </div>
        </nav>
    <?php else : ?>
        <nav class="navbar navbar-expand-lg navbar-light shadow">
            <div class="container d-flex justify-content-between align-items-center">

                <a class="navbar-brand text-success logo h1 align-self-center" href="index.php">
                    <img class="logo__imageLink" src="./assets/img/logo/real3.png" alt="" srcset="">
                </a>


                <!-- <div class="div__forNone">NaN</div> -->
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#templatemo_main_nav" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="align-self-center collapse navbar-collapse flex-fill  d-lg-flex justify-content-lg-between" id="templatemo_main_nav">
                    <div class="flex-fill">
                        <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="index.php">Accueil</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="about.php">A propos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="shop.php">Boutique</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="contact.php">Contact</a>
                            </li>
                        </ul>
                    </div>
                    <div class="navbar align-self-center d-flex">
                        <!-- <div class="d-lg-none flex-sm-fill mt-3 mb-4 col-7 col-sm-auto pr-3">
                            <div class="input-group">
                                <input type="text" class="form-control" id="inputMobileSearch" placeholder="Search ...">
                                <div class="input-group-text">
                                    <i class="fa fa-fw fa-search"></i>
                                </div>
                            </div>
                        </div> -->
                        <!-- <a class="nav-icon d-none d-lg-inline" href="#" data-bs-toggle="modal" data-bs-target="#templatemo_search">
                            <i class="fa fa-fw fa-search text-dark mr-2"></i>
                        </a> -->
                        <a class="nav-icon position-relative text-decoration-none" href="wishlist_article.php">
                            <i class="fa fa-fw fa-cart-arrow-down text-dark mr-1"></i>
                            <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark"></span>
                        </a>
                        <a class="nav-icon position-relative text-decoration-none" data-bs-toggle="modal" data-bs-target="#exampleModal" href="#">
                            <i class="fa fa-fw fa-user text-dark mr-3"></i>
                            <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark"></span>
                        </a>
                    </div>
                </div>

            </div>
        </nav>
    <?php endif; ?>
    <!-- Close Header -->

    <!--Wishlist Section-->
    <?php if (isset($_GET['msgcookiesave'])) : ?>
        <!-- Shopping Cart -->
        <?php if (isset($donnee_wishlist)) : ?>
            <div class="py-3 py-md-5 bg-light">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="shopping-cart">
                                <div class="cart-header d-none d-sm-none d-mb-block d-lg-block m-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h4>Article(s)</h4>
                                        </div>
                                        <div class="col-md-2">
                                            <h4>Prix</h4>
                                        </div>
                                        <div class="col-md-2">
                                            <h4>Quantité(s)</h4>
                                        </div>
                                        <div class="col-md-2">
                                            <h4>Cas Options</h4>
                                        </div>
                                    </div>
                                </div>


                                <?php do { ?>
                                    <div class="cart-item border-top border-dark m-1">
                                        <div class="row">
                                            <div class="col-md-6 my-auto">
                                                <a href="">
                                                    <label class="product-name">
                                                        <img src="./assets/img/article/real_Article/<?php echo $donnee_wishlist['image_article'] ?>" style="width: 50px; height: 50px" alt="">
                                                        <?php echo $donnee_wishlist['nom_article'] ?>
                                                    </label>
                                                </a>
                                            </div>
                                            <div class="col-md-2 my-auto">
                                                <label class="price">
                                                    <span id="prix_article">
                                                        <?php echo $donnee_wishlist['prix_article'] ?> FCFA
                                                    </span>
                                                </label>
                                            </div>
                                            <div class="col-md-2 col-7 my-auto">
                                                <div class="quantity">
                                                    <div class="input-group m-4">
                                                        <!-- <span class="btn btn1"><i class="fa fa-minus"></i></span> -->
                                                        <span id="nb_article"><?php echo $donnee_wishlist['nb_article_wishlist_choice'] ?></span>
                                                        <!-- <span class="btn btn1"><i class="fa fa-plus"></i></span> -->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2 col-5 my-auto">
                                                <form class="remove" method='post' enctype="multipart/form-data">
                                                    <input type="hidden" name="idWish" style="width: 100%" value="<?php echo $donnee_wishlist['id_wishlist']; ?>">
                                                    <button type="submit" name="submitOnlyOneArticle" class="btn btn-danger btn-sm">
                                                        <i class="fa fa-trash"></i> Retirer
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php } while ($donnee_wishlist = $prepare_wish->fetch()) ?>

                            </div>

                        </div>
                    </div>

                    <div class="card mb-5">
                        <div class="card-body p-4">
                            <a href="shop.php">
                                <button class="float-start btn btn-warning">
                                    < Continuer Vers la boutique </button>
                            </a>

                            <div class="float-start m-1 ml-3">
                                <p class="mb-0 me-5 d-flex align-items-center">
                                    <span class="small text-muted me-2">Total :</span>
                                    <span id="total" class="Total lead fw-normal">
                                        <?php echo $donnee_price['prix_total'] ?> FCFA
                                    </span>
                                </p>
                            </div>
                            <!-- <form action="" method="post"> -->
                            <form class="getnone" id="formCheckout" action="index?msgcookiesave&<?php if (isset($_GET['premium'])) {
                                                                                                    echo 'premium&';
                                                                                                } ?>successPay" method="POST">
                                <script src="https://checkout.fedapay.com/js/checkout.js"
                                 data-public-key="pk_live_0rqbiv9sKjT8QjLTxYLY0F16" 
                                 data-button-text="Continuer vers paiement >" 
                                 data-button-class="float-end btn btn-success" 
                                 data-transaction-amount="<?php echo $price ?>" 
                                 data-transaction-description="Description de la transaction" 
                                 data-currency-iso="XOF" 
                                 data-widget-description="Votre boutique 100% africaine" 
                                 data-widget-image="https://live-checkout.fedapay.com/img/marketplace.svg" 
                                 data-widget-title="Page de paiement">
                                </script>
                            </form>

                            <span id="cash" class="getnone float-end btn btn-success">
                                <button name="" type="submit" id="cash" class="float-end btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal" href="#">
                                    Valider Commande >
                                </button>
                            </span>
                            <!-- </form> -->
                            <!-- <button name="lose_pay" type="submit" class="getnone float-end btn btn-success">
                                    Continuer Vers le paiement >
                            </button> -->
                  
                        </div>
                    </div>

                    <div>
                        <label for="Option">Type de paiement :</label> <br>
                        Payer à la livraison <input type="checkbox" name="" id="livraison" value="Payer en Cash"> <br>
                        Payer par Mobile Money <input type="checkbox" name="" id="mobile_money" value="Payer par Mobile Money">
                    </div>

                </div>
            </div>
            </div>
        <?php else : ?>
            <!--Content here none but not a single article in wishlist-->
            <div class="container">
                <div class="row">
                    <div class="col">
                    </div>
                    <div class="col row__image">
                        <img class="responsive__image ml-4 mr-4 mt-4" src="assets/img/animat-shopping-cart-color.gif" alt="" srcset="">
                    </div>
                    <div class="col">
                    </div>
                </div>

                <div class="row row__alignCenter d-flex justify-content-end">
                    <div class="col"></div>
                    <div class="col-8">
                        <p>
                            Vous n'avez pas encore d'article sur votre liste de souhait.
                        </p>
                        <p>
                            Souhaitez vous acheter ?
                            <?php
                            if (isset($_GET['msgcookiesave'], $_GET['premium'])) {
                                echo "<a href=" . "shop.php?msgcookiesave&premium" . ">Cliquez ici pour votre rendre sur la boutique</a>";
                            } elseif (isset($_GET['msgcookiesave']) && !isset($_GET['premium'])) {
                                echo "<a href=" . "shop.php?msgcookiesave" . ">Cliquez ici pour votre rendre sur la boutique</a>";
                            }
                            ?>
                        </p>
                        <!-- <p>
                        Souhaitez vous vous connecter pour profiter de cette fonctionnalité ? <a href="loginpage.php">Cliquez ici pour vous connecter</a>
                    </p> -->
                    </div>
                    <div class="col"></div>

                </div>
            </div>
            <!--Fin Content here none but not a single article in wishlist-->
        <?php endif; ?>
        <!--/ End Shopping Cart -->
    <?php else : ?>
        <!--Content here none login active-->
        <div class="container">
            <div class="row">
                <div class="col">
                </div>
                <div class="col row__image">
                    <img class="responsive__image ml-4 mr-4 mt-4" src="assets/img/animat-shopping-cart-color.gif" alt="" srcset="">
                </div>
                <div class="col">
                </div>
            </div>

            <div class="row row__alignCenter d-flex justify-content-end">
                <div class="col"></div>
                <div class="col-8">
                    <p>
                        Vous ne pouvez malheureusement pas utiliser cette fonctionnalité car vous n'êtes pas inscrit. 😆
                    </p>
                    <!-- <p>
                        Souhaitez vous acheter ? <a href="shop.php">Cliquez ici pour votre rendre sur la boutique</a>
                    </p> -->
                    <p>
                        Souhaitez vous utiliser cette fonctionnalité ? <a href="loginpage.php">Cliquez ici pour vous connecter</a>
                    </p>
                </div>
                <div class="col"></div>

            </div>
        </div>
        <!--Fin Content here none login active-->
    <?php endif; ?>
    <!--Fin Wishlist Section-->



    <!-- Start Footer -->
    <footer class="bg-dark" id="tempaltemo_footer">
        <div class="container">
            <div class="row">

                <div class="col-md-4 pt-5">
                    <a class="navbar-brand text-success logo h1 align-self-center" href="index.php">
                        <img class="logo__imageLink" src="./assets/img/logo/real4_2.png" alt="" srcset="">
                    </a>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li>
                            <i class="fas fa-map-marker-alt fa-fw"></i>
                            II Plateaux, Versant 1
                        </li>
                        <li>
                            <i class="fa fa-phone fa-fw"></i>
                            <a class="text-decoration-none" href="tel:010-020-0340">+2250143161627
                            </a>
                        </li>
                        <li>
                            <i class="fa fa-envelope fa-fw"></i>
                            <a class="text-decoration-none" href="mailto:info@company.com">PromoAchat@gmail.com</a>
                        </li>
                    </ul>
                </div>

                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-light border-bottom pb-3 border-light">Categories de Produits</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none" href="#">Sport & Santé</a></li>
                        <li><a class="text-decoration-none" href="#">Maison & Bureau</a></li>
                        <li><a class="text-decoration-none" href="#">Electronique</a></li>
                        <li><a class="text-decoration-none" href="#">Informatique</a></li>
                        <li><a class="text-decoration-none" href="#">Mode Femme</a></li>
                        <li><a class="text-decoration-none" href="#">Mode Homme</a></li>
                        <li><a class="text-decoration-none" href="#">Jouets & Jeux Videos</a></li>
                        <li><a class="text-decoration-none" href="#">Musique</a></li>
                        <li><a class="text-decoration-none" href="#">Voiture</a></li>
                        <li><a class="text-decoration-none" href="#">Produits pour Enfants</a></li>
                    </ul>
                </div>

                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-light border-bottom pb-3 border-light">Plus d'infos</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none" href="#">Accueil</a></li>
                        <li><a class="text-decoration-none" href="#">A propos</a></li>
                        <li><a class="text-decoration-none" href="#">Shop Locations</a></li>
                        <!-- <li><a class="text-decoration-none" href="#">FAQs</a></li> -->
                        <li><a class="text-decoration-none" href="#">Contact</a></li>
                    </ul>
                </div>

            </div>

            <div class="row text-light mb-4">
                <div class="col-12 mb-3">
                    <div class="w-100 my-3 border-top border-light"></div>
                </div>
                <div class="col-auto me-auto">
                    <ul class="list-inline text-left footer-icons">
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="http://facebook.com/"><i class="fab fa-facebook-f fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://www.instagram.com/"><i class="fab fa-instagram fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://twitter.com/"><i class="fab fa-twitter fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://www.linkedin.com/"><i class="fab fa-linkedin fa-lg fa-fw"></i></a>
                        </li>
                    </ul>
                </div>
                <div class="col-auto">
                    <label class="sr-only" for="subscribeEmail">Email address</label>
                    <div class="input-group mb-2">
                        <input type="text" class="form-control bg-dark border-light" id="subscribeEmail" placeholder="Email address">
                        <div class="input-group-text btn-success text-light">Subscribe</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-100 bg-black py-3">
            <div class="container">
                <div class="row pt-2">
                    <div class="col-12">
                        <p class="text-left text-light">
                            Copyright &copy; 2023 PromoAchat
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </footer>
    <!-- End Footer -->

    <!-- Start Script -->
    <script type="text/javascript">
        let widget = FedaPay.init({
            public_key: 'pk_sandbox_oCNhlpiddbsKUoPrdkXWr-rD'
        });
        let btn = document.getElementById('pay-btn');
        btn.addEventListener('click', () => {
            widget.open();
        });
    </script>
    <script src="assets/js/jquery-1.11.0.min.js"></script>
    <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/templatemo.js"></script>
    <script src="assets/js/custom.js"></script>
    <script>
        let price = document.getElementById('prix_article').value;
        let total = document.getElementById('total').value;
        let nb_article = document.getElementById('nb_article').value;
    </script>

    <script>
        document.getElementById('livraison').onclick = function() {
            document.getElementById("livraison").checked = true;
            document.getElementById("mobile_money").checked = false;

            document.getElementById("cash").removeAttribute("class", "getnone");
            document.getElementById("formCheckout").setAttribute("class", "getnone");
        }

        document.getElementById('mobile_money').onclick = function() {
            document.getElementById("mobile_money").checked = true;
            document.getElementById("livraison").checked = false;

            document.getElementById("formCheckout").removeAttribute("class", "getnone");
            document.getElementById("cash").setAttribute("class", "getnone");

        }
    </script>
    <!-- End Script -->


</body>

</html>