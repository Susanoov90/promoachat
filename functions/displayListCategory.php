<?php
    require("functions/db_connexion.php");

    $request_display="SELECT nom_category FROM category_article ORDER BY nom_category";
    $prepare_display=$ct->prepare($request_display);
    $execute_display=$prepare_display->execute();
    $nb_ligne_display = $prepare_display->RowCount();

    if($nb_ligne_display!=FALSE){
        $donnee_display=$prepare_display->fetch();
    }
