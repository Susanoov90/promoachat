<?php
    require_once("functions/db_connexion.php");
    require("functions/sendContact.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success !</title>
</head>

<body style="color : white;">
    <script>
        <?php if (isset($msg)) : ?>
            alert("Message Envoyé et bien reçu ! Vous serez redirigé vers la page d'accueil. Verifiez votre mail pour l'accusé de reception");
            document.location.href = 'index.php';
        <?php endif ?>
    </script>

    <!-- Cette page est une transition vers la page d'accueil pour confirmation du mail-->'
</body>

</html>