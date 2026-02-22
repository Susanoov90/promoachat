<?php
include("functions/displayData.php");
require("functions/displayNumberWishlist.php");
include("functions/displayCommande.php");
include("functions/UpdateToUserLocalisation.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="apple-touch-icon" href="assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">

    <!-- Load fonts style after rendering the layout styles -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">

    <!-- Make sure you put this AFTER Leaflet's CSS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

    <script src="https://cdn.fedapay.com/checkout.js?v=1.1.7"></script>
    <script src="https://kit.fontawesome.com/5c7c3a440b.js" crossorigin="anonymous"></script>

    <title>Menu de suivi de commande</title>

</head>

<body>
    <?php if (isset($_GET['share_success'])) : ?>
        mise à jour de votre position effectuée. Ne vous inquietez pas si l'affichage change.
    <?php endif; ?>


    <!-- Start Top Nav -->
    <nav class="navbar navbar-expand-lg bg-dark navbar-light d-none d-lg-block" id="templatemo_nav_top">
        <div class="container text-light">
            <div class="w-100 d-flex justify-content-between">
                <div>
                    <i class="fa fa-envelope mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="mailto:info@company.com">PromoAchat@gmail.com</a>
                    <i class="fa fa-phone mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="tel:010-020-0340">+225 0143161627 || Cliquer pour contacter le service d'assistance</a>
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

    <?php if (isset($donnee_displayCommande)) : ?>
        <!--Content Suivi de produits-->
        <div class="py-3 py-md-5 bg-light">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="shopping-cart">
                            <div class="cart-header d-none d-sm-none d-mb-block d-lg-block m-4">
                                <div class="row">
                                    <h3>La livraison est exactement 1000 FCFA.</h3>
                                    <h2>Vous avez commandé : </h2>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <h5>Article(s)</h5>
                                </div>
                                <div class="col">
                                    <h5>Prix</h5>
                                </div>
                                <div class="col">
                                    <h5>Quantité(s)</h5>
                                </div>
                                <div class="col">
                                    <h5>Heure de commande</h5>
                                </div>
                                <div class="col">
                                    <h5>Jour de commande</h5>
                                </div>
                                <div class="col">
                                    <h5>L'identifiant du livreur</h5>
                                </div>
                                <div class="col">
                                    <h5>Type de solde</h5>
                                </div>
                                <div class="col">
                                    <h5>Statut de la livraison</h5>
                                </div>

                            </div>

                            <?php do { ?>
                                <div class="cart-item border-top border-dark m-1 mt-2">
                                    <div class="row">
                                        <div class="col my-auto">
                                            <a href="">
                                                <label class="product-name">
                                                    <img src="./assets/img/article/real_Article/<?php echo $donnee_displayCommande['image_article'] ?>" style="width: 50px; height: 50px" alt="">
                                                </label>
                                                <div>
                                                    <?php echo $donnee_displayCommande['nom_article'] ?>
                                                </div>
                                            </a>
                                        </div>

                                        <div class="col my-auto">
                                            <label class="price">
                                                <span id="prix_article">
                                                    <?php echo $donnee_displayCommande['prix_article'] ?> FCFA
                                                </span>
                                            </label>
                                        </div>

                                        <div class="col my-auto">
                                            <div class="quantity">
                                                <div class="input-group m-4">
                                                    <!-- <span class="btn btn1"><i class="fa fa-minus"></i></span> -->
                                                    <span id="nb_article"><?php echo $donnee_displayCommande['nb_article_wishlist_choice'] ?></span>
                                                    <!-- <span class="btn btn1"><i class="fa fa-plus"></i></span> -->
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col my-auto">
                                            <div class="quantity">
                                                <div class="input-group m-4">
                                                    <!-- <span class="btn btn1"><i class="fa fa-minus"></i></span> -->
                                                    <span id="nb_article">
                                                        <?php echo $donnee_displayCommande['time_Commande'] ?>
                                                    </span>
                                                    <!-- <span class="btn btn1"><i class="fa fa-plus"></i></span> -->
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col my-auto">
                                            <div class="quantity">
                                                <div class="input-group m-4">
                                                    <!-- <span class="btn btn1"><i class="fa fa-minus"></i></span> -->
                                                    <span id="nb_article">
                                                        <?php echo $donnee_displayCommande['date_Commande'] ?>
                                                    </span>
                                                    <!-- <span class="btn btn1"><i class="fa fa-plus"></i></span> -->
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col my-auto">
                                            <div class="quantity">
                                                <div class="input-group m-4">
                                                    <!-- <span class="btn btn1"><i class="fa fa-minus"></i></span> -->
                                                    <?php if ($donnee_displayCommande['login_livreur'] == "") : ?>
                                                        <span id="nb_article">
                                                            Aucun Livreur
                                                        </span>
                                                    <?php elseif ($donnee_displayCommande['login_livreur'] != "") : ?>
                                                        <span id="nb_article">
                                                            <?php echo $donnee_displayCommande['login_livreur'] ?>
                                                        </span>
                                                    <?php endif; ?>
                                                    <!-- <span class="btn btn1"><i class="fa fa-plus"></i></span> -->
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col my-auto">
                                            <div class="quantity">
                                                <div class="input-group m-4">
                                                    <!-- <span class="btn btn1"><i class="fa fa-minus"></i></span> -->
                                                    <span id="nb_article">
                                                        <?php echo $donnee_displayCommande['type_achatCommande'] ?>
                                                    </span>
                                                    <!-- <span class="btn btn1"><i class="fa fa-plus"></i></span> -->
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col my-auto">
                                            <div class="remove">
                                                <!-- <span class="btn btn1"><i class="fa fa-minus"></i></span> -->
                                                <?php if ($donnee_displayCommande['login_livreur'] == "" && $donnee_displayCommande['delivery_success'] == 0) : ?>
                                                    <a href="" class="btn btn-danger btn-sm">
                                                        <i class="fa-solid fa-ban"></i> Pas encore livré
                                                    </a>
                                                <?php elseif ($donnee_displayCommande['login_livreur'] != "" && $donnee_displayCommande['delivery_success'] == 0) : ?>
                                                    <a href="delivery_UserFront.php?msgcookiesave&premium&getDeliverPosFor=<?php echo $donnee_displayCommande['id_commande'] ?>" class="btn btn-warning btn-sm">
                                                        <i class="fa-solid fa-spinner fa-spin-pulse"></i> En cours de livraison
                                                    </a>
                                                <?php elseif ($donnee_displayCommande['login_livreur'] != "" && $donnee_displayCommande['delivery_success'] != 0) : ?>
                                                    <a href="" class="btn btn-success btn-sm">
                                                        <i class="fa-solid fa-check-double fa-bounce"></i> Livré avec succès !
                                                    </a>
                                                <?php endif; ?>

                                                <!-- <span class="btn btn1"><i class="fa fa-plus"></i></span> -->
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <form class="myPosition" method="post">
                                            <div style="display: none">
                                                <input type="text" name="idCommande" readonly style="width: 400px;" value="<?php echo $donnee_displayCommande['id_commande'] ?> "> <br>
                                                <span>Longitude :</span><!--<span id="displayLong"></span>--> <input name="inputLong" type="text" readonly style="width: 400px;"> <br>
                                                <span>Latitude: </span><!--<span id="displayLat"></span>--> <input name="inputLat" type="text" readonly style="width: 400px;"> <br>
                                                <span>Accuracy : </span><!--<span id="displayAccu"></span>--><input name="inputAccu" type="text" readonly style="width: 400px;"> <br>
                                            </div>
                                            <!-- <button id="clicAuto">Clic automatique</button> -->
                                            <?php if(isset($_GET['premium'])) : ?>
                                                <button type="submit" name="submitPosition" class="getfixed btn btn-info" id="getFixed">Fixer et partager votre position pour cette livraison</button>
                                            <?php endif; ?>
                                        </form>
                                    </div>
                                </div>
                            <?php } while ($donnee_displayCommande = $prepare_displayCommande->fetch()) ?>

                        </div>
                    </div>
                </div>

                <!-- <div>
                    <label for="Option">Option d'affichage :</label> <br>
                    Afficher la carte <input type="checkbox" name="" id="afficher" value="Payer en Cash"> <br>
                    Ne pas afficher la carte <input type="checkbox" name="" id="DontAfficher" value="Payer par Mobile Money">
                </div> -->

            </div>

        </div>
        <!--FIN Content Suivi de produits-->

        <?php if (isset($_GET['premium'])) : ?>
            <!--Map-->
            <div class="container mb-2 mt-2" id="InteractDisplay">
                <div class="" id="map"></div>
            </div>
            <!-- <div class="container mb-2 mt-2">
                <form class="myPosition" method="post">
                    <span>Longitude :</span> <input name="inputLong" type="text" readonly style="width: 400px;"> <br>
                    <span>Latitude: </span> <input name="inputLat" type="text" readonly style="width: 400px;"> <br>
                    <span>Accuracy : </span> <input name="inputAccu" type="text" readonly style="width: 400px;"> <br>
                    <button type="submit" name="submitPosition" class="getfixed btn btn-info" id="getFixed">Fixer et partager votre position</button>
                </form>
            </div> -->
            <!--Fin Map-->

            <!--Coordonnées livreur-->
            <?php if (isset($_GET['getDeliverPosFor'])) : ?>
                <div class="container mb-2 mt-2">
                    <span>Longitude de votre position de livraison :</span><!--<span id="displayLong"></span>--> <input name="" type="text" id="DisplayLongPremium" readonly value="<?php echo $donnee_ForTheDeliver['longitude_premium'] ?>" style="width: 400px;"> <br>
                    <span>Latitude de votre position de livraison : </span><!--<span id="displayLat"></span>--> <input name="" type="text" id="DisplayLatPremium" readonly value="<?php echo $donnee_ForTheDeliver['latitude_premium'] ?>" style="width: 400px;"> <br>
                    <span>Accuracy de votre position de livraison : </span><!--<span id="displayAccu"></span>--><input name="" type="text" id="DisplayAccuPremium" readonly value="<?php echo $donnee_ForTheDeliver['accuracy_premium'] ?>" style="width: 400px;"> <br> <br><br>

                    <span>Longitude du livreur (position depart) :</span><!--<span id="displayLong"></span>--> <input name="" type="text" id="DisplayLongDeliver" readonly value="<?php echo $donnee_ForTheDeliver['longitude_livreur'] ?>" style="width: 400px;"> <br>
                    <span>Latitude du livreur (position depart): </span><!--<span id="displayLat"></span>--> <input name="" type="text" id="DisplayLatDeliver" readonly value="<?php echo $donnee_ForTheDeliver['latitude_livreur'] ?>" style="width: 400px;"> <br>
                    <span>Accuracy du livreur (position depart) : </span><!--<span id="displayAccu"></span>--><input name="" type="text" id="DisplayAccuDeliver" readonly value="<?php echo $donnee_ForTheDeliver['accuracy_livreur'] ?>" style="width: 400px;"> <br>
                </div>
            <?php endif; ?>
            <!--Fin Coordonnées livreur-->
        <?php endif; ?>
    <?php else : ?>
        <!--Display lorsqu'il y'a aucune commande-->
        <div class="container">
            <div class="row">
                <div class="col">
                </div>
                <div class="col row__image">
                    <img class="responsive__image ml-4 mr-4 mt-4" src="assets/img/entrepot.gif" alt="" srcset="">
                </div>
                <div class="col">
                </div>
            </div>

            <div class="row row__alignCenter d-flex justify-content-end">
                <div class="col"></div>
                <div class="col-8">
                    <p>
                        Oups ! Aucune commande à suivre pour l'heure <i class="fa-regular fa-face-grin-beam-sweat"></i>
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
        <!--Fin Display lorsqu'il y'a aucune commande-->
    <?php endif; ?>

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

    <script type="text/javascript" src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            var map = L.map('map');
            map.setView([51.505, -0.09], 13);

            //Getting Map
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            //Geolocalisation
            navigator.geolocation.watchPosition(success, error);
            navigator.geolocation.getCurrentPosition(get);

            let marker, circle, zoomed;

            function success(pos) {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                const accuracy = pos.coords.accuracy;
                const getFixedPosition = $(".getfixed");

                if (marker) {
                    map.removeLayer(marker);
                    map.removeLayer(circle)
                }

                /*let customIcon = L.icon({
                     iconUrl: 'man.png',
                    iconSize:[70,70],
                })*/

                marker = L.marker([lat, lng], {
                        title: "Votre Position actuelle",
                        // icon: customIcon
                    }).bindPopup("<h3>Votre position actuellement</h3>")
                    .addTo(map);

                circle = L.circle([lat, lng], {
                    radius: accuracy
                }).addTo(map);

                if (!zoomed) {
                    zoomed = map.fitBounds(circle.getBounds());
                }

                map.setView([lat, lng]);
                $("#displayLong").val(lng);
                $("#displayLat").val(lat);
                $("#displayAccu").val(accuracy);

                const lng_Deliver = $("#DisplayLongDeliver").val();
                const lat_Deliver = $("#DisplayLatDeliver").val();
                const accuracy_Deliver = $("#DisplayAccuDeliver").val();

                const lng_Premium = $("#DisplayLongPremium").val();
                const lat_Premium = $("#DisplayLatPremium").val();
                const accuracy_Premium = $("#DisplayAccuPremium").val();


                const TotalWatypoints = 2

                getFixedPosition.on("click", function() {
                    $('.myPosition input[name="inputLat"]').val(lat);
                    $('.myPosition input[name="inputLong"]').val(lng);
                    $('.myPosition input[name="inputAccu"]').val(accuracy);
                });

                if (lng_Deliver != null && lat_Deliver != null && accuracy_Deliver != null) {
                    L.Routing.control({
                        waypoints: [
                            L.latLng(lat_Deliver, lng_Deliver), //Point de depart, position du livreur
                            L.latLng(lat_Premium, lng_Premium) //Point d'arrivé, position du destinataire
                        ],
                        lineOptions: {
                            styles: [{
                                color: 'green',
                                opacity: 1,
                                weight: 5
                            }]
                        },
                        createMarker: function(i, waypoint, n) {
                            if (i === 0) {
                                const marker = L.marker(waypoint.latLng, {
                                    draggable: true,
                                    bounceOnAdd: false,
                                    bounceOnAddOptions: {
                                        duration: 1000,
                                        height: 800,
                                        function() {
                                            (bindPopup("<h3>Position notifiée du livreur</h3>").openOn(map))
                                        }
                                    },
                                    icon: L.icon({
                                        iconUrl: './assets/img/moto.png',
                                        iconSize: [53, 95],
                                        iconAnchor: [22, 94],
                                        popupAnchor: [-3, -76],
                                        shadowUrl: './assets/global/img/marker-shadow.png',
                                        shadowSize: [68, 95],
                                        shadowAnchor: [22, 94]
                                    })
                                });
                                return marker;
                            } else if (i === 1) {
                                const marker = L.marker(waypoint.latLng, {
                                    draggable: true,
                                    bounceOnAdd: false,
                                    bounceOnAddOptions: {
                                        duration: 1000,
                                        height: 800,
                                        function() {
                                            (bindPopup("<h3>Lieu de livraison. Veuillez vous y rendre</h3>").openOn(map))
                                        }
                                    },
                                    icon: L.icon({
                                        iconUrl: './assets/img/emplacement.png',
                                        iconSize: [53, 95],
                                        iconAnchor: [22, 94],
                                        popupAnchor: [-3, -76],
                                        shadowUrl: './assets/global/img/marker-shadow.png',
                                        shadowSize: [68, 95],
                                        shadowAnchor: [22, 94]
                                    })
                                });
                                return marker;
                            }
                        }
                    }).addTo(map);
                }


            }

            function get(current_position) {
                $('.myPosition input[name="inputLat"]').val(current_position.coords.latitude);
                $('.myPosition input[name="inputLong"]').val(current_position.coords.longitude);
                $('.myPosition input[name="inputAccu"]').val(current_position.coords.accuracy);
            }

            function error(err) {
                if (err.code === 1) {
                    alert("activez la geolocalisation s'il vous plait");
                } // else {
                //     alert("Impossible de recuperer votre localisation");
                // }
            }
        });
    </script>

    <!--Script Javascript Position-->
    <!-- <script type="text/javascript">
        var map = L.map('map');
        map.setView([51.505, -0.09], 13);

        //Getting Map
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        //Geolocalisation
        navigator.geolocation.watchPosition(success, error);
        navigator.geolocation.getCurrentPosition(get);

        let marker, circle, zoomed;

        function success(pos) {
            /*UPDATE METHOD POSITION
                var livreurUse = {
                    longitude_livreur: pos.coords.latitude,
                    latitude_livreur: pos.coords.longitude,
                    accuracy_livreur:  pos.coords.accuracy,
                }

                const req= new XMLHttpRequest();

                req.open('POST',)
            CLOSE UPDATE METHOD*/

            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            const accuracy = pos.coords.accuracy;
            const getFixedPosition = document.querySelector(".getfixed");

            if (marker) {
                map.removeLayer(marker);
                map.removeLayer(circle)
            }

            /*let customIcon = L.icon({
                 iconUrl: 'man.png',
                iconSize:[70,70],
            })*/

            marker = L.marker([lat, lng], {
                    title: "Votre Position actuelle",
                    // icon: customIcon
                }).bindPopup("<h3>Votre position</h3>")
                .addTo(map);

            circle = L.circle([lat, lng], {
                radius: accuracy
            }).addTo(map);

            /* L.Routing.control({
                 waypoints:[
                     L.latLng(lat, lng), //Point de depart, position du livreur
                     L.latLng(5.45, -4), //Point d'arrivé, position du destinataire
                 ]
             }).addTo(map);*/


            if (!zoomed) {
                zoomed = map.fitBounds(circle.getBounds());
            }

            map.setView([lat, lng]);
            document.getElementById("displayLong").innerHTML = lng;
            document.getElementById("displayLat").innerHTML = lat;
            document.getElementById("displayAccu").innerHTML = accuracy;


            getFixedPosition.addEventListener("click", function(){
                document.querySelector('.myPosition input[name = "inputLat"]').value = lat;
                document.querySelector('.myPosition input[name = "inputLong"]').value = lng;
                document.querySelector('.myPosition input[name = "inputAccu"]').value = accuracy;
            })


            /* var arrayUserLocalisation=array();
                foreach(arrayUserLocalisation as localisation){
                    if(localisation[0]!=lat){
                        arrayUserLoaclisation.push(lat); 
                    }
                    if(localisation[1]!=lng){
                        arrayUserLocalisation.push(lng);
                    }
                    if(localisation[2]!=accuracy){
                        arrayUserLocalisation.push(lng);
                    }
            } */

            /* var arrayUserLocalisation = array();

                 if(arrayUserLoaclisation[0]!=lat){
                    arrayUserLoaclisation[0]=lat;
                 }
                 if(arrayUserLoaclisation[1]!=lng){
                     arrayUserLoaclisation[1]=lng;
                 }
                 if(arrayUserLoaclisation[2]!=accuracy){
                     arrayUserLoaclisation[2]=accuracy;
            }*/



        }

        function get(current_position) {
            document.querySelector('.myPosition input[name = "inputLat"]').value = current_position.coords.latitude;
            document.querySelector('.myPosition input[name = "inputLong"]').value = current_position.coords.longitude;
            document.querySelector('.myPosition input[name = "inputAccu"]').value = current_position.coords.accuracy;
        }

        function error(err) {
            if (err.code === 1) {
                alert("activez la geolocalisation s'il vous plait");
            } // else {
            //     alert("Impossible de recuperer votre localisation");
            // }
        }
    </script> -->
    <!--Fin Script Javascript Position-->

    <!--Option Display Carte-->
    <!-- <script>
        // document.getElementById('afficher').onclick = function() {
        //     document.getElementById("afficher").checked = true;
        //     document.getElementById("DontAfficher").checked = false;

        //     document.getElementById("InteractDisplay").classList.remove("getnone");
        //     // document.getElementById("map").classList.add("container");
        // }

        // document.getElementById('DontAfficher').onclick = function() {
        //     document.getElementById("DontAfficher").checked = true;
        //     document.getElementById("afficher").checked = false;

        //     document.getElementById("InteractDisplay").removeAttribute("class", "container");
        //     document.getElementById("InteractDisplay").setAttribute("class", "getnone")

        // }

        // if(document.getElementById("afficher").checked = true){
        //     document.getElementById("InteractDisplay").setAttribute("class", "container");
        //     document.getElementById("InteractDisplay").removeAttribute("class", "getnone")
        // } else{
        //     document.getElementById("InteractDisplay").removeAttribute("class", "container");
        //     document.getElementById("InteractDisplay").setAttribute("class", "getnone")  
        // }
    </script> -->
    <!--Fin Option Display Carte-->


    <script src="assets/js/jquery-1.11.0.min.js"></script>
    <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/templatemo.js"></script>
    <script src="assets/js/custom.js"></script>


</body>

</html>