<?php

session_start();

require_once("BD.php");
require_once("checkToken.php");

if(!isset($_SESSION["client"])){
    header("Location: connexion.php");
    exit();
}

if(!isset($_POST["id_question"]) ||
   !isset($_POST["reponse"]) ||
   !isset($_POST["token"])){
    exit();
}

if(isTokenNotValid($_POST["token"])){
    exit();
}

$bdd = getBD();

$id_client = $_SESSION["client"][0];
$id_question = (int)$_POST["id_question"];
$reponse = trim($_POST["reponse"]);

$id_reponse_parent = NULL;

if(isset($_POST["id_reponse_parent"])){

    $id_reponse_parent = (int)$_POST["id_reponse_parent"];

}

if($reponse == ""){
    echo "La réponse est vide";
    exit();
}


/* Vérifier que la question existe */

$requete = $bdd->prepare(
    "SELECT * FROM Questions
     WHERE id_question = ?"
);

$requete->execute(array($id_question));

$question = $requete->fetch();

if(!$question){
    exit();
}

$id_art = $question["id_art"];


/* Vérifier la réponse parent */

if($id_reponse_parent != NULL){

    $requete = $bdd->prepare(
        "SELECT * FROM Reponses
         WHERE id_reponse = ?
         AND id_question = ?"
    );

    $requete->execute(array(
        $id_reponse_parent,
        $id_question
    ));

    if(!$requete->fetch()){
        exit();
    }

}


/* Filtrage par IA */

$fichier = file_get_contents("poids.json");
$poids = json_decode($fichier, true);

$texte = strtolower($reponse);
$texte = preg_replace("/[^a-zA-Z ]/", " ", $texte);
$mots = explode(" ", $texte);

$score = 0;

foreach($mots as $mot){

    if(isset($poids[$mot])){
        $score = $score + $poids[$mot];
    }

}

if($score < -0.2){

    echo "Réponse offensante, publication impossible.";
    exit();

}


/* Enregistrer la réponse */

$requete = $bdd->prepare(
    "INSERT INTO Reponses
     (id_question, id_client, id_reponse_parent, reponse)
     VALUES (?, ?, ?, ?)"
);

$requete->execute(array(
    $id_question,
    $id_client,
    $id_reponse_parent,
    $reponse
));

header("Location: Articles/articles.php?id_art=" . $id_art);
exit();

?>