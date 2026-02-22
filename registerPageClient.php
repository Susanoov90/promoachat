<?php
  include("functions/register.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Register - Client</title>
  <link href="https://fonts.googleapis.com/css?family=Karla:400,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.materialdesignicons.com/4.8.95/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
  <link rel="stylesheet" href="assets/css/style_register.css">
  <script src="https://kit.fontawesome.com/5c7c3a440b.js" crossorigin="anonymous"></script>

</head>
<body>

  <div class="blockus">
    <div class="container">
      <a href="index.php">
          <i class="fas fa-arrow-left me-1"></i>
          Retour à la page principale
      </a>
    </div>
  </div>
  
  <main class="d-flex align-items-center min-vh-100 py-3 py-md-0">
    <div class="container">
      <div class="card login-card">
        <div class="row no-gutters">
          <div class="col-md-5">
            <!-- <img src="assets/img/login.jpg" alt="login" class="login-card-img"> -->
            <video class="videoNone--767 mx-auto" height="840" autoplay loop muted src="assets/videos/registerVideo.mp4">
            </video>

          </div>
          <div class="col-md-7">
            <div class="card-body">
              <div class="brand-wrapper">
                <img src="assets/img/logo/real2.png" alt="logo" class="logo">
              </div>
              <p class="login-card-description"><h2>Inscription</h2></p>

              <form method='post'>
                  <div class="form-group">
                    <label for="nom" class="sr-only">Votre nom</label>
                    <input type="text" name="nom_client" id="nom" class="form-control" placeholder="Entrez votre nom">
                  </div>

                  <div class="form-group mb-4">
                    <label for="prenom" class="sr-only">Votre prenom</label>
                    <input type="text" name="prenom_client" id="prenom" class="form-control" placeholder="Entrez votre prenom">
                  </div>

                  <div class="form-group">
                    <label for="numero" class="sr-only">Votre numéro de téléphone</label>
                    <input type="number" name="numero_client" id="numero" class="form-control" placeholder="Entrez votre numero de telephone">
                  </div>

                  <div class="form-group">
                    <label for="email" class="sr-only">Votre mail</label>
                    <input type="email" name="email_client" id="email" class="form-control" placeholder="Entrez votre mail">
                  </div>

                  <div class="form-group">
                    <label for="username" class="sr-only">Creez un username unique</label>
                    <input type="text" name="login_client" id="username" class="form-control" placeholder="Creez votre username unique">
                  </div>

                  <div class="form-group">
                    <label for="mdp" class="sr-only">Creez votre mot de passe unique</label>
                    <input type="password" name="password_client" id="mdp" class="form-control" placeholder="Creez votre mot de passe !">
                  </div>

                  <input type="submit" name="submit" id="login" class="btn btn-block login-btn mb-4" value="Inscrivez-vous !">
                </form>

                <!-- <a href="#!" class="forgot-password-link">Forgot password?</a> -->
                <p class="login-card-footer-text"><a href="#!" class="text-reset">Avez-vous deja un compte ? Cliquez pour vous connecter</a></p>

                <?php if (isset($_GET['OneErrorFill_out'])) : ?>
                    <div class="alert alert-warning alert-dismissible m-2" role="alert">
                        <div>Il manque une case à remplir...</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php elseif(isset($_GET['errorInsertion'])) : ?>
                  <div class="alert alert-warning alert-dismissible m-2" role="alert">
                        <div>Impossible de vous enregistrer</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php elseif(isset($_GET['errorFill_out'])) : ?>
                    <div class="alert alert-warning alert-dismissible m-2" role="alert">
                        <div>Vous n'avez pas rempli toutes les cases !</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <!-- <nav class="login-card-footer-nav">
                  <a href="#!">Terms of use.</a>
                  <a href="#!">Privacy policy</a>
                </nav> -->
            </div>
          </div>
        </div>
      </div>
      <!-- <div class="card login-card">
        <img src="assets/images/login.jpg" alt="login" class="login-card-img">
        <div class="card-body">
          <h2 class="login-card-title">Login</h2>
          <p class="login-card-description">Sign in to your account to continue.</p>
          <form action="#!">
            <div class="form-group">
              <label for="email" class="sr-only">Email</label>
              <input type="email" name="email" id="email" class="form-control" placeholder="Email">
            </div>
            <div class="form-group">
              <label for="password" class="sr-only">Password</label>
              <input type="password" name="password" id="password" class="form-control" placeholder="Password">
            </div>
            <div class="form-prompt-wrapper">
              <div class="custom-control custom-checkbox login-card-check-box">
                <input type="checkbox" class="custom-control-input" id="customCheck1">
                <label class="custom-control-label" for="customCheck1">Remember me</label>
              </div>              
              <a href="#!" class="text-reset">Forgot password?</a>
            </div>
            <input name="login" id="login" class="btn btn-block login-btn mb-4" type="button" value="Login">
          </form>
          <p class="login-card-footer-text">Don't have an account? <a href="#!" class="text-reset">Register here</a></p>
        </div>
      </div> -->
    </div>
  </main>
  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
</body>
</html>
