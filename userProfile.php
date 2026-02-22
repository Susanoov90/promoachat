<?php
include("functions/displayData.php");
require("functions/displayNumberWishlist.php");
require("functions/displayCommande.php");
include_once("functions/destroySession.php");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="apple-touch-icon" href="assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="assets/css/imagehover/css/imagehover.min.css">
    <!-- Load fonts style after rendering the layout styles -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <script src="https://kit.fontawesome.com/5c7c3a440b.js" crossorigin="anonymous"></script>


    <title>Document</title>
</head>

<body>

    <!-- Modal de deconnexion-->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Cas Déconnexion</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Etes vous sur de vouloir vous déconnecter ?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Non</button>
                    <form action="" method="post">
                        <button type="submit" name="submitDeconnectClient" class="btn btn-danger">Oui</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--Fin Modal de deconnexion-->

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


    <!--Content User Presentation-->
    <div class="container rounded bg-white mt-5 mb-5">
        <div class="row">

            <!--ContentLeft User Picture profile-->
            <div class="col-md-3 border-right">
                <div class="d-flex flex-column align-items-center text-center p-3 py-5">
                    <!-- <img class="rounded-circle mt-5" width="150px" src="https://st3.depositphotos.com/15648834/17930/v/600/depositphotos_179308454-stock-illustration-unknown-person-silhouette-glasses-profile.jpg"> -->

                    <!--Profile Picture section-->
                    <?php if (isset($donnee['login_inscrit']) && !isset($donnee_premium['login_premium'])) : ?>
                        <figure class="imghvr-blur rounded-circle mt-5">
                            <img class="rounded-circle mt-5" width="300px" src="assets/img/profile/TrueprofileBlocked.png" alt="">
                            <figcaption>
                                Vous ne pouvez pas utiliser cette fonctionnalité.
                                <p class="mt-4">
                                    Cliquez pour debloquer le mode <b><em>"Premium"</em></b> afin d'utiliser le maximum des capacités du site PromoAchat
                                </p>
                            </figcaption>
                            <a href="transitionInscritPremium?msgcookiesave"></a>
                        </figure>

                    <?php elseif (isset($donnee_premium['login_premium'])) : ?>
                        <img class="rounded-circle mt-5" width="150px" src="./assets/img/ppPremium/pp_<?php echo $donnee_premium['profile_picture'] ?>">
                    <?php endif; ?>
                    <!--Fin Profile Picture section-->

                    <!--Utilisateur Section-->
                    <span class="font-weight-bold">
                        <?php
                        if (isset($donnee['login_inscrit']) && !isset($donnee_premium['login_premium'])) {
                            echo ($donnee['login_inscrit']);
                        } elseif (isset($donnee_premium['login_premium'])) {
                            echo ($donnee_premium['login_premium']);
                        }
                        ?>
                    </span>
                    <?php if (isset($donnee['login_inscrit']) && !isset($donnee_premium['login_premium'])) : ?>
                        <span class="text-black-50">Utilisateur Standard</span>
                    <?php elseif (isset($donnee_premium['login_premium'])) : ?>
                        <span class="text-black-50">Utilisateur Premium <?php echo $donnee_premium['type_niveau'] ?> </span>
                    <?php endif; ?>
                    <!--Fin Utilisateur Section-->

                    <!--Option Section-->
                    <span>
                        <?php if (isset($donnee['login_inscrit']) && !isset($donnee_premium['login_premium'])) : ?>
                            <div class="mt-5 text-center">
                                <a href="editProfile.php?msgcookiesave">
                                    <button class="btn btn-primary profile-button" type="button">Modifier votre Profil</button>
                                </a>
                            </div>
                        <?php elseif (isset($_GET['msgcookiesave']) && isset($_GET['premium'])) : ?>
                            <div class="mt-5 text-center">
                                <a href="editProfile.php?msgcookiesave&premium">
                                    <button class="btn btn-primary profile-button" type="button">Modifier votre Profil (Premium)</button>
                                </a>
                            </div>
                        <?php endif; ?>
                        <div class="mt-1 text-center">
                            <button class="btn btn-danger profile-button" data-bs-toggle="modal" data-bs-target="#exampleModal" type="button">Se déconnecter</button>
                        </div>
                    </span>
                    <!--Option Section-->

                    <!-- <span><div class="mt-5 text-center"><button class="btn btn-primary profile-button" type="button">Save Profile</button></div></span> -->
                </div>
            </div>
            <!--Fin ContentLeft User Picture profile-->

            <!--ContentCenter User Presentation profile-->
            <div class="col-md-9 border-right">
                <div class="p-3 py-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="text-right">Présentation de votre profil</h2>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4">
                            <label class="labels"><b>Nom</b></label>
                            <input type="text" readonly class="form-control-plaintext" placeholder="first name" id="floatingEmptyPlaintextInput" value="<?php
                                                                                                                                                        if (isset($donnee['login_inscrit']) && !isset($donnee_premium['login_premium'])) {
                                                                                                                                                            echo ($donnee['nom_inscrit']);
                                                                                                                                                        } elseif (isset($donnee_premium['login_premium'])) {
                                                                                                                                                            echo ($donnee_premium['nom_premium']);
                                                                                                                                                        }
                                                                                                                                                        ?>">
                        </div>
                        <div class="col-md-8">
                            <label class="labels"><b>Prenom</b></label>
                            <input type="text" readonly class="form-control-plaintext" value="<?php
                                                                                                if (isset($donnee['login_inscrit']) && !isset($donnee_premium['login_premium'])) {
                                                                                                    echo ($donnee['prenom_inscrit']);
                                                                                                } elseif (isset($donnee_premium['login_premium'])) {
                                                                                                    echo ($donnee_premium['prenom_premium']);
                                                                                                }
                                                                                                ?>" placeholder="surname">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <label class="labels"><b>Numero de téléphone</b></label>
                            <input type="text" readonly class="form-control-plaintext" placeholder="enter phone number" value="<?php
                                                                                                                                if (isset($donnee['login_inscrit']) && !isset($donnee_premium['login_premium'])) {
                                                                                                                                    echo ($donnee['phone_inscrit']);
                                                                                                                                } elseif (isset($donnee_premium['login_premium'])) {
                                                                                                                                    echo ($donnee_premium['phone_premium']);
                                                                                                                                }
                                                                                                                                ?>">
                        </div>
                        <div class="col-md-12">
                            <label class="labels"><b>Email</b></label>
                            <input type="text" readonly class="form-control-plaintext" placeholder="enter address line 1" value="<?php
                                                                                                                                    if (isset($donnee['login_inscrit']) && !isset($donnee_premium['login_premium'])) {
                                                                                                                                        echo ($donnee['mail_inscrit']);
                                                                                                                                    } elseif (isset($donnee_premium['login_premium'])) {
                                                                                                                                        echo ($donnee_premium['mail_premium']);
                                                                                                                                    }
                                                                                                                                    ?>">
                        </div>
                        <!-- <div class="col-md-12">
                            <label class="labels">Adresse</label>
                            <input type="text" class="form-control-plaintext" placeholder="enter address line 2" value="">
                        </div> --> <!--Apres-->
                        <div class="col-md-12">
                            <label class="labels"><b>Username</b></label>
                            <input type="text" readonly class="form-control-plaintext" placeholder="enter address line 2" value="<?php
                                                                                                                                    if (isset($donnee['login_inscrit']) && !isset($donnee_premium['login_premium'])) {
                                                                                                                                        echo ($donnee['login_inscrit']);
                                                                                                                                    } elseif (isset($donnee_premium['login_premium'])) {
                                                                                                                                        echo ($donnee_premium['login_premium']);
                                                                                                                                    }
                                                                                                                                    ?>">
                        </div>
                        <div class="col-md-12">
                            <label class="labels"><b>Mot de passe</b></label>
                            <input type="password" readonly class="form-control-plaintext" placeholder="enter address line 2" value="<?php
                                                                                                                                        if (isset($donnee['login_inscrit']) && !isset($donnee_premium['login_premium'])) {
                                                                                                                                            echo ($donnee['mdp_inscrit']);
                                                                                                                                        } elseif (isset($donnee_premium['login_premium'])) {
                                                                                                                                            echo ($donnee_premium['mdp_premium']);
                                                                                                                                        }
                                                                                                                                        ?>">
                        </div>

                        <?php if (isset($donnee_premium['login_premium'])) : ?>
                            <div class="col-md-12">
                                <label class="labels"><b>Niveau Premium</b></label>
                                <input type="text" readonly class="form-control-plaintext" placeholder="enter address line 2" value="<?php if (isset($donnee_premium['login_premium'])) {
                                                                                                                                            echo ($donnee_premium['type_niveau']);
                                                                                                                                        }
                                                                                                                                        ?>">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!--Fin ContentCenter User Presentation profile-->
        </div>
    </div>
    <!--Fin Content User Presentation-->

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