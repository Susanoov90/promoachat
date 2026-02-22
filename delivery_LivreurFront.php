<?php
session_start();
if (!isset($_GET['msgLivreur'], $_SESSION['livreurUser'])) {
    header("Location: 401.php?errorgetpastLivreur");
} else {
    header("Cache-Control: no-cache, must-revalidate");
    include("functions/displayLivreur.php");
    require("functions/displayPositionUser.php");
    include("functions/updateDeliveryPosition.php");
    include_once("functions/destroySession.php");

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <meta http-equiv='cache-control' content='no-cache'>
    <meta http-equiv='expires' content='0'>
    <meta http-equiv='pragma' content='no-cache'>
    <title>Livreur - Front</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />

    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="assets/css/stylesAdmin.css" rel="stylesheet" />
    <!-- Make sure you put this AFTER Leaflet's CSS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- <script src="https://code.jquery.com/jquery-3.7.0.js" integrity="sha256-JlqSTELeR4TLqP0OG9dxM7yDPqX1ox/HfgiSLBj8+kM=" crossorigin="anonymous"></script> -->
    <script src="https://kit.fontawesome.com/5c7c3a440b.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    <?php if (isset($message)) : ?>
        <span><?php echo $message; ?></span>
    <?php endif; ?>
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="delivery_LivreurFront?msgLivreur">Interface Livreur</a>

        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>

        <!-- Navbar Search-->
        <!-- <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <div class="input-group">
                <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
            </div>
        </form> -->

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

                    <div id="map"></div>

                    <div class="container mb-2 mt-2">
                        <form action="" id="LoopPosition" class="myPosition" method="post">
                            <span>Longitude :</span><input id="displayLong" name="displayLong" type="text" readonly style="width: 400px;"> <br>
                            <span>Latitude: </span> <input id="displayLat" name="displayLat" type="text" readonly style="width: 400px;"> <br>
                            <span>Accuracy : </span><input id="displayAccu" name="displayAccu" type="text" readonly style="width: 400px;"> <br>
                            <?php if (isset($_GET['DeliveryCourse'])) : ?>
                                <button type="submit" name="submitPositionForLivreur" class="btn btn-info">Cliquer pour une mise a jour de votre position pour le client</button>
                                <button type="submit" name="SuccessToDelivery" class="btn btn-success">Valider la livraison</button>
                            <?php endif; ?>
                        </form>
                    </div>

                    <?php if (isset($_GET['positionUserActually'])) : ?>
                        <div class="container mb-2 mt-2">
                            <div class="myPosition">
                                <span>Longitude du client :</span><input id="displayLongClient" type="text" style="width: 400px;" readonly value="<?php echo $donnee_getPos['longitude_premium'] ?>"> <br>
                                <span>Latitude du client : </span><input id="displayLatClient" type="text" style="width: 400px;" readonly value="<?php echo $donnee_getPos['latitude_premium'] ?>"> <br>
                                <span>Accuracy du client : </span><!--<span id="displayAccu"></span>--><input id="displayAccuClient" type="text" readonly style="width: 400px;" value="<?php echo $donnee_getPos['accuracy_premium'] ?>"> <br>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div id="getUpdatedPosition">
                        <?php if (isset($_GET['updating'])) : ?>
                            <span><?php echo "Position Modifié avec succes, ne vous inquiétez pas du changement brusque. Nous faisons l'effort de récalibrer votre position au plus vite !"; ?></span>
                        <?php endif; ?>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="assets/js/scriptsAdmin.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/js/demo/chart-area-demo.js"></script>
    <script src="assets/js/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="assets/js/datatables-simple-demo.js"></script>
    <!--Script Javascript Position-->
    <!-- <script type="text/javascript">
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
            // setInterval(clicAutomatiquement,15000);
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
            document.getElementById("displayLong").value = lng;
            document.getElementById("displayLat").value = lat;
            document.getElementById("displayAccu").value = accuracy;

            var lng_forAjax = document.getElementById("displayLong").value;


            const lng_client = document.getElementById('displayLongClient').value;
            const lat_client = document.getElementById('displayLatClient').value;
            const accuracy_client = document.getElementById('displayAccuClient').client;

            // alert(lat_client);

            if (lng_client !== "" && lat_client !== "" && accuracy_client !== "") {
                L.Routing.control({
                    waypoints: [
                        L.latLng(lat, lng), //Point de depart, position du livreur
                        L.latLng(lat_client, lng_client), //Point d'arrivé, position du destinataire

                    ]
                }).addTo(map);
            }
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

        // function clicAutomatiquement(){
        //     const myVar = document.getElementById("clicAuto");
        //     myVar.click();
        //     myVar.addEventListener("click", function(){
        //         alert("je suis l'automatisme");
        //     })
        // }
    </script> -->
    <script type="text/javascript" src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
    <script type="text/javascript">
        $(document).ready(function() {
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
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                const accuracy = pos.coords.accuracy;
                const getFixedPosition = $(".getfixed");

                if (marker) {
                    map.removeLayer(marker);
                    map.removeLayer(circle);
                }

                marker = L.marker([lat, lng], {
                    title: "Votre Position actuelle",
                    // icon: customIcon
                }).bindPopup("<h3>Votre position</h3>").addTo(map);

                circle = L.circle([lat, lng], {
                    radius: accuracy
                }).addTo(map);

                if (!zoomed) {
                    zoomed = map.fitBounds(circle.getBounds());
                }

                map.setView([lat, lng]);
                $("#displayLong").val(lng);
                $("#displayLat").val(lat);
                $("#displayAccu").val(accuracy);

                const lng_client = $("#displayLongClient").val();
                const lat_client = $("#displayLatClient").val();
                const accuracy_client = $("#displayAccuClient").val();

                var justToday = new Date();
                var getjustToday = justToday.toLocaleString();

                if (lng_client != null && lat_client != null && accuracy_client != null) {
                    L.Routing.control({
                        waypoints: [
                            L.latLng(lat, lng), //position of the user
                            L.latLng(lat_client, lng_client) //arrival point
                        ],
                        createMarker: function(i, waypoint, n) {
                            if (i === 1) {
                                const marker = L.marker(waypoint.latLng, {
                                    draggable: true,
                                    bounceOnAdd: false,
                                    bounceOnAddOptions: {
                                        duration: 1000,
                                        height: 800,
                                        function() {
                                            (bindPopup("<h3>Lieu de livraison. Veuillez vous y rendre</h3>").openOn(map))
                                        }
                                    },
                                    icon: L.icon({
                                        iconUrl: './assets/img/emplacement.png',
                                        iconSize: [53, 95],
                                        iconAnchor: [22, 94],
                                        popupAnchor: [-3, -76],
                                        shadowUrl: './assets/global/img/marker-shadow.png',
                                        shadowSize: [68, 95],
                                        shadowAnchor: [22, 94]
                                    })
                                });
                                return marker;
                            }
                        }
                    }).addTo(map);
                }

            }


            function get(current_position) {
                $('.myPosition input[name="inputLat"]').val(current_position.coords.latitude);
                $('.myPosition input[name="inputLong"]').val(current_position.coords.longitude);
                $('.myPosition input[name="inputAccu"]').val(current_position.coords.accuracy);
            }

            function error(err) {
                if (err.code === 1) {
                    alert("activez la geolocalisation s'il vous plait");
                }
            }
        });
    </script>
    <!--Fin Script Javascript Position-->

</body>

</html>