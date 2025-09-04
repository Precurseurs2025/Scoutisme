<?php

include "connexion_bdd.php";

include "close.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (empty ($_POST['Matricule']) || empty($_POST['Nom']) || empty($_POST['Prenoms']) || empty($_POST['Contact']) || empty($_POST['Fonction']) || empty($_POST['Choix'])) {
        echo "Veuillez remplir tous les champs.";
        exit;
    }

    $matricule = $_POST['Matricule'];
    $nom = $_POST['Nom'];
    $prenom = $_POST['Prenom'];
    $contact = $_POST['Contact'];
    $fonction = $_POST['Fonction'];
    $choix = $_POST['Choix'];


    if(isset ($_POST["Matricule"]) && isset ($_POST["Nom"]) && isset($_POST["Prenoms"]) && isset ($_POST["Contact"]) &&  isset($_POST["Fonction"]) && isset ($_POST["Choix"])){

        $matricule = $_POST["Matricule"];
        $nom = $_POST["Nom"];
        $prenom = $_POST["Prenoms"];
        $contact = $_POST["Contact"];
        $fonction = $_POST["Fonction"];
        $choix = $_POST["Choix"];



        $requete = mysqli_query($connexion, " insert into tometah(Matricule, Nom, Prenoms, Contact, Fonction, Choix) values ('$matricule', '$nom', '$prenom', '$contact', '$fonction', '$choix')");
        
        if($requete){

            header("Location: Confirmation.php");
        }
        
        else {
            echo "l'inscription n'a pas été effectué";
        }

    }

}

?>