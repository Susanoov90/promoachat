<?php
    header('Content-type: text/html; charset=ISO-8859-1');
    include("functions/displayListCategory.php");
    include("functions/insertArticle.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Register - SB Admin</title>
    <link href="assets/css/stylesAdmin.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="bg-secondary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-7">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4">Ajouter un article</h3>
                                </div>
                                <div class="card-body">
                                    <form method="post" enctype="multipart/form-data">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input name="nom" class="form-control" id="inputFirstName" type="text" placeholder="Enter your first name" />
                                                    <label for="inputFirstName">Nom de l'article</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input name="nb" class="form-control" id="inputLastName" type="text" placeholder="Enter your last name" />
                                                    <label for="inputLastName">Nombre d'article Disponible</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input name="prix" class="form-control" id="inputEmail" type="text" placeholder="name@example.com" />
                                            <label for="inputEmail">Prix de l'article</label>
                                        </div>

                                        <div class="form mb-3">
                                            <select name="category" class="form-control form-select form-select-lg mb-3" aria-label=".form-select-lg example">
                                                <option selected>Cliquez pour selectionner une categorie</option>
                                                <?php do { ?>
                                                    <option value="<?php echo html_entity_decode($donnee_display['nom_category'], ENT_SUBSTITUTE) ?>">
                                                        <?php echo html_entity_decode($donnee_display['nom_category'], ENT_SUBSTITUTE) ?>
                                                    </option>
                                                <?php } while ($donnee_display = $prepare_display->fetch()) ?>
                                            </select>
                                        </div>

                                        <div class="form input-group mb-3">
                                            <label class="input-group-text" for="inputGroupFile02">Choisir l'image</label>
                                            <input type="file" class="form-control" name="image_article" id="">
                                        </div>
                                        <div class="mt-4 mb-0">
                                            <div class="d-grid"><input name="publish" class="btn btn-primary btn-block" type="submit" value="Ajouter Un Article"></div>
                                        </div>
                                    </form>
                                    <div class="form mb-3">
                                        <?php if (isset($_GET['OneErrorFill_out'])) : ?>
                                            <div class="alert alert-warning alert-dismissible m-2" role="alert">
                                                <div>Il manque une case à remplir...</div>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                        <?php elseif (isset($_GET['errorInsertion'])) : ?>
                                            <div class="alert alert-warning alert-dismissible m-2" role="alert">
                                                <div>Impossible de vous enregistrer</div>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                        <?php elseif (isset($_GET['errorFill_out'])) : ?>
                                            <div class="alert alert-warning alert-dismissible m-2" role="alert">
                                                <div>Vous n'avez pas rempli toutes les cases !</div>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                        <?php elseif (isset($_GET['ImageErrorFill_out'])) : ?>
                                            <div class="alert alert-warning alert-dismissible m-2" role="alert">
                                                <div>Votre image doit faire moins de 1Mo ou 1MB</div>
                                                
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                        <?php endif; ?>

                                    </div>
                                </div>

                                <!-- <div class="card-footer text-center py-3">
                                    <div class="small"><a href="login.html">Have an account? Go to login</a></div>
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