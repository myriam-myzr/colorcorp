<?php

session_start();

require_once("BD.php");
require_once("checkToken.php");

$bdd = getBD();


/* Vérification des champs */

if(
    !isset($_POST["mail"]) ||
    !isset($_POST["mdp"]) ||
    !isset($_POST["token"])
){

    echo "ERREUR";
    exit();

}


/* Vérification du token */

if(isTokenNotValid($_POST["token"])){

    echo "ERREUR";
    exit();

}


$mail = $_POST["mail"];

$mdp = $_POST["mdp"];


/* Recherche du client avec une requête préparée */

$requete = $bdd->prepare(
    "SELECT * FROM client
     WHERE mail = ?"
);

$requete->execute(
    array($mail)
);

$client = $requete->fetch();


/* Vérification du mot de passe */

if(
    $client &&
    password_verify(
        $mdp,
        $client["mdp"]
    )
){

    $_SESSION["client"] = array(

        $client["id_client"],
        $client["nom"],
        $client["prenom"],
        $client["adresse"],
        $client["numero"],
        $client["mail"],
        $client["ID_STRIPE"]

    );

    echo "OK";

}
else{

    echo "ERREUR";

}

?>