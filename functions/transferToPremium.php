<?php
    require_once("functions/db_connexion.php");
    require_once("functions/displayData.php");
    if(isset($_POST['submitSwitch_1'],$_SESSION['sessionUSER'])){
        //Temps
        $time = time();
        
        //pour photo de profile
        $img_nom = $_FILES['image_pp']['name'];
        $tmp_nom = $_FILES['image_pp']['tmp_name'];

        //Deplacer photo de profile
        $nouveau_nom_img = $time.$img_nom;
        $deplacer_img = move_uploaded_file($tmp_nom, "assets/img/ppPremium/" ."pp_". $nouveau_nom_img);

        //pour photo de couverture
        $img_cover = $_FILES['cover_pp']['name'];
        $tmp_cover = $_FILES['cover_pp']['tmp_name'];

        //Deplacer photo de couverture
        $nouveau_nom_img_cover = $time.$img_cover;
        $deplacer_img_cover = move_uploaded_file($tmp_cover, "assets/img/coverPremium/" ."CC_". $nouveau_nom_img_cover);

        //Identifiants
        $id_premium="PREM_". rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9);
        $day = date('d-m-y');
        $time_fix=date('H:i:s');

        $request_insertPremium = "INSERT INTO client_premium(
            id_premium, 
            nom_premium,
            prenom_premium,
            phone_premium,
            mail_premium,
            profile_picture,
            login_premium,
            mdp_premium,
            day_enterPremium,
            time_enterPremium,
            type_niveau,
            couverture_picture,
            description_premium
        ) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)";

        $prepare_insertionPremium = $ct->prepare($request_insertPremium);
        $tab_insertionPremium = array($id_premium,$donnee['nom_inscrit'],$donnee['prenom_inscrit'],$donnee['phone_inscrit'],$donnee['mail_inscrit'],$nouveau_nom_img,$_SESSION['sessionUSER'],$donnee['mdp_inscrit'],$day,$time_fix,"Niveau 1","CC_". $nouveau_nom_img_cover,$_POST['description_premium']);

        $executionPremium = $prepare_insertionPremium->execute($tab_insertionPremium);

        if ($executionPremium == TRUE) {
            $successmsg = "TransfertReussie";
            header("Location: index?msgcookiesave&premium");
        }


    }
    elseif(isset($_POST['submitSwitch_2'],$_SESSION['sessionUSER'])){
        //Temps
        $time = time();
        
        //pour photo de profile
        $img_nom = $_FILES['image_pp']['name'];
        $tmp_nom = $_FILES['image_pp']['tmp_name'];

        //Deplacer photo de profile
        $nouveau_nom_img = $time.$img_nom;
        $deplacer_img = move_uploaded_file($tmp_nom, "assets/img/ppPremium/" ."pp_". $nouveau_nom_img);

        //pour photo de couverture
        $img_cover = $_FILES['cover_pp']['name'];
        $tmp_cover = $_FILES['cover_pp']['tmp_name'];

        //Deplacer photo de couverture
        $nouveau_nom_img_cover = $time.$img_cover;
        $deplacer_img_cover = move_uploaded_file($tmp_cover, "assets/img/coverPremium/" ."CC_". $nouveau_nom_img_cover);

        //Identifiants
        $id_premium="PREM_". rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9);
        $day = date('d-m-y');
        $time_fix=date('H:i:s');

        $request_insertPremium = "INSERT INTO client_premium(
            id_premium, 
            nom_premium,
            prenom_premium,
            phone_premium,
            mail_premium,
            profile_picture,
            login_premium,
            mdp_premium,
            day_enterPremium,
            time_enterPremium,
            type_niveau,
            couverture_picture,
            description_premium
        ) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)";

        $prepare_insertionPremium = $ct->prepare($request_insertPremium);
        $tab_insertionPremium = array($id_premium,$donnee['nom_inscrit'],$donnee['prenom_inscrit'],$donnee['phone_inscrit'],$donnee['mail_inscrit'],$nouveau_nom_img,$_SESSION['sessionUSER'],$donnee['mdp_inscrit'],$day,$time_fix,"Niveau 2","CC_". $nouveau_nom_img_cover,$_POST['description_premium']);

        $executionPremium = $prepare_insertionPremium->execute($tab_insertionPremium);

        if ($executionPremium == TRUE) {
            $successmsg = "TransfertReussie";
            header("Location: index?msgcookiesave&premium");
        }


    }
