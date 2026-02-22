<?php
    if(!isset($_SESSION['sessionUSER'])){
        session_start();
    }
    require("functions/db_connexion.php");
    include("functions/displayWishlist.php");
    include("functions/somme_price_wishlist.php");
    include("functions/displayData.php");
    require_once('fedapay/fedapay-php/init.php');

    if(isset($_POST['lose_pay'])){
        /* Remplacez VOTRE_CLE_API par votre véritable clé API */
        \FedaPay\FedaPay::setApiKey("sk_sandbox__aPDFn_mXO1soKAXLXvYXRmQ");

        /* Précisez si vous souhaitez exécuter votre requête en mode test ou live */
        \FedaPay\FedaPay::setEnvironment('sandbox'); //ou setEnvironment('live');

        /* Créer la transaction */
            \FedaPay\Transaction::create(array(
                "description" => "Achat d'article(s) coutant au total".$donnee_price['prix_total'].' FCFA',
                "amount" => $donnee_price['prix_total'],
                "currency" => ["iso" => "XOF"],
                "callback_url" => "payout?msgcookiesave&premium",
                "customer" => [
                    "firstname" => $donnee_premium['nom_premium'],
                    "lastname" => $donnee_premium['prenom_premium'],
                    "email" => $donnee_premium['mail_premium'],
                    "phone_number" => [
                        "number" => $donnee_premium['phone_premium'],
                        "country" => "ci"
                    ]
                ]
                ));

                $token = $transaction->generateToken();
                return header('Location: ' . $token->url);
                $transaction = \FedaPay\Transaction::retrieve($donnee_premium['mail_premium']);
                if ($transaction->status == "approved") {
                    echo "Paiement effectué";
                }
        
    }
