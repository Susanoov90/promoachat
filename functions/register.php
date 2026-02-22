<?php

require("functions/db_connexion.php");

//Inscription Client et Controle
if (isset($_POST['submit']) && $_POST['nom_client']=='' && $_POST['prenom_client']=='' && $_POST['numero_client']=='' && $_POST['email_client']=='' && $_POST['login_client']=='' && $_POST['password_client']=='') {
    $msg_error='Erreur All Register';
    header("Location: registerPageClient?errorFill_out");
}

elseif(isset($_POST['submit']) && $_POST['nom_client']=='' && $_POST['prenom_client']!='' && $_POST['numero_client']!='' && $_POST['email_client']!='' && $_POST['login_client']!='' && $_POST['password_client']!=''){
    $msg_error='Erreur One Register';
    header("Location: registerPageClient?OneErrorFill_out");
}

elseif(isset($_POST['submit']) && $_POST['prenom_client']==''  && $_POST['nom_client']!='' && $_POST['prenom_client']!='' && $_POST['numero_client']!='' && $_POST['login_client']!='' && $_POST['password_client']!=''){
    $msg_error='Erreur One Register';
    header("Location: registerPageClient?OneErrorFill_out");
}

elseif(isset($_POST['submit']) && $_POST['numero_client']=='' && $_POST['nom_client']!='' && $_POST['prenom_client']!='' && $_POST['email_client']!='' && $_POST['login_client']!='' && $_POST['password_client']!=''){
    $msg_error='Erreur One Register';
    header("Location: registerPageClient?OneErrorFill_out");
}

elseif(isset($_POST['submit']) && $_POST['email_client']=='' && $_POST['nom_client']!='' && $_POST['prenom_client']!='' && $_POST['numero_client']!='' && $_POST['login_client']!='' && $_POST['password_client']!=''){
    $msg_error='Erreur One Register';
    header("Location: registerPageClient?OneErrorFill_out");
}

elseif(isset($_POST['submit']) && $_POST['login_client']=='' && $_POST['nom_client']!='' && $_POST['prenom_client']!='' && $_POST['numero_client']!='' && $_POST['email_client']!='' && $_POST['password_client']!=''){
    $msg_error='Erreur One Register';
    header("Location: registerPageClient?OneErrorFill_out");
}

elseif(isset($_POST['submit']) && $_POST['password_client']=='' && $_POST['nom_client']!='' && $_POST['prenom_client']!='' && $_POST['numero_client']!='' && $_POST['email_client']!='' && $_POST['login_client']!=''){
    $msg_error='Erreur One Register';
    header("Location: registerPageClient?OneErrorFill_out");
}

elseif(isset($_POST['submit']) && $_POST['nom_client']!='' && $_POST['prenom_client']!='' && $_POST['numero_client']!='' && $_POST['email_client']!='' && $_POST['login_client']!='' && $_POST['password_client']!='') {
    $nom = $_POST['nom_client'];
    $prenom = $_POST['prenom_client'];
    $number = $_POST['numero_client'];
    $mail = $_POST['email_client'];
    $login = $_POST['login_client'];
    $mdp = $_POST['password_client'];
    $id = 'INS_CLI' . rand(0, 9) . rand(0, 9) . rand(0, 9);

    $requete = "INSERT INTO client_inscrit(id_inscrit,nom_inscrit,prenom_inscrit,phone_inscrit,mail_inscrit,login_inscrit,mdp_inscrit,live_location_inscrit) VALUES(?,?,?,?,?,?,?,?)";
    $prepare = $ct->prepare($requete);
    $tab = array($id, $nom, $prenom, $number, $mail, $login, $mdp, "");
    $execute = $prepare->execute($tab);

    if ($execute == true) {
        $sucessregister = "success";
        echo $sucessregister;
        header("Location: loginpage?action=$sucessregister");
    } else {
        $error_msgAuth='Erreur Insertion';
        header("Location: registerPageClient?errorInsertion");
        echo 'execute : ' . var_dump($execute);
        echo 'tab : ' . var_dump($tab);
        // echo 'prepare : '.var_dump($prepare);
        // echo 'requete : '.var_dump($requete);
        // echo 'ct : '.var_dump($ct);

    }
}
//Fin Inscription Client et Controle

//Inscription Admin
if (isset($_POST['nom_admin']) && isset($_POST['login_admin']) && isset($_POST['password_admin'])) {
    $nom = $_POST['nom_admin'];
    $prenom = $_POST['prenom_admin'];
    $mail = $_POST['mail_admin'];
    $number = $_POST['number_admin'];
    $login = $_POST['login_admin'];
    $mdp = $_POST['password_admin'];
    $id = 'AD' . rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9);

    $requete = "INSERT INTO administrator(id_admin,nom_admin,prenom_admin,phone_admin,mail_admin,login_admin,mdp_admin) VALUES(?,?,?,?,?,?,?)";
    $prepare = $ct->prepare($requete);
    $tab = array($id, $nom, $prenom, $number, $mail, $login, $mdp);
    $execute = $prepare->execute($tab);

    if ($execute == true) {
        $sucessregister = "successRegisterAdmin";
        echo $sucessregister;
        header("Location: loginPage.php?action=$sucessregister");
    }
}
//Fin Inscription Admin

