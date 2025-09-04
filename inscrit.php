<?php

include 'headeract.php';

?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="css1/bootstrap-4.0.0-dist/css/bootstrap.min.css">
        <link href="../../https://fonts.googleapis.com/css?family=Adamina" rel="stylesheet" type="text/css">
        <link rel="stylesheet" href="css1/ionicons-2.0.1/css/ionicons.min.css">

        <link rel="stylesheet" type="text/css" href="css1/enregistrement.css">


        <title>LES PRECURSEURS</title>

    </head>
    <body>

        <div class="container-fluid" style="margin-top: 80px;">

            <div class="row">

                <div class="col-md-6">
                   <!-- <div class="card">-->

                        <form class="form-horizontal" action="InsertionF.php" method="post">
                            <div class="card-body">

                                <h4 class="card-title" style="font-size: 35px; font-weight: bold; margin-top: 20px; margin-bottom: 15px; color: white;">FICHE D'INSCRIPTION AU TOME TAH 2025</h4>

                                <!--<div class="form-group row">
                                    <label class="col-md-3 m-t-15" style="font-size: 24px; font-weight: bold; text-align: right; margin-bottom: 50px;">Vous êtes : </label>
                                    <div class="col-md-9">
                                        <select class="select2 form-control custom-select" name="Fonctions" style="width: 100%; height:35px;">
                                            <option style="font-size: 20px; font-weight: bold;"></option>
                                                <option value="AGENT">Agent</option>
                                                <option value="INFORMATICIEN(NE)">Informaticien(ne)</option>
                                                <option value="REDACTEUR/(RICE)">Redacteur/(rice)</option>
                                                <option value="AUTRES">Autres</option>
                                        </select>
                                    </div>
                                </div>-->

                                <div class="form-group row">
                                    <label for="fname" class="col-sm-3 text-right control-label col-form-label" style="font-size: 25px; font-weight: bold;">Matricule</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="fname" name="Matricule" placeholder="Entrer Votre Matricule...................." required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="fname" class="col-sm-3 text-right control-label col-form-label" style="font-size: 25px; font-weight: bold;">Nom</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="fname" name="Nom" placeholder="Entrer Votre Nom...................." required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="lname" class="col-sm-3 text-right control-label col-form-label" style="font-size: 25px; font-weight: bold;">Prénoms</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="lname" name="Prenoms" placeholder="Entrer les prénoms...................." required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="lname" class="col-sm-3 text-right control-label col-form-label" style="font-size: 25px; font-weight: bold;">Numéro de téléphone</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="lname" name="Contact" placeholder="Entrer le numéro de téléphone...................." required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="lname" class="col-sm-3 text-right control-label col-form-label" style="font-size: 25px; font-weight: bold;">Fonction actuelle</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="lname" name="Fonction" placeholder="Entrer votre poste actuel dans ce groupe...................." required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 m-t-15" style="font-size: 24px; font-weight: bold; text-align: right; margin-bottom: 50px;">Veux-tu un polo ? </label>
                                    <div class="col-md-9">
                                        <select class="select2 form-control custom-select" name="Choix" style="width: 100%; height:35px;" required>
                                            <option style="font-size: 20px; font-weight: bold;"></option>
                                            <option value="OUI">OUI</option>
                                            <option value="NON">NON</option>

                                        </select>
                                    </div>
                                </div>

                                 <!-- <div class="form-group row">
                                    <label class="col-md-3 m-t-15" style="font-size: 25px; font-weight: bold; text-align: right; margin-bottom: 50px;">Civilité</label>
                                    <div class="col-md-9">
                                        <select class="select2 form-control custom-select" name="Civilités" style="width: 100%; height:35px;">
                                            <option style="font-size: 20px; font-weight: bold;">Vous êtes : </option>
                                                <option value="M">Monsieur</option>
                                                <option value="Mlle">Madémoiselle</option>
                                                <option value="Mme">Madame</option>
                                        </select>
                                    </div>
                                </div>

                                   <div class="form-group row">
                                    <label for="lname" class="col-sm-3 text-right control-label col-form-label" style="font-size: 25px; font-weight: bold;">Résidence</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="lname" name="Résidences" placeholder="où résidez-vous.....................">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="lname" class="col-sm-3 text-right control-label col-form-label" style="font-size: 25px; font-weight: bold;">Date de Naissance</label>
                                    <div class="col-sm-9">
                                        <input type="date" class="form-control" id="lname" name="Dates" placeholder="Entrer votre date de naissance (EX: aa-mm-jj) .......................">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="lname" class="col-sm-3 text-right control-label col-form-label" style="font-size: 25px; font-weight: bold;">Lieu de Naissance</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="lname" name="Lieux" placeholder="Entrer votre lieu de naissance.....................">
                                    </div>
                                </div> -->
                                <button type="button" class="btn btn-info" name="Retour" value="Valider" style="height: 50%;"> <a  href="index.php" style="color: white; text-decoration: none; background: none;">RETOUR</a></button>

                                <button type="submit" class="btn btn-dark" name="Enregistrer" value="Valider" style="height: 50%; margin-left:50px;">ENREGISTRER</button>


                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </body>

    <!--*******************************script js **************************-->

    <script type="text/javascript" src="../css/css1/jquery/dist/jquery.min.js"></script>
    <script type="text/javascript" src="../js/function.js"></script>


</html>