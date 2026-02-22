<?php
    require_once("functions/db_connexion.php");
    require_once("functions/displayData.php");

    if(isset($_POST['submitPostPub'])){
        $descrip=$_POST['description']." Contactez moi sur ".$donnee_premium['phone_premium'];
        
        //pour photo de profile
        $img_nom = $_FILES['fil_postPub']['name'];
        $tmp_nom = $_FILES['fil_postPub']['tmp_name'];

        //Deplacer photo de profile
        $time = time();
        $nouveau_nom_img = $time.$img_nom;
        $deplacer_img = move_uploaded_file($tmp_nom, "assets/img/publier/" ."pb_". $nouveau_nom_img);
        $id_publication="PUB_". rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9);
        $day = date('d-m-y');
        $time_fix=date('H:i:s');
        $nb=0;

        $request_insertion = "INSERT INTO publication(
            id_pub,
            photo_pub,
            description_pub,
            nb_like,
            nb_dislike,
            time_post,
            login_user,
            day_post,
            profile_picture
        ) VALUES(?,?,?,?,?,?,?,?,?)";

        $prepare_insertion = $ct->prepare($request_insertion);
        $tab_insertion = array($id_publication,$nouveau_nom_img, $descrip, $nb, $nb, $time_fix, $_SESSION['sessionUSER'],$day,$donnee_premium['profile_picture']);
         $character_solve=$ct->prepare("SET NAMES utf8")->execute();
        $execution = $prepare_insertion->execute($tab_insertion);

        if ($execution == TRUE) {
            $successmsg = "PublicationAjouté";
            header("Location: indexNetwork?msgcookiesave&premium&successPub");
        } else{
            var_dump($execution);
            var_dump($tab_insertion);
            var_dump($prepare_insertion);
        }
        
        
    }