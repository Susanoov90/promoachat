<?php
    include("functions/logginClient.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/login.css">
    <script src="https://kit.fontawesome.com/5c7c3a440b.js" crossorigin="anonymous"></script>

    <title>Connexion - Client</title>
</head>

<body>
    <?php if(!isset($_GET['action'])) : ?>
        <div class="blockus">
            <div class="container">
            <a class="GetModify" href="index.php">
                <i class="fas fa-arrow-left me-1"></i>
                Retour à la page principale
            </a>
            </div>
        </div>
    <?php endif; ?>
    <div class="container">
        <!-- <div class="alert alert-danger alert-dismissible m-4 ml-6 mr-6" role="alert">
            <div>Impossible de se connecter car la case username n'est pas rempli </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div> -->
        <!-- code here -->
        <div class="card">
            <div class="card-background">
                <h2 class="card-heading">
                    Demarrons l'aventure !
                    <small>Connectons nous et profitons d'une immersion dans l'univers du eCommerce avec PromoAchat</small>
                </h2>
            </div>
            <form method="post" class="card-form">
                <div class="input">
                    <input name="login" type="text" class="input-field" value="" />
                    <label class="input-label">Username</label>
                </div>

                <!-- <div class="input">
                    <input type="text" class="input-field" value="" required />
                    <label class="input-label">Email</label>
                </div> -->

                <div class="input">
                    <input name="password" type="password" class="input-field" />
                    <label class="input-label">Mot de passe</label>
                </div>

                <div class="card-info">
                    <a href="">Mot de Passe oublié ?</a>
                </div>

                <div class="card-info">
                    <input type="checkbox" name="checkboxRemember" id=""> <span>Enregistrer Ma session Actuelle</span>
                </div>

                <div class="action">
                    <input name="submit" type="submit" class="action-button" value="Se connecter"></input>
                </div>

                <?php if (isset($_GET['error_username'])) : ?>
                    <div class="alert alert-danger alert-dismissible m-2" role="alert">
                        <div>La case username n'est pas remplie</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php elseif(isset($_GET['error_password'])) : ?>
                    <div class="alert alert-danger alert-dismissible m-2" role="alert">
                        <div>La case password n'est pas remplie</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php elseif(isset($_GET['error_all'])) : ?>
                        <div class="alert alert-danger alert-dismissible m-2" role="alert">
                        <div>Toutes les cases ne sont pas remplies!</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php elseif(isset($_GET['authentification_error'])) : ?>
                        <div class="alert alert-warning alert-dismissible m-2" role="alert">
                        <div>Oups... Les identifiants n'ont pas bien entrés</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                <?php endif; ?>

            </form>


        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
</body>

</html>