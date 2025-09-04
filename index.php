<?php

include 'header.php'; 

?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>GROUPE COFE-CESA</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
    </head>

    <body id="page-top">

        <!----------------------------------------ENTETE--------------------------------------->

        <header class="masthead">

            <div class="masthead-subheading">BIENVENUE SUR LA PLATEFORME DU GROUPE SAINT JEAN-BAPTISTE <p>D'ADJOUFFOU</p></div>
            <!--<div style="font-size: 20px; margin-bottom: 20px;"><marquee behavior="scroll" bgcolor="purple">CHOISIR CESA ABIDJAN, C'EST S'OUVRIR LES PORTES DE LA REUSSITE</marquee></div>-->
            <a class="btn btn-primary btn-xl text-uppercase" href="#Activites">Voir Plus</a>


        </header>

        <!----------------------------------------FIN ENTETE--------------------------------------->

      
        <!----------------------------------------ACTIVITES--------------------------------------->

        <section class="page-section" id="Activites">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase" id="Activites">ACTIVITES</h2>
                </div>

                <div class="row text-center">
                    <div class="col-md-4">
                        <span class="fa-stack fa-4x">
                            <a href="Activités.php"><img src="IMG/LOGO/TT.jpg" width="90%" alt=""></a>
                        </span>

                        <h2 class="my-3">TOME-TAH 2025</h2>
                        <p style="color : purple">TOUTE LA MAITRISE</p>
                        <h5>Du 03 au 05 octobre 2025 <h5>à Adiaké</h5></h5>

                    </div>

                </div>
            </div>
        </section>

        <!----------------------------------------FIN ACTIVITES--------------------------------------->


    <!----------------------------------------------IMAGES ET VIDEOS ------------------------------------>

        <section class="page-section bg-light" id="portfolio">
            <div class="container">

            <div class="text-center">
                    <h2 class="section-heading text-uppercase" id="evenement">événements</h2>
            </div>
    
                <div class="row">
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <!-- Portfolio item 1-->
                        <div class="portfolio-item">
                            <a href="">
                                <video width="350" height="250" controls>
                                    <source src="assets/img/VD/2.mp4" type="video/mp4">
                                </video>                            
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">Formation en Photoshop</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <!-- Portfolio item 2-->
                        <div class="portfolio-item">
                            <a href="">
                                <img width="415px;" height="550px;" src="IMG/YEYAYE-SOUAN/YS1.jpg" alt="..." />
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">YEYAYE SOUAN 2024</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <!-- Portfolio item 3-->
                        <div class="portfolio-item">
                            <a href="">
                                <img width="415px;" height="280px;" src="IMG/INVESTITURE/INV1.jpg" alt="..." />
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">INVESTITURE 2024</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 mb-4 mb-sm-0">
                        <!-- Portfolio item 5-->
                        <div class="portfolio-item">
                            <a href="">
                                <img width="415px;" height="350px;" src="IMG/TOME-TAH/TOME1.jpg" alt="..." />
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">TOME TAH 2024</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <!-- Portfolio item 1-->
                        <div class="portfolio-item">
                            <a href="">
                                <video width="350" height="250" controls>
                                    <source src="assets/img/VD/assinie.mp4" type="video/mp4">
                                </video>                            
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">Sortie Détente à Assinie</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <!-- Portfolio item 6-->
                        <div class="portfolio-item">
                            <a href="">
                                <img width="350px;" height="258px;" src="assets/img/PEE/téléchargement3.jpg" alt="..." />
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">Inauguration des locaux de CESA</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-------------------------------------------------Contact------------------------------------>
        <!--<section class="page-section" id="contact">
            <div class="container">

            </div>
        </section>-->

        <?php

        include 'Footer.php'; 

        ?>
       
        <!-- Portfolio item 6 modal popup-->
        
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>

        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
    </body>
</html>