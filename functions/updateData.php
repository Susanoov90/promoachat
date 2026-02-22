<?php
if (isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && isset($_POST['submitEdit'])) {
    $request = "UPDATE client_inscrit
                    SET nom_inscrit=?,
                    prenom_inscrit=?,
                    phone_inscrit=?,
                    mail_inscrit=?, 
                    login_inscrit=?,
                    mdp_inscrit=?

                    WHERE login_inscrit=?";

    $prepare = $ct->prepare($request);
    $tab = array($_POST['nom'], $_POST['prenom'], $_POST['phone'], $_POST['mail'], $_POST['login'], $_POST['mdp'], $_SESSION['sessionUSER']);
    $execute = $prepare->execute($tab);

    if ($execute == TRUE) {
        $update_success = 'Update Success';

        //mise à jour User Cookie et Session
        $cookie_login = $_POST['login'];
        $cookie_password = $_POST['mdp'];

        $i = [];

        $array_cookie = array(
            0 => $cookie_login,
            1 => $cookie_password
        );

        $convert_array_cookie = json_encode($array_cookie, true); //Convertir tableau en string

        setcookie("cookiepass", $convert_array_cookie);

        $_SESSION["sessionUSER"] = $_POST['login'];
        //Fin mise à jour User Cookie et Session

        header('Location: userProfile?msgcookiesave&update_success');
    }
} elseif (isset($_GET['msgcookiesave']) && isset($_GET['premium']) && isset($_POST['submitEdit'])) {
    $nom=$_POST['nom'];
    $prenom=$_POST['prenom'];
    $phone=$_POST['phone'];
    $mail=$_POST['mail'];
    $login=$_POST['login'];
    $mdp=$_POST['mdp'];
    $user=$_SESSION['session'];
    //pour photo de profile
    $img_nom = $_FILES['image_pp']['name'];
    $tmp_nom = $_FILES['image_pp']['tmp_name'];

    //Deplacer photo de profile
    $time = time();
    $nouveau_nom_img = $time . $img_nom;
    $deplacer_img = move_uploaded_file($tmp_nom, "assets/img/ppPremium/" . "pp_" . $nouveau_nom_img);

    //Update in Client Premium
    $request_p = "UPDATE client_premium

                SET nom_premium=?,
                prenom_premium=?,
                phone_premium=?,
                mail_premium=?, 
                profile_picture=?,
                login_premium=?,
                mdp_premium=?
    
                WHERE login_premium=?";

    $prepare_p = $ct->prepare($request_p);
    $tab_p = array($_POST['nom'], $_POST['prenom'], $_POST['phone'], $_POST['mail'], $nouveau_nom_img, $_POST['login'], $_POST['mdp'], $_SESSION['sessionUSER']);
    $execute_p = $prepare_p->execute($tab_p);


    //Update in Client Inscrit
    $request_ins = "UPDATE client_inscrit
            SET nom_inscrit=?,
            prenom_inscrit=?,
            phone_inscrit=?,
            mail_inscrit=?, 
            login_inscrit=?,
            mdp_inscrit=?

            WHERE login_inscrit=?";

    $prepare_ins = $ct->prepare($request_ins);
    $tab_ins = array($_POST['nom'], $_POST['prenom'], $_POST['phone'], $_POST['mail'], $_POST['login'], $_POST['mdp'], $_SESSION['sessionUSER']);
    $execute_ins = $prepare_ins->execute($tab_ins);


    if ($execute_ins == TRUE && $execute_p == TRUE) {
        $update_success = 'Update Success';

        //mise à jour User Cookie et Session
        $cookie_login = $_POST['login'];
        $cookie_password = $_POST['mdp'];

        $i = [];

        $array_cookie = array(
            0 => $cookie_login,
            1 => $cookie_password
        );

        $convert_array_cookie = json_encode($array_cookie, true); //Convertir tableau en string

        setcookie("cookiepass", $convert_array_cookie);

        $_SESSION["sessionUSER"] = $_POST['login'];
        //Fin mise à jour User Cookie et Session

        header('Location: userProfile?msgcookiesave&premium&update_success');
    } else {
        var_dump($execute_ins);
        var_dump($execute_p);
        var_dump($nouveau_nom_img);
        var_dump($tab_p);
        var_dump($prepare_p);
        var_dump($prepare_ins);
    }
}
