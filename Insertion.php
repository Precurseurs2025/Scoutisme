<?php

include "connexion_bdd.php";

include "close.php";

if(isset ($_POST["Nom"]) && isset ($_POST["Email"]) && isset($_POST["Phone"]) && isset ($_POST["Message"])){

    $nom = $_POST["Nom"];
    $mail = $_POST["Email"];
    $phone = $_POST["Phone"];
    $sms = $_POST["Message"];


    $requete = mysqli_query($connexion, " insert into preoccupations(Nom, Email, Phone, Message) values ('$nom', '$mail', '$phone', '$sms')");
    
    if($requete){

        echo "votre préoccupation a été envoyé";

        header("Location: index.php");
    }
    
    else {
        echo "votre préoccupation n'a pas été envoyé";
    }

}



?>