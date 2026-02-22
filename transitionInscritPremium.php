<?php
include("functions/displayData.php");
include("functions/transferToPremium.php");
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
    <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>


    <title>Document</title>
</head>

<body>
    <!-- Start Top Nav -->
    <nav class="navbar navbar-expand-lg bg-dark navbar-light d-none d-lg-block" id="templatemo_nav_top">
        <div class="container text-light">
            <div class="w-100 d-flex justify-content-between">
                <div>
                    <i class="fa fa-envelope mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="mailto:info@company.com">info@company.com</a>
                    <i class="fa fa-phone mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="tel:010-020-0340">010-020-0340</a>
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

    <!--Header-->
    <nav class="navbar navbar-expand-lg navbar-light shadow">
        <div class="container d-flex justify-content-between align-items-center">

            <a class="navbar-brand text-success logo h1 align-self-center" href="index.php?msgcookiesave">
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
                            <a class="nav-link" href="index.php?msgcookiesave">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="about.php?msgcookiesave">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="shop.php?msgcookiesave">Shop</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="contact.php?msgcookiesave">Contact</a>
                        </li>
                    </ul>
                </div>
                <div class="navbar align-self-center d-flex">
                    <div class="d-lg-none flex-sm-fill mt-3 mb-4 col-7 col-sm-auto pr-3">
                        <div class="input-group">
                            <input type="text" class="form-control" id="inputMobileSearch" placeholder="Search ...">
                            <div class="input-group-text">
                                <i class="fa fa-fw fa-search"></i>
                            </div>
                        </div>
                    </div>
                    <a class="nav-icon d-none d-lg-inline" href="#" data-bs-toggle="modal" data-bs-target="#templatemo_search">
                        <i class="fa fa-fw fa-search text-dark mr-2"></i>
                    </a>
                    <a class="nav-icon position-relative text-decoration-none" href="wishlist_article.php?msgcookiesave">
                        <i class="fa fa-fw fa-cart-arrow-down text-dark mr-1"></i>
                        <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark"></span>
                    </a>
                    <a class="nav-icon position-relative text-decoration-none" href="userProfile.php?msgcookiesave">
                        <i class="fa fa-fw fa-user text-dark mr-3"></i>
                        <span class="position-absolute top-0 left-100 translate-middle badge text-dark">🟢</span>
                    </a>
                </div>
            </div>

        </div>
    </nav>
    <!--Fin Header-->


    <!--Content User Presentation-->
    <div class="container rounded bg-white mt-5 mb-5">
        <div class="row">
            <h2>Option "Devenir Premium" pour des fonctionnalités plus avancées :</h2>
            <p>
            <h5>
                -Possibilité de poster et vendre ses propres articles <br>
                -Interagir par un reseau social <br>
                -Activation de l'option "Photo de Profile" <br>
            </h5>
            </p>


            <!--ContentLeft User Picture profile-->
            <div class="col border-right">
                <form method="post" enctype="multipart/form-data" action="">
                    <div class="container">
                    <label for="Option">Choisir Option Premium sur 1 an</label>
                    <input  type="checkbox" name="" id="option_1an">

                        <div id="display_1" class="row d-flex justify-content-center display_1">
                            <div class="col">
                                <div class="card rounded-3">
                                    <div class="card-body mx-1 my-2">
                                        <div class="d-flex align-items-center">
                                            <div class="m-2">
                                                <!-- <i class="fab fa-cc-visa fa-4x text-black pe-3"></i> -->
                                                <i class="fa-solid fa-star fa-beat-fade fa-2xl"></i>
                                            </div>
                                            <div>
                                                <p class="d-flex flex-column mb-0">
                                                    <b>Option premium sur 1 an</b><span class="small text-muted">Premium Niveau 1</span>
                                                </p>
                                            </div>
                                        </div>

                                        <div class="pt-3">
                                            <div class="d-flex flex-row pb-3">
                                                <div class="rounded border border-primary border-2 d-flex w-100 p-3 align-items-center" style="background-color: rgba(18, 101, 241, 0.07);">
                                                    <!-- <div class="d-flex align-items-center pe-3">
                                                        <input class="form-check-input" type="radio" name="radioNoLabelX" id="radioNoLabel11" value="" aria-label="..." checked />
                                                    </div> -->
                                                    <div class="d-flex flex-column">
                                                        <p class="mb-1 small text-primary">Coût total d'adhesion</p>
                                                        <h6 class="mb-0 text-primary">15.000 FCFA (à payer au siège)</h6>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form input-group mb-3">
                                                <label class="input-group-text" for="inputGroupFile02">Choisir votre image de profile</label>
                                                <input type="file" class="form-control" name="image_pp" id="">
                                            </div>

                                            <div class="form input-group mb-3">
                                                <label class="input-group-text" for="inputGroupFile02">Choisir votre photo de couverture</label>
                                                <input type="file" class="form-control" name="cover_pp" id="">
                                            </div>

                                            <div class="form input-group mb-3">
                                                <textarea placeholder="Ecrivez la description de votre compte. Il apparaitra sur le reseau social PromoAchat Network" class="form-control" name="description_premium" id="" cols="30" rows="10"></textarea>
                                            </div>


                                            <!-- <div class="d-flex flex-row pb-3">
                                                <div class="rounded border d-flex w-100 px-3 py-2 align-items-center">
                                                    <div class="d-flex align-items-center pe-3">
                                                        <input class="form-check-input" type="radio" name="radioNoLabelX" id="radioNoLabel22" value="" aria-label="..." />
                                                    </div>
                                                    <div class="d-flex flex-column py-1">
                                                        <p class="mb-1 small text-primary">Other amount</p>
                                                        <div class="d-flex flex-row align-items-center">
                                                            <h6 class="mb-0 text-primary pe-1">$</h6>
                                                            <input type="text" class="form-control form-control-sm" id="numberExample" style="width: 55px;" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center pb-1">
                                            <a href="#!" class="text-muted">Retour</a>
                                            <button type="submit" name="submitSwitch_1" class="btn btn-primary btn-lg">Devenir Premium sur 1 an</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!--Fin ContentLeft User Picture profile-->

            <!--ContentCenter User Presentation profile-->
            <div class="col border-right">
                <form method="post" enctype="multipart/form-data" action="">
                    <div class="container">
                    <label for="Option">Choisir Option Premium sur 3 ans</label>
                    <input  type="checkbox" name="" id="option_3ans">

                        <div id="display_2" class="row d-flex justify-content-center display_2">
                            <div class="col">
                                <div class="card rounded-3">
                                    <div class="card-body mx-1 my-2">
                                        <div class="d-flex align-items-center">
                                            <div class="m-2">
                                                <!-- <i class="fab fa-cc-visa fa-4x text-black pe-3"></i> -->
                                                <!-- <i class="fa-solid fa-sparkles fa-beat fa-2xl"></i>
                                                <i class="fa-duotone fa-stars fa-beat fa-2xl"></i>
                                                <i class="fa-solid fa-star fa-beat-fade fa-2xl"></i>
                                                <i class="fa-sharp fa-solid fa-star fa-beat"></i> -->
                                                <!-- <i class="fa-solid fa-stars fa-beat fa-2xl" style="color: #b26e10;"></i> -->
                                                <i class="fa-solid fa-ranking-star fa-beat fa-2xl" style="color: #9d670c;"></i>
                                            </div>
                                            <div>
                                                <p class="d-flex flex-column mb-0">
                                                    <b>Option Premium sur 3 ans</b><span class="small text-muted">Premium Niveau 2</span>
                                                </p>
                                            </div>
                                        </div>

                                        <div class="pt-3">
                                            <div class="d-flex flex-row pb-3">
                                                <div class="rounded border border-primary border-2 d-flex w-100 p-3 align-items-center" style="background-color: rgba(18, 101, 241, 0.07);">
                                                    <!-- <div class="d-flex align-items-center pe-3">
                                                        <input class="form-check-input" type="radio" name="radioNoLabelX" id="radioNoLabel11" value="" aria-label="..." checked />
                                                    </div> -->
                                                    <div class="d-flex flex-column">
                                                        <p class="mb-1 small text-primary">Coût total d'adhesion</p>
                                                        <h6 class="mb-0 text-primary">35.000 FCFA (à payer au siège)</h6>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form input-group mb-3">
                                                <label class="input-group-text" for="inputGroupFile02">Choisir votre image de profile</label>
                                                <input type="file" class="form-control" name="image_pp" id="">
                                            </div>
                                            <div class="form input-group mb-3">
                                                <label class="input-group-text" for="inputGroupFile02">Choisir votre photo de couverture</label>
                                                <input type="file" class="form-control" name="cover_pp" id="">
                                            </div>

                                            <div class="form input-group mb-3">
                                                <textarea placeholder="Ecrivez la description de votre compte. Il apparaitra sur le reseau social PromoAchat Network" class="form-control" name="description_premium" id="" cols="30" rows="10"></textarea>
                                            </div>


                                            <!-- <div class="d-flex flex-row pb-3">
                                                <div class="rounded border d-flex w-100 px-3 py-2 align-items-center">
                                                    <div class="d-flex align-items-center pe-3">
                                                        <input class="form-check-input" type="radio" name="radioNoLabelX" id="radioNoLabel22" value="" aria-label="..." />
                                                    </div>
                                                    <div class="d-flex flex-column py-1">
                                                        <p class="mb-1 small text-primary">Other amount</p>
                                                        <div class="d-flex flex-row align-items-center">
                                                            <h6 class="mb-0 text-primary pe-1">$</h6>
                                                            <input type="text" class="form-control form-control-sm" id="numberExample" style="width: 55px;" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center pb-1">
                                            <a href="#!" class="text-muted">Retour</a>
                                            <button type="submit" name="submitSwitch_2" class="btn btn-primary btn-lg">Devenir premium sur 3 ans</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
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
                    <a class="navbar-brand text-success logo h1 align-self-center" href="index.php?msgcookiesave">
                        <img class="logo__imageLink" src="./assets/img/logo/real4_2.png" alt="" srcset="">
                    </a>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li>
                            <i class="fas fa-map-marker-alt fa-fw"></i>
                            123 Consectetur at ligula 10660
                        </li>
                        <li>
                            <i class="fa fa-phone fa-fw"></i>
                            <a class="text-decoration-none" href="tel:010-020-0340">010-020-0340</a>
                        </li>
                        <li>
                            <i class="fa fa-envelope fa-fw"></i>
                            <a class="text-decoration-none" href="mailto:info@company.com">info@company.com</a>
                        </li>
                    </ul>
                </div>

                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-light border-bottom pb-3 border-light">Products</h2>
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
                    <h2 class="h2 text-light border-bottom pb-3 border-light">Further Info</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none" href="#">Home</a></li>
                        <li><a class="text-decoration-none" href="#">About Us</a></li>
                        <li><a class="text-decoration-none" href="#">Shop Locations</a></li>
                        <li><a class="text-decoration-none" href="#">FAQs</a></li>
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

    <script>
        document.getElementById('option_1an').onclick = function() {
            document.getElementById("option_1an").checked = true;
            document.getElementById("option_3ans").checked = false;

            document.getElementById("display_1").removeAttribute("class", "disabled");
            document.getElementById("display_2").setAttribute("class", "disabled");
        }

        document.getElementById('option_3ans').onclick = function() {
            document.getElementById("option_3ans").checked = true;
            document.getElementById("option_1an").checked = false;

            document.getElementById("display_2").removeAttribute("class", "disabled");
            document.getElementById("display_1").setAttribute("class", "disabled");

        }
    </script>
</body>

</html>