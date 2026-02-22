<?php

if (isset($_GET['msgcookiesave']) || isset($_GET['msgcookiesave'], $_GET['premium']) || isset($_GET['msgcookiesave'], $_GET['admin'])) {
    session_start();
}
header('Content-type: text/html; charset=utf-8');
require("functions/db_connexion.php");
require("functions/displayData.php");
require("functions/displayArticle.php");
require("functions/displayNumberWishlist.php");
require("functions/displayCommande.php");
include("functions/redirectForSuccessPay.php");
include_once("functions/getIP_Visitor.php");

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <title>PromoAchat - Achetez et Vendez à Moindre Prix</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">

    <!-- Load fonts style after rendering the layout styles -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <script src="https://kit.fontawesome.com/5c7c3a440b.js" crossorigin="anonymous"></script>
    <!--
    
TemplateMo 559 Zay Shop

https://templatemo.com/tm-559-zay-shop

-->
</head>

<body>

    <!-- Modal Connexion-->
    <!-- Utiliser php if else if pour masquer les informations-->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Case Utilisateur</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Vous etes à la porte pour devenir membre de notre entreprise
                </div>
                <div class="modal-footer">
                    <a href="registerPageClient.php"><button type="button" class="btn btn-warning">Inscrivez-vous !</button></a>
                    <a href="loginpage.php"><button type="button" class="btn btn-info">Se connecter !</button></a>
                </div>
            </div>
        </div>
    </div>
    <!--Fin Modal Connexion-->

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

    <!-- Modal -->
    <!-- <div class="modal fade bg-white" id="templatemo_search" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="w-100 pt-1 mb-5 text-right">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" method="get" class="modal-content modal-body border-0 p-0">
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" id="inputModalSearch" name="q" placeholder="Search ...">
                        <button type="submit" class="input-group-text bg-success text-light">
                            <i class="fa fa-fw fa-search text-white"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div> -->
    <!--Fin Modal -->


    <!-- Start Banner Hero -->
    <div id="template-mo-zay-hero-carousel" class="carousel slide" data-bs-ride="carousel">
        <ol class="carousel-indicators">
            <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="0" class="active"></li>
            <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="1"></li>
            <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="2"></li>
            <!-- <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="3"></li> -->
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="container">
                    <div class="row p-5">
                        <video class="mx-auto" height="588" autoplay loop muted src="assets/videos/Annonce.mp4">
                        </video>

                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <div class="container">
                    <div class="row p-5">
                        <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                            <img class="img-fluid" src="./assets/img/description/HommeLivraison (3).png" alt="">
                        </div>
                        <div class="col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left align-self-center">
                                <h1 class="h1 text-success">Bienvenue sur <b>PromoAchat</b></h1>
                                <p>
                                    Votre plateforme d'achat et de vente d'article à votre guise ! <br>
                                    Notre Slogan :
                                <h3 class="h2"><i>Cheaper ,Better , Winner</i></h3>
                                <?php if (!isset($_GET['msgcookiesave'])) : ?>
                                    <a rel="sponsored" class="text-success" href="#" target="_blank">Nouveau ? Inscrivez et devenez Premium</a>, <br>
                                    <a rel="sponsored" class="text-success" href="#" target="_blank">Deja un compte existant ? Connectez vous !</a>
                                <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="container">
                    <div class="row p-5">
                        <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                            <img class="img-fluid" src="./assets/img/description/premium (2).png" alt="">
                        </div>
                        <div class="col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left">
                                <h1 class="h1 text-success">Le poste VIP !</h1>
                                <h3 class="h2">Bénéficiez d'une immersion totale dans le eCommerce avec juste une étape :</h3>
                                <p>
                                <h3 class="h2"><strong>Votre Inscription</strong></h3>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="carousel-item">
                    <div class="container">
                        <div class="row p-5">
                            <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                                <img class="img-fluid" src="./assets/img/banner_img_03.jpg" alt="">
                            </div>
                            <div class="col-lg-6 mb-0 d-flex align-items-center">
                                <div class="text-align-left">
                                    <h1 class="h1">Repr in voluptate</h1>
                                    <h3 class="h2">Ullamco laboris nisi ut </h3>
                                    <p>
                                        We bring you 100% free CSS templates for your websites. 
                                        If you wish to support TemplateMo, please make a small contribution via PayPal or tell your friends about our website. Thank you.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
        </div>
        <a class="carousel-control-prev text-decoration-none w-auto ps-3" href="#template-mo-zay-hero-carousel" role="button" data-bs-slide="prev">
            <i class="fas fa-chevron-left"></i>
        </a>
        <a class="carousel-control-next text-decoration-none w-auto pe-3" href="#template-mo-zay-hero-carousel" role="button" data-bs-slide="next">
            <i class="fas fa-chevron-right"></i>
        </a>
    </div>
    <!-- End Banner Hero -->

    <!-- Start Message Connexion -->
    <?php if (isset($_GET['msgcookiesave'])) : ?>
        <div class="alert alert-success alert-dismissible" role="alert">
            <div>Bienvenue <?php echo $_SESSION['sessionUSER'] ?> </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <!-- End Message Connexion -->

    <!--Start About Section-->
    <section class="about_section">
        <div class="container">
            <!--about description of the website-->
            <div class="row row__detailWebsite ">
                <div class="col col__detailArticle1">
                    <div class="col-2 col__detailArticle__image m-3">
                        <img src="assets/img/product/piggy-bank.png" alt="" srcset="" height="50" width="50">
                    </div>
                    <div class="col col__detailArticle__description m-2">
                        <h4>Exorbitant !</h4>
                        <p>Commandez</p>
                    </div>
                </div>

                <div class="col col__detailArticle2">
                    <div class="col-2 col__detailArticle2__image m-3">
                        <img src="assets/img/product/placeholder.png" alt="" srcset="" height="50" width="50">
                    </div>
                    <div class="col col__detailArticle__description m-2">
                        <h4>Visualisez !</h4>
                        <p>votre livraison</p>
                    </div>
                </div>

                <div class="col col__detailArticle3">
                    <div class="col-2 col__detailArticle3__image m-3">
                        <img src="assets/img/product/card.png" alt="" srcset="" height="50" width="50">
                    </div>
                    <div class="col col__detailArticle__description m-2">
                        <h4>Soldez !</h4>
                        <p>Plus Facilement</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End About Section-->

    <!-- Start Categories of The Month -->
    <section class="container py-5">
        <div class="row text-center pt-3">
            <div class="col-lg-6 m-auto">
                <h1 class="h1">Nos Categories</h1>
                <p>
                    Decouvrez l'ensemble des categories de PromoAchat
                </p>
            </div>
        </div>
        <!-- <div class="row">
            <div class="col-12 col-md-4 p-5 mt-3">
                <a href="#"><img src="./assets/img/category_img_01.jpg" class="rounded-circle img-fluid border"></a>
                <h5 class="text-center mt-3 mb-3">Watches</h5>
                <p class="text-center"><a class="btn btn-success">Go Shop</a></p>
            </div>
            <div class="col-12 col-md-4 p-5 mt-3">
                <a href="#"><img src="./assets/img/category_img_02.jpg" class="rounded-circle img-fluid border"></a>
                <h2 class="h5 text-center mt-3 mb-3">Shoes</h2>
                <p class="text-center"><a class="btn btn-success">Go Shop</a></p>
            </div>
            <div class="col-12 col-md-4 p-5 mt-3">
                <a href="#"><img src="./assets/img/category_img_03.jpg" class="rounded-circle img-fluid border"></a>
                <h2 class="h5 text-center mt-3 mb-3">Accessories</h2>
                <p class="text-center"><a class="btn btn-success">Go Shop</a></p>
            </div>
        </div> -->
    </section>
    <!-- End Categories of The Month -->

    <!--Category Section-->
    <?php if (isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && !isset($_GET['admin'])) : ?>
        <section class="category_section mb-3">
            <div class="container">
                <div class="row1 row1__flexItems">
                    <a href="shop_Ordered?msgcookiesave&get_Ordered=Sport et Bonne Forme">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/dumbbell.png" alt="" srcset=""> <!--Sport & Santé-->
                            <div>
                                Sport et Sante
                            </div>
                        </div>
                    </a>

                    <a href="shop_Ordered?msgcookiesave&get_Ordered=Maison et Bureau">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/home.png" alt="" srcset=""> <!--Maison et Bureau-->
                            <div>
                                Maison et Bureau
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&get_Ordered=Telephone et Tablettes">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/responsive.png" alt="" srcset=""> <!--Telephone & Tablettes-->
                            <div>
                                Telephone et Tablettes
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&get_Ordered=Electronique">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/circuit.png" alt="" srcset=""> <!--Electronique-->
                            <div>
                                Electronique
                            </div>
                        </div>
                    </a>

                    <a href="shop_Ordered?msgcookiesave&get_Ordered=Informatique">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/computer.png" alt="" srcset=""> <!--Informatique-->
                            <div>
                                Informatique
                            </div>
                        </div>
                    </a>

                    <a href="shop_Ordered?msgcookiesave&get_Ordered=Mode Femme">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/feminism.png" alt="" srcset=""> <!--Mode Femme-->
                            <div>
                                Mode Femme
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&get_Ordered=Mode Homme">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/shirt.png" alt="" srcset=""> <!--Mode Homme-->
                            <div>
                                Mode Homme
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&get_Ordered=Jouets et JeuxVideos">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/console.png" alt="" srcset=""> <!--Jouets & Jeux Videos-->
                            <div>
                                Jouets et Jeux Videos
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&get_Ordered=Voiture">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/voiture-a-hayon.png" alt="" srcset=""> <!--Musique-->
                            <div>
                                Voiture
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&get_Ordered=Musique">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/notes-de-musique.png" alt="" srcset=""> <!--Voiture-->
                            <div>
                                Musique
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&get_Ordered=Produits Pour Enfants">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/baby-products.png" alt="" srcset=""> <!--Produits pour Enfants-->
                            <div>
                                Produits pour Enfants
                            </div>
                        </div>

                    </a>
                </div>
            </div>
        </section>
    <?php elseif (isset($_GET['msgcookiesave']) && isset($_GET['premium']) && !isset($_GET['admin'])) : ?>
        <section class="category_section mb-3">
            <div class="container">
                <div class="row1 row1__flexItems">
                    <a href="shop_Ordered?msgcookiesave&premium&get_Ordered=Sport et Bonne Forme">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/dumbbell.png" alt="" srcset=""> <!--Sport & Santé-->
                            <div>
                                Sport et Sante
                            </div>
                        </div>
                    </a>

                    <a href="shop_Ordered?msgcookiesave&premium&get_Ordered=Maison et Bureau">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/home.png" alt="" srcset=""> <!--Maison et Bureau-->
                            <div>
                                Maison et Bureau
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&premium&get_Ordered=Telephone et Tablettes">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/responsive.png" alt="" srcset=""> <!--Telephone & Tablettes-->
                            <div>
                                Telephone et Tablettes
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&premium&get_Ordered=Electronique">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/circuit.png" alt="" srcset=""> <!--Electronique-->
                            <div>
                                Electronique
                            </div>
                        </div>
                    </a>

                    <a href="shop_Ordered?msgcookiesave&premium&get_Ordered=Informatique">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/computer.png" alt="" srcset=""> <!--Informatique-->
                            <div>
                                Informatique
                            </div>
                        </div>
                    </a>

                    <a href="shop_Ordered?msgcookiesave&premium&get_Ordered=Mode Femme">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/feminism.png" alt="" srcset=""> <!--Mode Femme-->
                            <div>
                                Mode Femme
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&premium&get_Ordered=Mode Homme">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/shirt.png" alt="" srcset=""> <!--Mode Homme-->
                            <div>
                                Mode Homme
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&premium&get_Ordered=Jouets et JeuxVideos">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/console.png" alt="" srcset=""> <!--Jouets & Jeux Videos-->
                            <div>
                                Jouets et Jeux Videos
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&premium&get_Ordered=Voiture">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/voiture-a-hayon.png" alt="" srcset=""> <!--Musique-->
                            <div>
                                Voiture
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&premium&get_Ordered=Musique">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/notes-de-musique.png" alt="" srcset=""> <!--Voiture-->
                            <div>
                                Musique
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&premium&get_Ordered=Produits Pour Enfants">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/baby-products.png" alt="" srcset=""> <!--Produits pour Enfants-->
                            <div>
                                Produits pour Enfants
                            </div>
                        </div>

                    </a>
                </div>
            </div>
        </section>
    <?php elseif (isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && isset($_GET['admin'])) : ?>
        <section class="category_section mb-3">
            <div class="container">
                <div class="row1 row1__flexItems">
                    <a href="shop_Ordered?msgcookiesave&admin&get_Ordered=Sport et Bonne Forme">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/dumbbell.png" alt="" srcset=""> <!--Sport & Santé-->
                            <div>
                                Sport et Sante
                            </div>
                        </div>
                    </a>

                    <a href="shop_Ordered?msgcookiesave&admin&get_Ordered=Maison et Bureau">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/home.png" alt="" srcset=""> <!--Maison et Bureau-->
                            <div>
                                Maison et Bureau
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&admin&get_Ordered=Telephone et Tablettes">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/responsive.png" alt="" srcset=""> <!--Telephone & Tablettes-->
                            <div>
                                Telephone et Tablettes
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&admin&get_Ordered=Electronique">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/circuit.png" alt="" srcset=""> <!--Electronique-->
                            <div>
                                Electronique
                            </div>
                        </div>
                    </a>

                    <a href="shop_Ordered?msgcookiesave&admin&get_Ordered=Informatique">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/computer.png" alt="" srcset=""> <!--Informatique-->
                            <div>
                                Informatique
                            </div>
                        </div>
                    </a>

                    <a href="shop_Ordered?msgcookiesave&admin&get_Ordered=Mode Femme">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/feminism.png" alt="" srcset=""> <!--Mode Femme-->
                            <div>
                                Mode Femme
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&admin&get_Ordered=Mode Homme">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/shirt.png" alt="" srcset=""> <!--Mode Homme-->
                            <div>
                                Mode Homme
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&admin&get_Ordered=Jouets et JeuxVideos">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/console.png" alt="" srcset=""> <!--Jouets & Jeux Videos-->
                            <div>
                                Jouets et Jeux Videos
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&admin&get_Ordered=Voiture">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/voiture-a-hayon.png" alt="" srcset=""> <!--Musique-->
                            <div>
                                Voiture
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&admin&get_Ordered=Musique">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/notes-de-musique.png" alt="" srcset=""> <!--Voiture-->
                            <div>
                                Musique
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?msgcookiesave&admin&get_Ordered=Produits Pour Enfants">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/baby-products.png" alt="" srcset=""> <!--Produits pour Enfants-->
                            <div>
                                Produits pour Enfants
                            </div>
                        </div>

                    </a>
                </div>
            </div>
        </section>
    <?php else : ?>
        <section class="category_section mb-3">
            <div class="container">
                <div class="row1 row1__flexItems">
                    <a href="shop_Ordered?get_Ordered=Sport et Bonne Forme">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/dumbbell.png" alt="" srcset=""> <!--Sport & Santé-->
                            <div>
                                Sport et Sante
                            </div>
                        </div>
                    </a>

                    <a href="shop_Ordered?get_Ordered=Maison et Bureau">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/home.png" alt="" srcset=""> <!--Maison et Bureau-->
                            <div>
                                Maison et Bureau
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?get_Ordered=Telephone et Tablettes">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/responsive.png" alt="" srcset=""> <!--Telephone & Tablettes-->
                            <div>
                                Telephone et Tablettes
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?get_Ordered=Electronique">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/circuit.png" alt="" srcset=""> <!--Electronique-->
                            <div>
                                Electronique
                            </div>
                        </div>
                    </a>

                    <a href="shop_Ordered?get_Ordered=Informatique">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/computer.png" alt="" srcset=""> <!--Informatique-->
                            <div>
                                Informatique
                            </div>
                        </div>
                    </a>

                    <a href="shop_Ordered?get_Ordered=Mode Femme">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/feminism.png" alt="" srcset=""> <!--Mode Femme-->
                            <div>
                                Mode Femme
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?get_Ordered=Mode Homme">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/shirt.png" alt="" srcset=""> <!--Mode Homme-->
                            <div>
                                Mode Homme
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?get_Ordered=Jouets et JeuxVideos">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/console.png" alt="" srcset=""> <!--Jouets & Jeux Videos-->
                            <div>
                                Jouets et Jeux Videos
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?get_Ordered=Voiture">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/voiture-a-hayon.png" alt="" srcset=""> <!--Musique-->
                            <div>
                                Voiture
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?get_Ordered=Musique">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/notes-de-musique.png" alt="" srcset=""> <!--Voiture-->
                            <div>
                                Musique
                            </div>
                        </div>

                    </a>

                    <a href="shop_Ordered?get_Ordered=Produits Pour Enfants">
                        <div class="row1__CategoryArticle">
                            <img src="assets/img/product/baby-products.png" alt="" srcset=""> <!--Produits pour Enfants-->
                            <div>
                                Produits pour Enfants
                            </div>
                        </div>

                    </a>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <!--End Category Section-->


    <!-- Start Featured Product -->
    <section class="bg-light">
        <div class="container py-5">
            <div class="row text-center py-3">
                <div class="col-lg-6 m-auto">
                    <h1 class="h1">Nos Produits</h1>
                    <p>
                        Envie d'un changement ? Pourquoi ne pas acheter un article 😏
                    </p>
                </div>
            </div>

            <div class="row">

                <?php do { ?>
                    <div class="col-12 col-md-4 mt-4 mb-4">
                        <div class="card h-100">
                            <a href="shop-single?id_produit=<?php echo $donnee_article['id_article'] ?>">
                                <img src="./assets/img/article/real_Article/<?php echo $donnee_article['image_article'] ?>" height="300px" width="100px" class="card-img-top" alt="...">
                            </a>
                            <div class="card-body">
                                <ul class="list-unstyled d-flex justify-content-between">
                                    <li>
                                        <i class="text-warning fa fa-star"></i>
                                        <i class="text-warning fa fa-star"></i>
                                        <i class="text-warning fa fa-star"></i>
                                        <i class="text-muted fa fa-star"></i>
                                        <i class="text-muted fa fa-star"></i>
                                    </li>
                                    <li class="text-muted text-right"><?php echo $donnee_article['prix_article'] . " FCFA" ?></li>
                                </ul>
                                <a href="shop-single?id_produit=<?php echo $donnee_article['id_article'] ?>" class="h2 text-decoration-none text-dark"><?php echo $donnee_article['nom_article'] ?></a>
                                <p class="card-text">
                                    <!-- Lorem ipsum dolor sit amet, consectetur adipisicing elit. Sunt in culpa qui officia deserunt. -->
                                    Categorie : <?php echo html_entity_decode($donnee_article['nom_category']) ?> <br>
                                    <b><i><?php echo $donnee_article['nb_article_dispo'] ?> </i></b> Articles Restants
                                </p>
                                <p class="text-muted">Reviews <?php echo "(" . $donnee_article['nb_review'] . ")" ?></p>
                            </div>
                        </div>
                    </div>
                <?php } while ($donnee_article = $prepare_article->fetch()) ?>

            </div>


        </div>
    </section>
    <!-- End Featured Product -->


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
                        <li><a class="text-decoration-none" href="#">Emplacement geographique</a></li>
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
                    <label class="sr-only" for="subscribeEmail">Votre mail</label>
                    <div class="input-group mb-2">
                        <input type="text" class="form-control bg-dark border-light" id="subscribeEmail" placeholder="Adresse Mail">
                        <div class="input-group-text btn-success text-light">S'abonner</div>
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
    <script src="assets/js/jquery-1.11.0.min.js"></script>
    <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/templatemo.js"></script>
    <script src="assets/js/custom.js"></script>
    <!-- End Script -->
</body>

</html>