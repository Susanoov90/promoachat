<?php
if (isset($_GET['msgcookiesave'])) {
    if (!isset($_SESSION['sessionUSER'])) {
        session_start();
    }
}

header('Content-type: text/html; charset=utf-8');
require("functions/db_connexion.php");
require("functions/displayArticle.php");
require("functions/displayListCategory.php");
require("functions/displayNumberWishlist.php");
require("functions/displayCommande.php");


if (isset($_POST['submitGoConfirm'])) {
    $_SESSION['image_article'] = $_POST['image_article'];
    $_SESSION['prix_article'] = $_POST['prix_article'];
    $_SESSION['nom_article'] = $_POST['nom_article'];
    header("Location: confirmWishlist.php?msgcookiesave");
} elseif(isset($_POST['submitGoConfirm_2'])){
    $_SESSION['image_article'] = $_POST['image_article'];
    $_SESSION['prix_article'] = $_POST['prix_article'];
    $_SESSION['nom_article'] = $_POST['nom_article'];
    header("Location: confirmWishlist.php?msgcookiesave&premium");

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Liste Des Produits</title>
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
    <div class="modal fade bg-white" id="templatemo_search" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
    </div>
    <!-- Fin Modal -->


    <?php if (isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && !isset($_GET['admin'])) : ?>
        <!-- Start Content -->
        <div class="container py-5">
            <div class="row">

                <div class="col-lg-3">
                    <h1 class="h2 pb-4">Categories</h1>
                    <ul class="list-unstyled templatemo-accordion">
                        <li class="pb-3">
                            <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">
                                Type de produits
                                <i class="fa fa-fw fa-chevron-circle-down mt-1"></i>
                            </a>
                            <ul class="collapse show list-unstyled pl-3">
                                <li><a class="text-decoration-none" href="shop<?php
                                                                                if (isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && !isset($_GET['admin'])) {
                                                                                    echo '?msgcookiesave';
                                                                                } elseif (isset($_GET['msgcookiesave']) && isset($_GET['premium']) && !isset($_GET['admin'])) {
                                                                                    echo '?msgcookiesave&premium';
                                                                                } ?>">Tous les articles</a></li>
                                <?php do { ?>
                                    <li><a class="text-decoration-none" href="shop_Ordered<?php
                                                                                            if (isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && !isset($_GET['admin'])) {
                                                                                                echo '?msgcookiesave' . '&' . 'get_Ordered=' . $donnee_display['nom_category'];
                                                                                            } elseif (isset($_GET['msgcookiesave']) && isset($_GET['premium']) && !isset($_GET['admin'])) {
                                                                                                echo '?msgcookiesave&premium' . '&' . 'get_Ordered=' . $donnee_display['nom_category'];
                                                                                            } else {
                                                                                                echo '?get_Ordered=' . $donnee_display['nom_category'];
                                                                                            } ?>"><?php echo $donnee_display['nom_category'] ?></a></li>
                                <?php } while ($donnee_display = $prepare_display->fetch()) ?>
                            </ul>
                        </li>
                        <!-- <li class="pb-3">
                            <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">
                                Sale
                                <i class="pull-right fa fa-fw fa-chevron-circle-down mt-1"></i>
                            </a>
                            <ul id="collapseTwo" class="collapse list-unstyled pl-3">
                                <li><a class="text-decoration-none" href="#">Sport</a></li>
                                <li><a class="text-decoration-none" href="#">Luxury</a></li>
                            </ul>
                        </li>
                        <li class="pb-3">
                            <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">
                                Product
                                <i class="pull-right fa fa-fw fa-chevron-circle-down mt-1"></i>
                            </a>
                            <ul id="collapseThree" class="collapse list-unstyled pl-3">
                                <li><a class="text-decoration-none" href="#">Bag</a></li>
                                <li><a class="text-decoration-none" href="#">Sweather</a></li>
                                <li><a class="text-decoration-none" href="#">Sunglass</a></li>
                            </ul>
                        </li> -->
                    </ul>
                </div>

                <div class="col-lg-9">
                    <div class="row">
                        <!-- <div class="col-md-6">
                            <ul class="list-inline shop-top-menu pb-3 pt-1">
                                <li class="list-inline-item">
                                    <a class="h3 text-dark text-decoration-none mr-3" href="#">All</a>
                                </li>
                                <li class="list-inline-item">
                                    <a class="h3 text-dark text-decoration-none mr-3" href="#">Men's</a>
                                </li>
                                <li class="list-inline-item">
                                    <a class="h3 text-dark text-decoration-none" href="#">Women's</a>
                                </li>
                            </ul>
                        </div> -->
                        <div class="col-md-6 pb-4">
                            <div class="d-flex">
                                <select class="form-control">
                                    <option><a href="shop.php">Par défaut</a></option>
                                    <a href="shop_Ordered?StructByName"><option>Par Order Croissant</option></a>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <?php do { ?>

                            <div class="col-md-4">
                                <form action="" method='post'>
                                    <div class="None_DisplayArticle">
                                        <input type="text" name="image_article" value="<?php echo $donnee_article['image_article'] ?>"> <br>
                                        <input type="text" name="nom_article" value="<?php echo $donnee_article['nom_article'] ?>"><br>
                                        <input type="text" name="prix_article" value="<?php echo $donnee_article['prix_article'] ?>"> <br>
                                        <input type="text" name="user" value="<?php echo $_SESSION['sessionUSER'] ?>"> <br>
                                    </div>
                                    <div class="card mb-4 product-wap rounded-0">
                                        <div class="card rounded-0">
                                            <img class="card-img rounded-0 img-fluid" src="./assets/img/article/real_Article/<?php echo $donnee_article['image_article'] ?>">
                                            <div class="card-img-overlay rounded-0 product-overlay d-flex align-items-center justify-content-center">
                                                <ul class="list-unstyled">
                                                    <!-- <li><a class="btn btn-success1 text-white" href=""><i class="far fa-heart"></i></a></li> -->
                                                    <li><a class="btn btn-success1 text-white mt-2" href="shop-single?id_produit=<?php echo $donnee_article['id_article'] ?>"><i class="far fa-eye"></i></a></li>
                                                    <?php if (isset($_SESSION['sessionUSER'])) : ?>
                                                        <li>
                                                            <button name="submitGoConfirm" class="btn btn-success1 text-white mt-2" type="submit"><i class="fas fa-cart-plus"></i></button>
                                                            <!-- <a class="btn btn-success text-white mt-2" href=""><i class="fas fa-cart-plus"></i></a> -->
                                                        </li>

                                                    <?php endif; ?>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <a href="shop-single.php" class="h3 text-decoration-none"><?php echo $donnee_article['nom_article'] ?></a>
                                            <ul class="w-100 list-unstyled d-flex justify-content-between mb-0">
                                                <li></li>
                                                <li class="pt-2">
                                                    <span class="product-color-dot color-dot-red float-left rounded-circle ml-1"></span>
                                                    <span class="product-color-dot color-dot-blue float-left rounded-circle ml-1"></span>
                                                    <span class="product-color-dot color-dot-black float-left rounded-circle ml-1"></span>
                                                    <span class="product-color-dot color-dot-light float-left rounded-circle ml-1"></span>
                                                    <span class="product-color-dot color-dot-green float-left rounded-circle ml-1"></span>
                                                </li>
                                            </ul>
                                            <ul class="list-unstyled d-flex justify-content-center mb-1">
                                                <li>
                                                    <i class="text-warning fa fa-star"></i>
                                                    <i class="text-warning fa fa-star"></i>
                                                    <i class="text-warning fa fa-star"></i>
                                                    <i class="text-muted fa fa-star"></i>
                                                    <i class="text-muted fa fa-star"></i>
                                                </li>
                                            </ul>
                                            <p class="text-center mb-0"><?php echo $donnee_article['prix_article'] . " FCFA" ?></p>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        <?php } while ($donnee_article = $prepare_article->fetch()) ?>

                    </div>

                </div>

            </div>
        </div>
        <!-- End Content -->
    <?php elseif (isset($_GET['msgcookiesave']) && isset($_GET['premium']) && !isset($_GET['admin'])) : ?>
        <!-- Start Content -->
        <div class="container py-5">
            <div class="row">

                <div class="col-lg-3">
                    <h1 class="h2 pb-4">Categories</h1>
                    <ul class="list-unstyled templatemo-accordion">
                        <li class="pb-3">
                            <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">
                                Type de produits
                                <i class="fa fa-fw fa-chevron-circle-down mt-1"></i>
                            </a>
                            <ul class="collapse show list-unstyled pl-3">
                                <li><a class="text-decoration-none" href="shop<?php
                                                                                if (isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && !isset($_GET['admin'])) {
                                                                                    echo '?msgcookiesave';
                                                                                } elseif (isset($_GET['msgcookiesave']) && isset($_GET['premium']) && !isset($_GET['admin'])) {
                                                                                    echo '?mdsgcookiesave&premium';
                                                                                } ?>">Tous les articles</a></li>
                                <?php do { ?>
                                    <li><a class="text-decoration-none" href="shop_Ordered<?php
                                                                                            if (isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && !isset($_GET['admin'])) {
                                                                                                echo '?msgcookiesave' . '&' . 'get_Ordered=' . $donnee_display['nom_category'];
                                                                                            } elseif (isset($_GET['msgcookiesave']) && isset($_GET['premium']) && !isset($_GET['admin'])) {
                                                                                                echo '?msgcookiesave&premium' . '&' . 'get_Ordered=' . $donnee_display['nom_category'];
                                                                                            } else {
                                                                                                echo '?get_Ordered=' . $donnee_display['nom_category'];
                                                                                            } ?>"><?php echo $donnee_display['nom_category'] ?></a></li>
                                <?php } while ($donnee_display = $prepare_display->fetch()) ?>
                            </ul>
                        </li>
                        <!-- <li class="pb-3">
                            <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">
                                Sale
                                <i class="pull-right fa fa-fw fa-chevron-circle-down mt-1"></i>
                            </a>
                            <ul id="collapseTwo" class="collapse list-unstyled pl-3">
                                <li><a class="text-decoration-none" href="#">Sport</a></li>
                                <li><a class="text-decoration-none" href="#">Luxury</a></li>
                            </ul>
                        </li>
                        <li class="pb-3">
                            <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">
                                Product
                                <i class="pull-right fa fa-fw fa-chevron-circle-down mt-1"></i>
                            </a>
                            <ul id="collapseThree" class="collapse list-unstyled pl-3">
                                <li><a class="text-decoration-none" href="#">Bag</a></li>
                                <li><a class="text-decoration-none" href="#">Sweather</a></li>
                                <li><a class="text-decoration-none" href="#">Sunglass</a></li>
                            </ul>
                        </li> -->
                    </ul>
                </div>

                <div class="col-lg-9">
                    <div class="row">
                        <!-- <div class="col-md-6">
                            <ul class="list-inline shop-top-menu pb-3 pt-1">
                                <li class="list-inline-item">
                                    <a class="h3 text-dark text-decoration-none mr-3" href="#">All</a>
                                </li>
                                <li class="list-inline-item">
                                    <a class="h3 text-dark text-decoration-none mr-3" href="#">Men's</a>
                                </li>
                                <li class="list-inline-item">
                                    <a class="h3 text-dark text-decoration-none" href="#">Women's</a>
                                </li>
                            </ul>
                        </div> -->
                        <div class="col-md-6 pb-4">
                            <div class="d-flex">
                                <select class="form-control">
                                    <option><a href="shop.php">Par défaut</a></option>
                                    <a href="shop_Ordered?StructByName"><option>Par Order Croissant</option></a>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <?php do { ?>

                            <div class="col-md-4">
                                <form action="" method='post'>
                                    <div class="None_DisplayArticle">
                                        <input type="text" name="image_article" value="<?php echo $donnee_article['image_article'] ?>"> <br>
                                        <input type="text" name="nom_article" value="<?php echo $donnee_article['nom_article'] ?>"><br>
                                        <input type="text" name="prix_article" value="<?php echo $donnee_article['prix_article'] ?>"> <br>
                                        <input type="text" name="user" value="<?php echo $_SESSION['sessionUSER'] ?>"> <br>
                                    </div>
                                    <div class="card mb-4 product-wap rounded-0">
                                        <div class="card rounded-0">
                                            <img class="card-img rounded-0 img-fluid" src="./assets/img/article/real_Article/<?php echo $donnee_article['image_article'] ?>">
                                            <div class="card-img-overlay rounded-0 product-overlay d-flex align-items-center justify-content-center">
                                                <ul class="list-unstyled">
                                                    <!-- <li><a class="btn btn-success1 text-white" href=""><i class="far fa-heart"></i></a></li> -->
                                                    <li><a class="btn btn-success1 text-white mt-2" href="shop-single?id_produit=<?php echo $donnee_article['id_article'] ?>"><i class="far fa-eye"></i></a></li>
                                                    <?php if (isset($_SESSION['sessionUSER'])) : ?>
                                                        <li>
                                                            <button name="submitGoConfirm_2" class="btn btn-success1 text-white mt-2" type="submit"><i class="fas fa-cart-plus"></i></button>
                                                            <!-- <a class="btn btn-success text-white mt-2" href=""><i class="fas fa-cart-plus"></i></a> -->
                                                        </li>

                                                    <?php endif; ?>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <a href="shop-single.php" class="h3 text-decoration-none"><?php echo $donnee_article['nom_article'] ?></a>
                                            <ul class="w-100 list-unstyled d-flex justify-content-between mb-0">
                                                <li></li>
                                                <li class="pt-2">
                                                    <span class="product-color-dot color-dot-red float-left rounded-circle ml-1"></span>
                                                    <span class="product-color-dot color-dot-blue float-left rounded-circle ml-1"></span>
                                                    <span class="product-color-dot color-dot-black float-left rounded-circle ml-1"></span>
                                                    <span class="product-color-dot color-dot-light float-left rounded-circle ml-1"></span>
                                                    <span class="product-color-dot color-dot-green float-left rounded-circle ml-1"></span>
                                                </li>
                                            </ul>
                                            <ul class="list-unstyled d-flex justify-content-center mb-1">
                                                <li>
                                                    <i class="text-warning fa fa-star"></i>
                                                    <i class="text-warning fa fa-star"></i>
                                                    <i class="text-warning fa fa-star"></i>
                                                    <i class="text-muted fa fa-star"></i>
                                                    <i class="text-muted fa fa-star"></i>
                                                </li>
                                            </ul>
                                            <p class="text-center mb-0"><?php echo $donnee_article['prix_article'] . " FCFA" ?></p>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        <?php } while ($donnee_article = $prepare_article->fetch()) ?>

                    </div>

                </div>

            </div>
        </div>
        <!-- End Content -->
    <?php else : ?>
                <!-- Start Content -->
                <div class="container py-5">
            <div class="row">

                <div class="col-lg-3">
                    <h1 class="h2 pb-4">Categories</h1>
                    <ul class="list-unstyled templatemo-accordion">
                        <li class="pb-3">
                            <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">
                                Type de produits
                                <i class="fa fa-fw fa-chevron-circle-down mt-1"></i>
                            </a>
                            <ul class="collapse show list-unstyled pl-3">
                                <li><a class="text-decoration-none" href="shop<?php
                                                                                if (isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && !isset($_GET['admin'])) {
                                                                                    echo '?msgcookiesave';
                                                                                } elseif (isset($_GET['msgcookiesave']) && isset($_GET['premium']) && !isset($_GET['admin'])) {
                                                                                    echo '?mdsgcookiesave&premium';
                                                                                } ?>">Tous les articles</a></li>
                                <?php do { ?>
                                    <li><a class="text-decoration-none" href="shop_Ordered<?php
                                                                                            if (isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && !isset($_GET['admin'])) {
                                                                                                echo '?msgcookiesave' . '&' . 'get_Ordered=' . $donnee_display['nom_category'];
                                                                                            } elseif (isset($_GET['msgcookiesave']) && isset($_GET['premium']) && !isset($_GET['admin'])) {
                                                                                                echo '?msgcookiesave&premium' . '&' . 'get_Ordered=' . $donnee_display['nom_category'];
                                                                                            } else {
                                                                                                echo '?get_Ordered=' . $donnee_display['nom_category'];
                                                                                            } ?>"><?php echo $donnee_display['nom_category'] ?></a></li>
                                <?php } while ($donnee_display = $prepare_display->fetch()) ?>
                            </ul>
                        </li>
                        <!-- <li class="pb-3">
                            <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">
                                Sale
                                <i class="pull-right fa fa-fw fa-chevron-circle-down mt-1"></i>
                            </a>
                            <ul id="collapseTwo" class="collapse list-unstyled pl-3">
                                <li><a class="text-decoration-none" href="#">Sport</a></li>
                                <li><a class="text-decoration-none" href="#">Luxury</a></li>
                            </ul>
                        </li>
                        <li class="pb-3">
                            <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">
                                Product
                                <i class="pull-right fa fa-fw fa-chevron-circle-down mt-1"></i>
                            </a>
                            <ul id="collapseThree" class="collapse list-unstyled pl-3">
                                <li><a class="text-decoration-none" href="#">Bag</a></li>
                                <li><a class="text-decoration-none" href="#">Sweather</a></li>
                                <li><a class="text-decoration-none" href="#">Sunglass</a></li>
                            </ul>
                        </li> -->
                    </ul>
                </div>

                <div class="col-lg-9">
                    <div class="row">
                        <!-- <div class="col-md-6">
                            <ul class="list-inline shop-top-menu pb-3 pt-1">
                                <li class="list-inline-item">
                                    <a class="h3 text-dark text-decoration-none mr-3" href="#">All</a>
                                </li>
                                <li class="list-inline-item">
                                    <a class="h3 text-dark text-decoration-none mr-3" href="#">Men's</a>
                                </li>
                                <li class="list-inline-item">
                                    <a class="h3 text-dark text-decoration-none" href="#">Women's</a>
                                </li>
                            </ul>
                        </div> -->
                        <div class="col-md-6 pb-4">
                            <div class="d-flex">
                                <select class="form-control">
                                    <option><a href="shop.php">Par défaut</a></option>
                                    <a href="shop_Ordered?StructByName"><option>Par Order Croissant</option></a>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <?php do { ?>

                            <div class="col-md-4">
                                <form action="" method='post'>
                                    <div class="None_DisplayArticle">
                                        <input type="text" name="image_article" value="<?php echo $donnee_article['image_article'] ?>"> <br>
                                        <input type="text" name="nom_article" value="<?php echo $donnee_article['nom_article'] ?>"><br>
                                        <input type="text" name="prix_article" value="<?php echo $donnee_article['prix_article'] ?>"> <br>
                                        <input type="text" name="user" value="<?php echo $_SESSION['sessionUSER'] ?>"> <br>
                                    </div>
                                    <div class="card mb-4 product-wap rounded-0">
                                        <div class="card rounded-0">
                                            <img class="card-img rounded-0 img-fluid" src="./assets/img/article/real_Article/<?php echo $donnee_article['image_article'] ?>">
                                            <div class="card-img-overlay rounded-0 product-overlay d-flex align-items-center justify-content-center">
                                                <ul class="list-unstyled">
                                                    <!-- <li><a class="btn btn-success1 text-white" href=""><i class="far fa-heart"></i></a></li> -->
                                                    <li><a class="btn btn-success1 text-white mt-2" href="shop-single?id_produit=<?php echo $donnee_article['id_article'] ?>"><i class="far fa-eye"></i></a></li>
                                                    <?php if (isset($_SESSION['sessionUSER'],$_GET['msgcookiesave'])) : ?>
                                            
                                                        <li>
                                                            <button name="submitGoConfirm_2" class="btn btn-success1 text-white mt-2" type="submit"><i class="fas fa-cart-plus"></i></button>
                                                            <!-- <a class="btn btn-success text-white mt-2" href=""><i class="fas fa-cart-plus"></i></a> -->
                                                        </li>

                                                    <?php endif; ?>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <a href="shop-single.php" class="h3 text-decoration-none"><?php echo $donnee_article['nom_article'] ?></a>
                                            <ul class="w-100 list-unstyled d-flex justify-content-between mb-0">
                                                <li></li>
                                                <li class="pt-2">
                                                    <span class="product-color-dot color-dot-red float-left rounded-circle ml-1"></span>
                                                    <span class="product-color-dot color-dot-blue float-left rounded-circle ml-1"></span>
                                                    <span class="product-color-dot color-dot-black float-left rounded-circle ml-1"></span>
                                                    <span class="product-color-dot color-dot-light float-left rounded-circle ml-1"></span>
                                                    <span class="product-color-dot color-dot-green float-left rounded-circle ml-1"></span>
                                                </li>
                                            </ul>
                                            <ul class="list-unstyled d-flex justify-content-center mb-1">
                                                <li>
                                                    <i class="text-warning fa fa-star"></i>
                                                    <i class="text-warning fa fa-star"></i>
                                                    <i class="text-warning fa fa-star"></i>
                                                    <i class="text-muted fa fa-star"></i>
                                                    <i class="text-muted fa fa-star"></i>
                                                </li>
                                            </ul>
                                            <p class="text-center mb-0"><?php echo $donnee_article['prix_article'] . " FCFA" ?></p>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        <?php } while ($donnee_article = $prepare_article->fetch()) ?>

                    </div>

                </div>

            </div>
        </div>
        <!-- End Content -->
    <?php endif; ?>

    <!-- Start Brands -->
    <section class="bg-light py-5">
        <div class="container my-4">
            <div class="row text-center py-3">
                <div class="col-lg-6 m-auto">
                    <h1 class="h1">Nos Partenaires</h1>
                    <p>
                        Nous acceptons des paiements en ligne par ces mobiles money que voici
                    </p>
                </div>
                <div class="col-lg-9 m-auto tempaltemo-carousel">
                    <div class="row d-flex flex-row">
                        <!--Controls-->
                        <div class="col-1 align-self-center">
                            <a class="h1" href="#multi-item-example" role="button" data-bs-slide="prev">
                                <i class="text-light fas fa-chevron-left"></i>
                            </a>
                        </div>
                        <!--End Controls-->

                        <!--Carousel Wrapper-->
                        <div class="col">
                            <div class="carousel slide carousel-multi-item pt-2 pt-md-0" id="multi-item-example" data-bs-ride="carousel">
                                <!--Slides-->
                                <div class="carousel-inner product-links-wap" role="listbox">

                                    <!--First slide-->
                                    <div class="carousel-item active">
                                        <div class="row">
                                            <div class="col-3 p-md-5">
                                                <a href="#"><img class="img-fluid brand-img" src="assets/img/Orange.png" alt="Brand Logo"></a>
                                            </div>
                                            <div class="col-3 p-md-5">
                                                <a href="#"><img class="img-fluid brand-img" src="assets/img/mtnLogo.jpeg" alt="Brand Logo"></a>
                                            </div>
                                            <div class="col-3 p-md-5">
                                                <a href="#"><img class="img-fluid brand-img" src="assets/img/Moov.png" alt="Brand Logo"></a>
                                            </div>
                                            <div class="col-3 p-md-5">
                                                <a href="#"><img class="img-fluid brand-img" src="assets/img/Free.png" alt="Brand Logo"></a>
                                            </div>
                                        </div>
                                    </div>
                                    <!--End First slide-->

                                    <!--Second slide-->
                                    <div class="carousel-item">
                                        <div class="row">
                                            <div class="col-3 p-md-5">
                                                <a href="#"><img class="img-fluid brand-img" src="assets/img/Togocel.png" alt="Brand Logo"></a>
                                            </div>
                                            <div class="col-3 p-md-5">
                                                <a href="#"><img class="img-fluid brand-img" src="assets/img/airtel.png" alt="Brand Logo"></a>
                                            </div>

                                        </div>
                                    </div>
                                    <!--End Second slide-->

                                </div>
                                <!--End Slides-->
                            </div>
                        </div>
                        <!--End Carousel Wrapper-->

                        <!--Controls-->
                        <div class="col-1 align-self-center">
                            <a class="h1" href="#multi-item-example" role="button" data-bs-slide="next">
                                <i class="text-light fas fa-chevron-right"></i>
                            </a>
                        </div>
                        <!--End Controls-->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End Brands-->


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
    <script src="assets/js/jquery-1.11.0.min.js"></script>
    <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/templatemo.js"></script>
    <script src="assets/js/custom.js"></script>
    <!-- End Script -->
</body>

</html>