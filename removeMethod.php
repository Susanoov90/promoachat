<?php 
    session_start();
    include("functions/db_connexion.php");
    require("functions/removeFromWishlist.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <input type="submit" name="submitdelete" value="Cliquez pour être rediriger">
    </form>
</body>
</html>