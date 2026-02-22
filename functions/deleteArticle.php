<?php

require("functions/db_connexion.php");
require_once("functions/displayArticle.php");

if (isset($_POST['submitDelete'])) {
    //Suppression de l'article depuis SuperAdmin
    $request_delete = "DELETE FROM article WHERE id_article=?";
    $prepare_delete = $ct->prepare($request_delete);
    $execute_delete = $prepare_delete->execute(array($_POST['id_article']));
    $nb_ligne_delete = $prepare_delete->RowCount();

    if ($nb_ligne_delete != FALSE) {
        echo 'Suppression Reussie !';
        // unlink("./assets/img/article/real_Article/" . $donnee_article['image_article']);
        header("Location: layoutStaticSuperAdmin?deleteSucess");
    }
}
