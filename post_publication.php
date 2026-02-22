<?php
    include("functions/displayData.php");
    include("functions/postPub.php");
    include("functions/displayAmi.php")

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" integrity="sha384-1q8mTJOASx8j1Au+a5WDVnPi2lkFfwwEAa8hDDdjZlpLegxhjVME1fgjWPGmkzs7" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/publication.css">
    <title>Document</title>
</head>

<body>

    <div class="container bootdey">
        <div class="content-page">
            <!-- <div class="profile-banner" style="background:url(./assets/img/coverPremium/<?php echo $donnee_premium['couverture_picture'] ?>) center;"> -->
            <div class="profile-banner">
                <div class="col-sm-3 avatar-container">
                    <img height="227" width="250" src="./assets/img/ppPremium/pp_<?php echo $donnee_premium['profile_picture'] ?>" class="img-circle profile-avatar" alt="User avatar">
                </div>
                <!-- <div class="col-sm-12 profile-actions text-right">
                    <button type="button" class="btn btn-success btn-sm"><i class="fa fa-check"></i> Friends</button>
                    <button type="button" class="btn btn-primary btn-sm"><i class="fa fa-envelope"></i> Send Message</button>
                </div> -->
            </div>
            <div class="content">

                <div class="row">
                    <div class="col-sm-3">
                        <!-- Begin user profile -->
                        <div class="text-center user-profile-2" style="margin-top:120px">
                            <ul class="list-group">
                                <li class="list-group-item">
                                    <h4><b><?php echo $donnee_premium['nom_premium'] . ' ' . $donnee_premium['prenom_premium'] ?></b></h4>
                                    <h5><?php echo 'Premium '. $donnee_premium['type_niveau'] ?></h5>
                                </li>
                                <li class="list-group-item">
                                    <span class="badge"><?php echo $donnee_nbami['nbTotalAmi']; ?></span>
                                    Followers(s)
                                </li>
                                <li class="list-group-item">
                                    <span class="badge"><?php echo $donnee_nbfollowing['nbTotalfollowing']; ?></span>
                                    Following
                                </li>
                                <!-- <li class="list-group-item">
                                    <span class="badge">1,245</span>
                                    Nombre total de post
                                </li> -->
                            </ul>

                            <!-- User button -->
                            <!-- <div class="user-button">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <button type="button" class="btn btn-primary btn-sm btn-block"><i class="fa fa-envelope"></i> Send Message</button>
                                    </div>
                                    <div class="col-lg-6">
                                        <button type="button" class="btn btn-default btn-sm btn-block"><i class="fa fa-user"></i> Add as friend</button>
                                    </div>
                                </div>
                            </div> -->
                            <!-- End div .user-button -->
                        </div><!-- End div .box-info -->
                        <!-- Begin user profile -->
                    </div><!-- End div .col-sm-4 -->

                    <div class="col-sm-9">
                        <div class="widget widget-tabbed">
                            <!-- Nav tab -->
                            <ul class="nav nav-tabs nav-justified">
                                <li class="active"><a href="#my-timeline" data-toggle="tab"><i class="fa fa-pencil"></i> Poster une publication</a></li>
                                <!-- <li><a href="#about" data-toggle="tab"><i class="fa fa-user"></i> About</a></li> -->
                                <!-- <li><a href="#user-activities" data-toggle="tab"><i class="fa fa-laptop"></i> Activities</a></li> -->
                                <!-- <li><a href="#mymessage" data-toggle="tab"><i class="fa fa-envelope"></i> Message</a></li> -->
                            </ul>
                            <!-- End nav tab -->

                            <!-- Tab panes -->
                            <div class="tab-content">


                                <!-- Tab timeline -->
                                <form method='post' class="tab-pane animated active fadeInRight" id="my-timeline" enctype="multipart/form-data">
                                    <div class="user-profile-content">

                                        <!-- Begin timeline -->
                                        <div class="the-timeline">
                                            
                                                <textarea name="description" class="form-control" style="height: 170px;margin-bottom:10px;" placeholder="Postez votre produit à vendre / Poster votre demande de produit à acheter / Associez une video ou photo à votre besoin..."></textarea>
                                                <!-- <input type="number" class="form-control" > -->
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <!-- <a class="btn btn-sm btn-default"><i class="fa fa-camera"></i> ou <i class="fa fa-video-camera"></i></a> <br> -->
                                                        <label for="file_postPub">"Choisir Image ou Video à Publier"</label>
                                                        <input type="file" name="fil_postPub">
                                                    </div>
                                                    <div class="col-sm-6 text-right"><button type="submit" name="submitPostPub" class="btn btn-primary">Post</button></div>
                                                </div>
                                          
                                            <br><br>
                                            <!-- <ul>
                                                <li>
                                                    <div class="the-date">
                                                        <span>01</span>
                                                        <small>Feb</small>
                                                    </div>
                                                    <h4>Lorem ipsum dolor!</h4>
                                                    <p>
                                                        Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.
                                                    </p>
                                                </li>
                                                <li>
                                                    <div class="the-date">
                                                        <span>31</span>
                                                        <small>Jan</small>
                                                    </div>
                                                    <h4>Yohoo! you can put video here</h4>
                                                    <div class="videoWrapper">
                                                        <iframe src="//player.vimeo.com/video/85847275?title=0&amp;byline=0&amp;portrait=0"></iframe>
                                                    </div>
                                                    <p>
                                                        Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.
                                                    </p>
                                                </li>
                                                <li>
                                                    <div class="the-date">
                                                        <span>25</span>
                                                        <small>Jan</small>
                                                    </div>
                                                    <h4>You also can put Soundcloud iframe here</h4>
                                                    <iframe src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/tracks/132890481&amp;color=ff9900&amp;auto_play=false&amp;hide_related=false&amp;show_artwork=true"></iframe>
                                                    <p>
                                                        Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.
                                                    </p>
                                                </li>
                                                <li class="the-year">
                                                    <p>2013</p>
                                                </li>
                                                <li>
                                                    <div class="the-date">
                                                        <span>20</span>
                                                        <small>Dec</small>
                                                    </div>
                                                    <p>
                                                        Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.
                                                    </p>
                                                </li>
                                                <li>
                                                    <div class="the-date">
                                                        <span>27</span>
                                                        <small>Nov</small>
                                                    </div>
                                                    <p>
                                                        Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.
                                                    </p>
                                                </li>
                                            </ul> -->
                                        </div><!-- End div .the-timeline -->
                                        <!-- End timeline -->
                                    </div><!-- End div .user-profile-content -->
                                </form><!-- End div .tab-pane -->
                                <!-- End Tab timeline -->

                                
                                <!-- End Tab user messages -->
                            </div><!-- End div .tab-content -->
                        </div><!-- End div .box-info -->
                    </div>
                </div>
            </div>
        </div>
    </div>


<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js" integrity="sha384-0mSbJDEHialfmuBBQP6A4Qrprq5OVfW37PRR3j5ELqxss1yVqOtnepnHVP9aJ7xS" crossorigin="anonymous"></script>
<script>
    function declench(){
        
    }
</script>
</body>

</html>