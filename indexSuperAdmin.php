<?php
    session_start();
    if (!isset($_GET['msg'], $_SESSION['adminUser'])) {
        header("Location: 401.php");
    }

    require("functions/SuperDisplayData.php");
    $dataPoints = array();
    $i=0;
    do {
        array_push($dataPoints, array("x" => $i++, "y" => $donnee_WishlistSauvegarde['TotalInSauvegarde'], "indexLabel" => $donnee_WishlistSauvegarde['nom_article']));
    } while ($donnee_WishlistSauvegarde= $prepare_WishlistSauvegarde->fetch());


    $dataPoints_CrossHair = array(
        array("label"=> 1997, "y"=> 254722.1),
        array("label"=> 1998, "y"=> 292175.1),
        array("label"=> 1999, "y"=> 369565),
        array("label"=> 2000, "y"=> 284918.9),
        array("label"=> 2001, "y"=> 325574.7),
        array("label"=> 2002, "y"=> 254689.8),
        array("label"=> 2003, "y"=> 303909),
        array("label"=> 2004, "y"=> 335092.9),
        array("label"=> 2005, "y"=> 408128),
    );

    // $dataPoints = array(
    //     array("x" => 10, "y" => 41),
    //     array("x" => 20, "y" => 35, "indexLabel" => "Lowest"),
    //     array("x" => 30, "y" => 50),
    //     array("x" => 40, "y" => 45),
    //     array("x" => 50, "y" => 52),
    //     array("x" => 60, "y" => 68),
    //     array("x" => 70, "y" => 38),
    //     array("x" => 80, "y" => 71, "indexLabel" => "Highest"),
    //     array("x" => 90, "y" => 52),
    //     array("x" => 100, "y" => 60),
    //     array("x" => 110, "y" => 36),
    //     array("x" => 120, "y" => 49),
    //     array("x" => 130, "y" => 41)
    // );

    $dataPoints_circle = array(
        array("label" => "Non Inscrit", "y" => 7),
        array("label" => "Client Inscrit", "y" => $donnee_CountAdminSelect['nbInscrit']),
        array("label" => "Client Premium", "y" => $donnee_CountAdminPremium['nbPremium']),
    );
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Dashboard - SB Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="assets/css/stylesAdmin.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <script>
        window.onload = function() {

            var chart = new CanvasJS.Chart("chartContainer", {
                animationEnabled: true,
                exportEnabled: true,
                theme: "light1", // "light1", "light2", "dark1", "dark2"
                title: {
                    text: "Nombre d'articles retrouvé en liste de souhaits"
                },
                axisY: {
                    includeZero: true
                },
                data: [{
                    type: "column", //change type to bar, line, area, pie, etc
                    //indexLabel: "{y}", //Shows y value on all Data Points
                    indexLabelFontColor: "#5A5757",
                    indexLabelPlacement: "outside",
                    dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
                }]
            });
            chart.render();

            var chart_circle = new CanvasJS.Chart("chartContainer_circle", {
                animationEnabled: true,
                exportEnabled: true,
                title: {
                    text: "Pourcentage d'utilisateurs par privilèges"
                },
                subtitles: [{
                    text: "Non Inscrit, Inscrit, Premium"
                }],
                data: [{
                    type: "pie",
                    showInLegend: "true",
                    legendText: "{label}",
                    indexLabelFontSize: 16,
                    indexLabel: "{label} - #percent%",
                    yValueFormatString: "฿#,##0",
                    dataPoints: <?php echo json_encode($dataPoints_circle, JSON_NUMERIC_CHECK); ?>
                }]
            });
            chart_circle.render();

            var chart_CrossHair = new CanvasJS.Chart("chartContainer_CrossHair", {
                animationEnabled: true,
                //theme: "light2",
                title:{
                    text: "Nombre de visiteurs"
                },
                axisX:{
                    crosshair: {
                        enabled: true,
                        snapToDataPoint: true
                    }
                },
                axisY:{
                    title: "in Metric Tons",
                    includeZero: true,
                    crosshair: {
                        enabled: true,
                        snapToDataPoint: true
                    }
                },
                toolTip:{
                    enabled: false
                },
                data: [{
                    type: "area",
                    dataPoints: <?php echo json_encode($dataPoints_CrossHair, JSON_NUMERIC_CHECK); ?>
                }]
            });
            chart_CrossHair.render();

        }
    </script>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="index.html">Dashbord PromoAchat</a>

        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>

        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li><a class="dropdown-item" href="#!">Se deconnecter</a></li>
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
                        <a class="nav-link" href="indexSuperAdmin?msg">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Tableau de bord
                        </a>
                        <!--Fin Demarrez-->

                        <!--Interface Utilisateur-->
                        <div class="sb-sidenav-menu-heading">Section Utilisateur</div>

                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                            <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                            Interface Article
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="layoutStaticSuperAdmin.php?msg">Article Ajouté sur page principal</a>
                                <a class="nav-link" href="layout-sidenav-lightSuperAdmin.php">Publication ajouté sur Network PromoAchat</a>
                            </nav>
                        </div>

                        <!--Fin Interface Utilisateur-->
                            <!--Interface Management Administrateur-->
                            <!-- <div class="sb-sidenav-menu-heading">Section Management</div> -->
                            <!-- <a class="nav-link" href="charts.html">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Charts
                            </a> -->
                            <!-- <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                Management Utilisateur
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a> -->
                            <!-- <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">
                                        Authentication
                                    </a>
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseError" aria-expanded="false" aria-controls="pagesCollapseError">
                                        Error
                                    </a>
                                </nav>
                            </div> -->
                        <!--FIN Interface Management Administrateur-->
                    </div>

                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    Secret SuperAdmin
                </div>
            </nav>
        </div>
        <!--Fin Nav Gauche Content-->

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Dashboard SuperAdministrateur</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Page principale SuperAdmin</li>
                    </ol>

                    <!-- <div class="row">
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-primary text-white mb-4">
                                <div class="card-body">Primary Card</div>
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    <a class="small text-white stretched-link" href="#">View Details</a>
                                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-warning text-white mb-4">
                                <div class="card-body">Warning Card</div>
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    <a class="small text-white stretched-link" href="#">View Details</a>
                                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-success text-white mb-4">
                                <div class="card-body">Success Card</div>
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    <a class="small text-white stretched-link" href="#">View Details</a>
                                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-danger text-white mb-4">
                                <div class="card-body">Danger Card</div>
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    <a class="small text-white stretched-link" href="#">View Details</a>
                                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                </div>
                            </div>
                        </div>
                    </div> -->

                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fas fa-chart-area me-1"></i>
                                    Chartes Utilisateurs
                                </div>
                                <div class="card-body">
                                    <!-- <canvas id="myAreaChart" width="100%" height="40"></canvas> -->
                                    <div id="chartContainer_circle" style="height: 370px; width: 100%;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fas fa-chart-bar me-1"></i>
                                    Chartes Liste de souhaits
                                </div>
                                <div class="card-body">
                                    <!-- <canvas id="myBarChart" width="100%" height="40"></canvas> -->
                                    <div id="chartContainer" style="height: 370px; width: 100%;"></div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fas fa-chart-area me-1"></i>
                                    Chartes Utilisateurs
                                </div>

                                <div class="card-body">
                                    <div id="chartContainer_CrossHair" style="height: 370px; width: 100%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table me-1"></i>
                            Liste des utilisateurs
                        </div>
                        <div class="card-body">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Prenom</th>
                                        <th>Login</th>
                                        <th>Phone</th>
                                        <th>Type d'utilisateur</th>
                                        <th>Niveau</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Prenom</th>
                                        <th>Login</th>
                                        <th>Phone</th>
                                        <th>Type d'utilisateur</th>
                                        <th>Niveau</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    <?php do { ?>
                                        <tr>
                                            <td><?php echo $donnee_AdminPremiumSelect['nom_premium'] ?></td>
                                            <td><?php echo $donnee_AdminPremiumSelect['prenom_premium'] ?></td>
                                            <td><?php echo $donnee_AdminPremiumSelect['login_premium'] ?></td>
                                            <td><?php echo $donnee_AdminPremiumSelect['phone_premium'] ?></td>
                                            <td>Premium</td>
                                            <td><?php echo $donnee_AdminPremiumSelect['type_niveau'] ?></td>
                                        </tr>
                                    <?php } while ($donnee_AdminPremiumSelect = $prepare_AdminPremiumSelect->fetch()) ?>
                                    <?php do { ?>
                                        <tr>
                                            <td><?php echo $donnee_AdminSelect['nom_inscrit'] ?></td>
                                            <td><?php echo $donnee_AdminSelect['prenom_inscrit'] ?></td>
                                            <td><?php echo $donnee_AdminSelect['login_inscrit'] ?></td>
                                            <td><?php echo $donnee_AdminSelect['phone_inscrit'] ?></td>
                                            <td>Standard</td>
                                            <td>Aucun Niveau</td>
                                        </tr>
                                    <?php } while ($donnee_AdminSelect = $prepare_AdminSelect->fetch()) ?>
                                    <?php do { ?>
                                        <tr>
                                            <td><?php echo $donnee_OnlyAdministrator['nom_admin'] ?></td>
                                            <td><?php echo $donnee_OnlyAdministrator['prenom_admin'] ?></td>
                                            <td><?php echo $donnee_OnlyAdministrator['login_admin'] ?></td>
                                            <td><?php echo $donnee_OnlyAdministrator['phone_admin'] ?></td>
                                            <td>Administrateur</td>
                                            <td>Aucun Niveau</td>
                                        </tr>
                                    <?php } while ($donnee_OnlyAdministrator = $prepare_OnlyAdministrator->fetch()) ?>
                                    <?php do { ?>
                                        <tr>
                                            <td><?php echo $donnee_OnlyLivreur['nom_livreur'] ?></td>
                                            <td><?php echo $donnee_OnlyLivreur['prenom_livreur'] ?></td>
                                            <td><?php echo $donnee_OnlyLivreur['login_livreur'] ?></td>
                                            <td><?php echo $donnee_OnlyLivreur['phone_livreur'] ?></td>
                                            <td>Livreur</td>
                                            <td>Aucun Niveau</td>
                                        </tr>
                                    <?php } while ($donnee_OnlyLivreur = $prepare_OnlyLivreur->fetch()) ?>



                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </main>
            <footer class="py-4 bg-light mt-auto">
                <?php
                function getIp()
                {
                    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
                        $ip = $_SERVER['HTTP_CLIENT_IP'];
                    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
                    } else {
                        $ip = $_SERVER['REMOTE_ADDR'];
                    }
                    return $ip;
                }
                $adress_ip = getIp();
                echo 'L adresse IP de l utilisateur est : ' . getIp();
                ?>
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Your Website 2023</div>
                        <div>
                            <a href="#">Privacy Policy</a>
                            &middot;
                            <a href="#">Terms &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="assets/js/scriptsAdmin.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/js/demo/chart-area-demo.js"></script>
    <script src="assets/js/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="assets/js/datatables-simple-demo.js"></script>
</body>

</html>