//Inscription Livreur et Controle
if (isset($_POST['submit_livreur']) && $_POST['nom_livreur']=='' && $_POST['prenom_livreur']=='' && $_POST['numero_livreur']=='' && $_POST['email_livreur']=='' && $_POST['login_livreur']=='' && $_POST['password_livreur']=='') {
    $msg_error='Erreur All Register';
    header("Location: registerPageLivreur?errorFill_out");
}

elseif(isset($_POST['submit_livreur']) && $_POST['nom_livreur']=='' && $_POST['prenom_livreur']!='' && $_POST['numero_livreur']!='' && $_POST['email_livreur']!='' && $_POST['login_livreur']!='' && $_POST['password_livreur']!=''){
    $msg_error='Erreur One Register';
    header("Location: registerPageLivreur?OneErrorFill_out");
}

elseif(isset($_POST['submit_livreur']) && $_POST['prenom_livreur']==''  && $_POST['nom_livreur']!='' && $_POST['prenom_livreur']!='' && $_POST['numero_livreur']!='' && $_POST['login_livreur']!='' && $_POST['password_livreur']!=''){
    $msg_error='Erreur One Register';
    header("Location: registerPageLivreur?OneErrorFill_out");
}

elseif(isset($_POST['submit_livreur']) && $_POST['numero_livreur']=='' && $_POST['nom_livreur']!='' && $_POST['prenom_livreur']!='' && $_POST['email_livreur']!='' && $_POST['login_livreur']!='' && $_POST['password_livreur']!=''){
    $msg_error='Erreur One Register';
    header("Location: registerPageLivreur?OneErrorFill_out");
}

elseif(isset($_POST['submit_livreur']) && $_POST['email_livreur']=='' && $_POST['nom_livreur']!='' && $_POST['prenom_livreur']!='' && $_POST['numero_livreur']!='' && $_POST['login_livreur']!='' && $_POST['password_livreur']!=''){
    $msg_error='Erreur One Register';
    header("Location: registerPageLivreur?OneErrorFill_out");
}

elseif(isset($_POST['submit_livreur']) && $_POST['login_livreur']=='' && $_POST['nom_livreur']!='' && $_POST['prenom_livreur']!='' && $_POST['numero_livreur']!='' && $_POST['email_livreur']!='' && $_POST['password_livreur']!=''){
    $msg_error='Erreur One Register';
    header("Location: registerPageLivreur?OneErrorFill_out");
}

elseif(isset($_POST['submit_livreur']) && $_POST['password_livreur']=='' && $_POST['nom_livreur']!='' && $_POST['prenom_livreur']!='' && $_POST['numero_livreur']!='' && $_POST['email_livreur']!='' && $_POST['login_livreur']!=''){
    $msg_error='Erreur One Register';
    header("Location: registerPageLivreur?OneErrorFill_out");
}

elseif(isset($_POST['submit_livreur']) && $_POST['nom_livreur']!='' && $_POST['prenom_livreur']!='' && $_POST['numero_livreur']!='' && $_POST['email_livreur']!='' && $_POST['login_livreur']!='' && $_POST['password_livreur']!='') {
    $nom = $_POST['nom_livreur'];
    $prenom = $_POST['prenom_livreur'];
    $number = $_POST['numero_livreur'];
    $mail = $_POST['email_livreur'];
    $login = $_POST['login_livreur'];
    $mdp = $_POST['password_livreur'];
    $id = 'LIV' . rand(0, 9) . rand(0, 9) . rand(0, 9);

    $requete = "INSERT INTO livreur(id_livreur,nom_livreur,prenom_livreur,phone_livreur,mail_livreur,login_livreur,mdp_livreur) VALUES(?,?,?,?,?,?,?)";
    $prepare = $ct->prepare($requete);
    $tab = array($id, $nom, $prenom, $number, $mail, $login, $mdp);
    $execute = $prepare->execute($tab);

    if ($execute == true) {
        $sucessregister = "success";
        echo $sucessregister;
        header("Location: log_delivery?action=$sucessregister");
    } else {
        $error_msgAuth='Erreur Insertion';
        header("Location: registerPageLivreur?errorInsertion");
        echo 'execute : ' . var_dump($execute);
        echo 'tab : ' . var_dump($tab);
        // echo 'prepare : '.var_dump($prepare);
        // echo 'requete : '.var_dump($requete);
        // echo 'ct : '.var_dump($ct);

    }
}

//Fin Inscription Livreur et Controle

