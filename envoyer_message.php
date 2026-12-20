<?php

session_start();

require_once("BD.php");
require_once("checkToken.php");


/* Vérifier que le client est connecté */

if(!isset($_SESSION["client"])){

    echo "ERREUR";
    exit();

}


/* Vérifier que le message et le token existent */

if(
    !isset($_POST["message"]) ||
    !isset($_POST["token"])
){

    echo "ERREUR";
    exit();

}


/* Vérifier le token */

if(isTokenNotValid($_POST["token"])){

    echo "ERREUR";
    exit();

}


$message = $_POST["message"];


/* Vérifier la taille du message */

if(
    $message == "" ||
    strlen($message) > 256
){

    echo "ERREUR";
    exit();

}


/* PETITE LISTE DE MOTS INTERDITS */

$motsInterdits = array(

    "fuck",
    "fucking",
    "nigga",
    "nigger",
    "bitch",
    "shut up"

);


$texteMinuscule = strtolower($message);


foreach($motsInterdits as $motInterdit){

    if(
        strpos(
            $texteMinuscule,
            $motInterdit
        ) !== false
    ){

        echo "OFFENSANT";
        exit();

    }

}


/* FILTRAGE AVEC poids.json */

$fichier = file_get_contents(
    __DIR__ . "/poids.json"
);

$poids = json_decode(
    $fichier,
    true
);


$texte = strtolower($message);

$texte = preg_replace(
    "/[^a-zA-Z ]/",
    " ",
    $texte
);

$mots = explode(
    " ",
    $texte
);


$score = 0;

$nbMotsConnus = 0;


foreach($mots as $mot){

    $mot = trim($mot);

    if($mot != ""){

        if(isset($poids[$mot])){

            $score =
                $score +
                $poids[$mot];

            $nbMotsConnus =
                $nbMotsConnus + 1;

        }

    }

}


/* BLOCAGE SI LE SCORE EST NEGATIF */

if(
    $nbMotsConnus > 0 &&
    $score < -0.2
){

    echo "OFFENSANT";
    exit();

}


/* ENREGISTREMENT DU MESSAGE */

$bdd = getBD();

$id_client =
    $_SESSION["client"][0];


/* Requête préparée */

$requete = $bdd->prepare(
    "INSERT INTO Messages
    (id_client, message, date_message)
    VALUES (?, ?, NOW())"
);

$requete->execute(
    array(
        $id_client,
        $message
    )
);


echo "OK";

?>