<?php

$serveur = "localhost";
$pass = "";
$username = "root";
$db = "scoutisme";

$connexion = mysqli_connect($serveur, $username, $pass, $db);

if($connexion){

} else {

    die(mysqli_connect_error()); 
}

?>