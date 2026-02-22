<?php
session_start();
if (!isset($_GET['msgLivreur'], $_SESSION['livreurUser'])) {
    header("Location: 401.php?errorgetpastLivreur");
} else {
    include("functions/displayData.php");
    include("functions/displayLivreur.php");
    include("functions/displayCommandeV2.php");
    include("functions/displayPositionUser.php");
    include_once("functions/destroySession.php");

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande en Attente</title>

    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="assets/css/stylesAdmin.css" rel="stylesheet" />
    <!-- Make sure you put this AFTER Leaflet's CSS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- <script src="https://code.jquery.com/jquery-3.7.0.js" integrity="sha256-JlqSTELeR4TLqP0OG9dxM7yDPqX1ox/HfgiSLBj8+kM=" crossorigin="anonymous"></script> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <script src="https://kit.fontawesome.com/5c7c3a440b.js" crossorigin="anonymous"></script>

</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="delivery_LivreurFront?msgLivreur">Interface Livreur</a>

        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>

        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <!-- <li><a class="dropdown-item" href="#!">Settings</a></li>
                    <li><a class="dropdown-item" href="#!">Activity Log</a></li> -->
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li>
                        <form class="dropdown-item" action="" method="post">
                            <input type="submit" name="submitDeconnectLivreur" value="Se deconnecter">
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <!--Nav Gauche Content-->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <!--Demarrez-->
                        <div class="sb-sidenav-menu-heading">Demarrez</div>
                        <a class="nav-link" href="delivery_LivreurFront?msgLivreur">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                            Carte Interactive
                        </a>
                        <!--Fin Demarrez-->

                        <!--Interface Utilisateur-->
                        <div class="sb-sidenav-menu-heading">Section Commande</div>

                        <a class="nav-link" href="CommandeEnAttente?msgLivreur">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-pause"></i></div>
                            Commande en Attente
                        </a>
                        <a class="nav-link" href="CommandeSucessLivreur?msgLivreur">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-check"></i></div>
                            Mes Commandes Livrées et Validées
                        </a>
                    </div>

                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Connecté en tant que:</div>
                    Livreur
                </div>
            </nav>
        </div>
        <!--Fin Nav Gauche Content-->

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Bienvenue Livreur <?php echo $donnee_displayLivreur['nom_livreur'] . " " . $donnee_displayLivreur['prenom_livreur']; ?> <i class="fa-solid fa-motorcycle"></i></h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Connecté pour ce username => <?php echo $donnee_displayLivreur['login_livreur'] ?></li>
                    </ol>

                    <div class="">
                        <div class="h-100">
                            <div class="row d-flex justify-content-center align-items-center h-100">
                                <div class="col">
                                    <p><span class="h2"> Les Commandes en Attente</span></p>

                                    <?php if(isset($donnee_displayCommande)) : ?>
                                        <div class="card mb-4">
                                            <?php do { ?>
                                                <div class="card-body p-4">
                                                    <div class="row align-items-center">
                                                        <div class="col">
                                                            <form method="post">
                                                                <input type="text" name="id_commande" id="" value="<?php echo $donnee_displayCommande['id_commande'] ?>">
                                                                <p class="lead fw-normal mb-0"><button type="submit" class="btn btn-outline-info" name="getHisPosition">Voir sa position</button></p>
                                                            </form>

                                                        </div>
                                                        <div class="col">
                                                            <img src="./assets/img/article/real_Article/<?php echo $donnee_displayCommande['image_article'] ?>" class="img-fluid" alt="Generic placeholder image">
                                                        </div>
                                                        <div class="col d-flex justify-content-center">
                                                            <div>
                                                                <p class="small text-muted mb-4 pb-2">Nom</p>
                                                                <p class="lead fw-normal mb-0"><?php echo $donnee_displayCommande['nom_article'] ?></p>
                                                            </div>
                                                        </div>
                                                        <div class="col d-flex justify-content-center">
                                                            <div>
                                                                <p class="small text-muted mb-4 pb-2">Quantité(s)</p>
                                                                <p class="lead fw-normal mb-0"><?php echo $donnee_displayCommande['nb_article_wishlist_choice'] ?></p>
                                                            </div>
                                                        </div>
                                                        <div class="col d-flex justify-content-center">
                                                            <div>
                                                                <p class="small text-muted mb-4 pb-2">Prix</p>
                                                                <p class="lead fw-normal mb-0"><?php echo $donnee_displayCommande['prix_article'] ?> FCFA</p>
                                                            </div>
                                                        </div>
                                                        <div class="col d-flex justify-content-center">
                                                            <div>
                                                                <p class="small text-muted mb-4 pb-2">Type d'achat</p>
                                                                <p class="lead fw-normal mb-0"><?php echo $donnee_displayCommande['type_achatCommande'] ?></p>
                                                            </div>
                                                        </div>
                                                        <div class="col d-flex justify-content-center">
                                                            <div>
                                                                <p class="small text-muted mb-4 pb-2">Identifiant</p>
                                                                <p class="lead fw-normal mb-0"><?php echo $donnee_displayCommande['login_user'] ?></p>
                                                            </div>
                                                        </div>
                                                        <div class="col d-flex justify-content-center">
                                                            <form method="post">
                                                                <p class="small text-muted mb-4 pb-2">Statut</p>
                                                                <input type="text" name="id_commande" id="" value="<?php echo $donnee_displayCommande['id_commande'] ?>">
                                                                <p class="lead fw-normal mb-0"><button type='submit' name="beginLivePosition" class="btn btn-secondary">Cliquez pour demarrez la livraison</button></p>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } while ($donnee_displayCommande = $prepare_displayCommande->fetch()) ?>
                                        </div>
                                    <?php else : ?>
                                        <div class="card mb-4">
                                            Il n'y a aucune commande sur la plateforme actuellement. Restez au aguets !
                                        </div>
                                    <?php endif; ?>



                                    <!-- <div class="card mb-5">
                                        <div class="card-body p-4">

                                            <div class="float-end">
                                                <p class="mb-0 me-5 d-flex align-items-center">
                                                    <span class="small text-muted me-2">Order total:</span> <span class="lead fw-normal">$799</span>
                                                </p>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn btn-light btn-lg me-2">Continue shopping</button>
                                        <button type="button" class="btn btn-primary btn-lg">Add to cart</button>
                                    </div> -->

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; PromoAchat</div>
                        <div>
                            <a href="#">Politique de confidentialité</a>
                            &middot;
                            <a href="#">Conditions &amp; d'utilisation</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

    </div>

    <!--Script Javascript Position-->
    <script type="text/javascript">
        var map = L.map('map');
        map.setView([51.505, -0.09], 13);

        //Getting Map
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        //Geolocalisation
        navigator.geolocation.watchPosition(success, error);
        navigator.geolocation.getCurrentPosition(get);

        let marker, circle, zoomed;

        function success(pos) {
            /*UPDATE METHOD POSITION
                var livreurUse = {
                    longitude_livreur: pos.coords.latitude,
                    latitude_livreur: pos.coords.longitude,
                    accuracy_livreur:  pos.coords.accuracy,
                }

                const req= new XMLHttpRequest();

                req.open('POST',)
            CLOSE UPDATE METHOD*/

            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            const accuracy = pos.coords.accuracy;
            const getFixedPosition = document.querySelector(".getfixed");

            if (marker) {
                map.removeLayer(marker);
                map.removeLayer(circle)
            }

            /*let customIcon = L.icon({
                 iconUrl: 'man.png',
                iconSize:[70,70],
            })*/

            marker = L.marker([lat, lng], {
                    title: "Votre Position actuelle",
                    // icon: customIcon
                }).bindPopup("<h3>Votre position</h3>")
                .addTo(map);

            circle = L.circle([lat, lng], {
                radius: accuracy
            }).addTo(map);

            /* L.Routing.control({
                 waypoints:[
                     L.latLng(lat, lng), //Point de depart, position du livreur
                     L.latLng(5.45, -4), //Point d'arrivé, position du destinataire

                 ]
             }).addTo(map);*/


            if (!zoomed) {
                zoomed = map.fitBounds(circle.getBounds());
            }

            map.setView([lat, lng]);
            document.getElementById("displayLong").innerHTML = lng;
            document.getElementById("displayLat").innerHTML = lat;
            document.getElementById("displayAccu").innerHTML = accuracy;


            getFixedPosition.addEventListener("click", function(){
                document.querySelector('.myPosition input[name = "inputLat"]').value = lat;
                document.querySelector('.myPosition input[name = "inputLong"]').value = lng;
                document.querySelector('.myPosition input[name = "inputAccu"]').value = accuracy;
            })


            /* var arrayUserLocalisation=array();
                foreach(arrayUserLocalisation as localisation){
                    if(localisation[0]!=lat){
                        arrayUserLoaclisation.push(lat); 
                    }
                    if(localisation[1]!=lng){
                        arrayUserLocalisation.push(lng);
                    }
                    if(localisation[2]!=accuracy){
                        arrayUserLocalisation.push(lng);
                    }
            } */

            /* var arrayUserLocalisation = array();

                 if(arrayUserLoaclisation[0]!=lat){
                    arrayUserLoaclisation[0]=lat;
                 }
                 if(arrayUserLoaclisation[1]!=lng){
                     arrayUserLoaclisation[1]=lng;
                 }
                 if(arrayUserLoaclisation[2]!=accuracy){
                     arrayUserLoaclisation[2]=accuracy;
            }*/

        }

        function get(current_position) {
            document.querySelector('.myPosition input[name = "inputLat"]').value = current_position.coords.latitude;
            document.querySelector('.myPosition input[name = "inputLong"]').value = current_position.coords.longitude;
            document.querySelector('.myPosition input[name = "inputAccu"]').value = current_position.coords.accuracy;
        }

        function error(err) {
            if (err.code === 1) {
                alert("activez la geolocalisation s'il vous plait");
            } // else {
            //     alert("Impossible de recuperer votre localisation");
            // }
        }
    </script>
    <!--Fin Script Javascript Position-->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="assets/js/scriptsAdmin.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/js/demo/chart-area-demo.js"></script>
    <script src="assets/js/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="assets/js/datatables-simple-demo.js"></script>


</body>

</html>