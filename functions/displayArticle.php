<?php

    require("functions/db_connexion.php");

    //Recherche dans les clients inscrits
    $request_article = "SELECT * FROM article ORDER BY image_article DESC";
    $prepare_article = $ct->prepare($request_article);
    $execute_article = $prepare_article->execute();
    $nb_ligne_article = $prepare_article->RowCount();

    if($nb_ligne_article != FALSE){
        $donnee_article= $prepare_article->fetch();
        $donnee_article_json = json_encode($donnee_article);
    }


    if(isset($_GET['id_produit'])){
        $request_OneArticle = "SELECT * FROM article WHERE id_article = ?";
        $prepare_OneArticle = $ct->prepare($request_OneArticle);
        $execute_OneArticle = $prepare_OneArticle->execute(array($_GET['id_produit']));
        $nb_ligne_OneArticle = $prepare_OneArticle->RowCount();

        if($nb_ligne_OneArticle!= FALSE){
            $donnee_OneArticle= $prepare_OneArticle->fetch();
            $donnee_OneArticle_json = json_encode($donnee_OneArticle);
        }

        $request_OtherArticle = "SELECT * FROM article WHERE id_article <> ?";
        $prepare_OtherArticle = $ct->prepare($request_OtherArticle);
        $execute_OtherArticle = $prepare_OtherArticle->execute(array($_GET['id_produit']));
        $nb_ligne_OtherArticle = $prepare_OtherArticle->RowCount();

        if($nb_ligne_OtherArticle!= FALSE){
            $donnee_OtherArticle= $prepare_OtherArticle->fetch();
            $donnee_OtherArticle_json = json_encode($donnee_OtherArticle);
        }
    }

    if(isset($_GET['get_Ordered'])){
        $request_WithCategory = "SELECT * FROM article WHERE nom_category = ?";
        $prepare_WithCategory = $ct->prepare($request_WithCategory);
        $execute_WithCategory = $prepare_WithCategory->execute(array($_GET['get_Ordered']));
        $nb_ligne_WithCategory = $prepare_WithCategory->RowCount();

        if($nb_ligne_WithCategory!= FALSE){
            $donnee_WithCategory= $prepare_WithCategory->fetch();
            $donnee_WithCategory_json = json_encode($donnee_WithCategory);
        }
    }

    if(isset($_GET['StructByName'])){
        $request_OrderByName = "SELECT * FROM article ORDER BY nom_article ASC";
        $prepare_OrderByName = $ct->prepare($request_OrderByName);
        $execute_OrderByName = $prepare_OrderByName->execute();
        $nb_ligne_OrderByName = $prepare_OrderByName->RowCount();

        if($nb_ligne_OrderByName!= FALSE){
            $donnee_OrderByName= $prepare_OrderByName->fetch();
            $donnee_OrderByName_json = json_encode($donnee_OrderByName);
        }

    }
