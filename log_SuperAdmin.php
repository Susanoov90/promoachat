<?php
    include("functions/logginSuperAdmin.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Login - SB Admin</title>
    <link href="assets/css/stylesAdmin.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="bg-secondary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-5">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4">Login - SuperAdministrateur</h3>
                                </div>
                                <div class="card-body">
                                    <form method='post'>
                                        <div class="form-floating mb-3">
                                            <input name="login" class="form-control" id="inputEmail" type="text" placeholder="" />
                                            <label for="inputEmail">Username SuperAdmin</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input name="password" class="form-control" id="inputPassword" type="password" placeholder="" />
                                            <label for="inputPassword">Password SuperAdmin</label>
                                        </div>
                                        <!-- <div class="form-check mb-3">
                                                <input class="form-check-input" id="inputRememberPassword" type="checkbox" value="" />
                                                <label class="form-check-label" for="inputRememberPassword">Remember Password</label>
                                            </div> -->
                                        <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                            <a class="small" href="password.html">Mot de passe oublié ?</a>
                                            <input class="btn btn-primary" name="submitSuperAdmin" type="submit" value="Cliquez pour se connecter"></input>
                                        </div>
                                    </form>
                                </div>
                                <?php if (isset($_GET['error_username'])) : ?>
                                    <div class="card-footer text-center py-3 alert alert-danger alert-dismissible m-2" role="alert">
                                        <div>La case username n'est pas remplie</div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php elseif (isset($_GET['error_password'])) : ?>
                                    <div class="card-footer text-center py-3 alert alert-danger alert-dismissible m-2" role="alert">
                                        <div>La case password n'est pas remplie</div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php elseif (isset($_GET['error_all'])) : ?>
                                    <div class="card-footer text-center py-3 alert alert-danger alert-dismissible m-2" role="alert">
                                        <div>Toutes les cases ne sont pas remplies!</div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php elseif (isset($_GET['authentification_error'])) : ?>
                                    <div class="card-footer text-center py-3 alert alert-warning alert-dismissible m-2" role="alert">
                                        <div>Oups... Les identifiants n'ont pas bien entrés</div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>

                                <?php endif; ?>

                                <!-- <div class="card-footer text-center py-3">
                                    <div class="small"><a href="register.html">Need an account? Sign up!</a></div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <!-- <div id="layoutAuthentication_footer">
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2023</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div> -->
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="assets/js/scriptsAdmin.js"></script>
</body>

</html>