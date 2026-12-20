<?php

session_start();

require_once("BD.php");
require_once("checkToken.php");

if(!isset($_SESSION["client"])){
    header("Location: connexion.php");
    exit();
}

if(!isset($_POST["question"]) ||
   !isset($_POST["id_art"]) ||
   !isset($_POST["token"])){
    exit();
}

if(isTokenNotValid($_POST["token"])){
    exit();
}

$bdd = getBD();

$id_client = $_SESSION["client"][0];
$id_art = (int)$_POST["id_art"];
$question = trim($_POST["question"]);

if($question == ""){
    echo "La question est vide";
    exit();
}


/* Filtrage par IA */

$fichier = file_get_contents("poids.json");
$poids = json_decode($fichier, true);

$texte = strtolower($question);
$texte = preg_replace("/[^a-zA-Z ]/", " ", $texte);
$mots = explode(" ", $texte);

$score = 0;

foreach($mots as $mot){

    if(isset($poids[$mot])){
        $score = $score + $poids[$mot];
    }

}

if($score < -0.2){
    echo "Question offensante, publication impossible.";
    exit();
}


/* Enregistrement de la question */

$requete = $bdd->prepare(
    "INSERT INTO Questions
     (id_client, id_art, question)
     VALUES (?, ?, ?)"
);

$requete->execute(array(
    $id_client,
    $id_art,
    $question
));

header("Location: Articles/articles.php?id_art=" . $id_art);
exit();

?>