<?php

    require_once("functions/db_connexion.php");

    //Fonctions pour recupérer l'adresse ip du visiteur
    function getIp(){
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }
    //echo 'L adresse IP de l utilisateur est : ' . getIp();
    //Fin de la fonction pour recupérer l'adresse ip du visiteur


    //Code principale
    if (!isset($_GET['msgcookiesave']) && !isset($_GET['premium']) && !isset($_GET['admin'])) {
        if (!isset($_SESSION['sessionUSER'])) {
            if(!isset($_SESSION['visitorUSER'])){
                session_unset();
                $id_getIPvisitor = "VISITOR" . rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9);
                $adress_ip = getIp();
        
                if ($adress_ip == "::1") {
                    $adress_ip = "127.0.0.1";
                }
                $day_visitor = date('d-m-y');
                $time_visitor = date('H:i:s');
                $request_getIPvisitor = "INSERT INTO visiteur_day(
                            id_visiteur, 
                            adress_ip_visiteur,
                            day_visiteur,
                            time_visiteur
                        ) VALUES(?,?,?,?)";
        
                $prepare_getIPvisitor = $ct->prepare($request_getIPvisitor);
                $tab_getIPvisitor = array($id_getIPvisitor, $adress_ip, $day_visitor, $time_visitor);
        
                $execution_getIPvisitor = $prepare_getIPvisitor->execute($tab_getIPvisitor);
        
                if ($execution_getIPvisitor == TRUE) {
                    $successmsg = "";
                    $_SESSION['visitorUSER'] = $adress_ip;
                } else {
                    var_dump($execution_getIPvisitor);
                    var_dump($prepare_getIPvisitor);
                }                 
            } 
            // elseif(isset($_SESSION['visitorUSER'])){
            //     echo $_SESSION['visitorUSER'];
            // }
        }
    }

    
