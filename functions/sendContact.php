<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    
    require("phpmailer/PHPMailer-master/src/Exception.php");
    require("phpmailer/PHPMailer-master/src/PHPMailer.php");
    require("phpmailer/PHPMailer-master/src/SMTP.php");    
    
    require_once("functions/db_connexion.php");

    if(isset($_POST['submitMessage'])){
        $id_contact = "CONTACT_". rand(0,9). rand(0,9). rand(0,9). rand(0,9);
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $mail = $_POST['mail'];
        $sujet = $_POST['sujet'];
        $contenu = $_POST['message'];

        $requete_1 = "INSERT INTO contact(id_contact,nom_contact,prenom_contact,mail_contact,sujet_contact,contenu_contact) VALUES(?,?,?,?,?,?)";
        $prepare_1 = $ct->prepare($requete_1);
        $tab_1 = array($id_contact,$nom,$prenom,$mail,$sujet,$contenu);

        $execute_1 = $prepare_1->execute($tab_1);

        $mail = new PHPMailer(true);

        $mail->isSMTP();
    
        $mail->SMTPDebug = 2;
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'PromoAchat11@gmail.com';
        $mail->Password = 'zrgibcunwijlvxbx';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;
    
        $mail->setFrom('PromoAchat11@gmail.com');
        $mail->addAddress($_POST['mail']);
    
        $mail->isHTML(true);
    
        $mail->Subject = "Le message fut bien recu !";
        $mail->Body =
            "
            L'equipe PromoAchat a bien recu votre message ! Il est en cours de traitement.
        ";
    
        $mail->send();
    
        if($execute_1 ==true){
            if ($mail->send() == true) {
                $msg =
                    "Success";
            }
        }
      
    }
