<?php
require("functions/db_connexion.php");

if (isset($_POST['publish'])) {
    if ( !isset($_POST['nom'],$_POST['prix'],$_POST['category'],$_POST['nb']) 
    && $_POST['nom'] == '' && $_POST['prix'] == '' && $_POST['category'] == '' && empty($_FILES['image_article']) && $_POST['nb'] == '') {
        $msg_error = 'Erreur All Adding Article';
        $nb_error=1;
        header("Location: addArticleSuperAdmin?errorFill_out=$nb_error");
        echo var_dump($_FILES['image_article']);
        echo var_dump($_POST['nom']);
        echo var_dump($_POST['prix']);
        echo var_dump($_POST['nb']);
        echo var_dump($_POST['category']);

        echo "1";
    } elseif ($_POST['nom'] == '' && $_POST['prix'] != '' && $_POST['category'] != '' && !empty($_FILES['image_article']) && $_POST['nb'] != '') {
        $msg_error = 'Erreur One Adding Article';
        $nb_error=2;
        header("Location: addArticleSuperAdmin?OneErrorFill_out=$nb_error");
        echo var_dump($_FILES['image_article']);
        echo var_dump($_POST['nom']);
        echo var_dump($_POST['prix']);
        echo var_dump($_POST['nb']);
        echo var_dump($_POST['category']);

        echo "2";
    } elseif ($_POST['prix'] == ''  && $_POST['nom'] != '' && $_POST['category'] != '' && !empty($_FILES['image_article']) && $_POST['nb'] != '') {
        $msg_error = 'Erreur One Adding Article';
        $nb_error=3;

        header("Location: addArticleSuperAdmin?OneErrorFill_out=$nb_error");
        echo var_dump($_FILES['image_article']);
        echo var_dump($_POST['nom']);
        echo var_dump($_POST['prix']);
        echo var_dump($_POST['nb']);
        echo var_dump($_POST['category']);

        echo "3";
    } elseif ($_POST['category'] == '' && $_POST['nom'] != '' && $_POST['prix'] != '' && !empty($_FILES['image_article']) && $_POST['nb'] != '') {
        $msg_error = 'Erreur One Adding Article';
        $nb_error=4;

        header("Location: addArticleSuperAdmin?OneErrorFill_out=$nb_error");
        echo var_dump($_FILES['image_article']);
        echo var_dump($_POST['nom']);
        echo var_dump($_POST['prix']);
        echo var_dump($_POST['nb']);
        echo var_dump($_POST['category']);

        echo "4";
    } elseif (empty($_FILES['image_article']) && $_POST['nom'] != '' && $_POST['category'] != '' && $_POST['prix'] != '' && $_POST['nb'] != '') {
        $msg_error = 'Erreur One Adding Article';
        $nb_error=5;

        header("Location: addArticleSuperAdmin?OneErrorFill_out=$nb_error");
        echo var_dump($_FILES['image_article']);
        echo var_dump($_POST['nom']);
        echo var_dump($_POST['prix']);
        echo var_dump($_POST['nb']);
        echo var_dump($_POST['category']);


        echo "5";
    } elseif (empty($_POST['nb']) && $_POST['nom'] != '' && $_POST['category'] != '' && $_POST['prix'] != '' && !empty($_FILES['image_article'])) {
        $msg_error = 'Erreur One Adding Article';
        $nb_error=6;

        header("Location: addArticleSuperAdmin?OneErrorFill_out=$nb_error");
        echo var_dump($_FILES['image_article']);
        echo var_dump($_POST['nom']);
        echo var_dump($_POST['prix']);
        echo var_dump($_POST['nb']);
        echo var_dump($_POST['category']);

        echo "6";
    } elseif (!empty($_FILES['image_article']) && $_POST['nom'] != '' && $_POST['prix'] != '' && $_POST['category'] != '' && $_POST['nb'] != '') {
        //pour image_article
        $img_nom = $_FILES['image_article']['name'];
        $tmp_nom = $_FILES['image_article']['tmp_name'];

        //Deplacer Image
        $time = time();
        $nouveau_nom_img = $time.$img_nom;
        $deplacer_img = move_uploaded_file($tmp_nom, "assets/img/article/real_Article/" . $nouveau_nom_img);
        $default_review = 1;

        if ($deplacer_img) {
            //insertion
            $id_article = "ART_" . rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9);

            $request_insertion = "INSERT INTO article(
                    id_article,
                    nom_article,
                    nb_article_dispo,
                    prix_article,
                    nom_category,
                    nb_review,
                    image_article
                ) VALUES(?,?,?,?,?,?,?)";

            $prepare_insertion = $ct->prepare($request_insertion);
            $tab_insertion = array($id_article, $_POST['nom'], $_POST['nb'], $_POST['prix'], $_POST['category'], $default_review, $nouveau_nom_img);

            $execution = $prepare_insertion->execute($tab_insertion);

            if ($execution == TRUE) {
                $successmsg = "ArticleAjouté";
                header("Location: layoutStaticSuperAdmin?sucessInsert");
            }
        } else {
            header("Location: addArticleSuperAdmin?ImageErrorFill_out");
        }
    } else {
        var_dump($execution);
        var_dump($prepare_insertion);
        var_dump($deplacer_img);
    }
}

 /*:::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::*/


// if(isset($_POST['publish'])){
//     //verifiez que l'image et le texte ont été choisies
//     if(!empty($_FILES['image']) && isset($_POST['nom'],$_POST['prix'],$_POST['category'],$_POST['nb']) && $_POST['text']!= ""){
        
//         //On récupère d'abord le nom de l'image
//         $img_nom = $_FILES['image']['name'];

//         //Nous définissons un nom temporaire
//         $tmp_nom = $_FILES['image']['tmp_name'];

//         //On récupère l'heure actuelle
//         $time = time();

//         //On rennomme l'image en utilisant cette formule : heure + nom de l'image (Pour avoir des images uniques)
//         $nouveau_nom_img = $time.$img_nom ;

//         //on déplace l'image dans un dossier appellé "image_bdd"
//         $deplacer_img = move_uploaded_file($tmp_nom,"image_bdd/".$nouveau_nom_img);

//         if($deplacer_img){
//             //si l'image a été mis dans le dossier 
//             //insérons le texte et le nom de l'image dans la base de données
//             $text = $_POST['text'] ;
//             $req = mysqli_query($con , "INSERT INTO image VALUES (NULL ,'$nouveau_nom_img','$text')");
//             //verifier que la requête fonctionne
//             if($req){
//                 //si oui , faire une redirection vers la page liste.php
//                 header("location:liste.php") ;
//             }else {
//                 //si non
//                 $message = "Echec de l'ajout de l'image !";
//             }
//         }else {
//             //si non
//             $message = "Veuillez choisir une image avec une taille inférieur à 1Mo !";
//         }

//     }else {
//         //si les champs sont vides on affiche un message
//         $message = "Veuillez remplir tous les champs !";
//     }
// }
