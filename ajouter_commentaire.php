<?php

session_start();

require_once("BD.php");
require_once("checkToken.php");
require_once("verifier_achat.php");

if(!isset($_SESSION["client"])){
    header("Location: connexion.php");
    exit();
}

if(!isset($_POST["id_art"]) ||
   !isset($_POST["note"]) ||
   !isset($_POST["commentaire"]) ||
   !isset($_POST["token"])){
    exit();
}

if(isTokenNotValid($_POST["token"])){
    exit();
}

$bdd = getBD();

$id_client = $_SESSION["client"][0];
$id_art = $_POST["id_art"];
$note = $_POST["note"];
$commentaire = trim($_POST["commentaire"]);


/* Vérification de l'achat */

if(!aAchete($bdd, $id_client, $id_art)){
    echo "Vous devez avoir acheté ce produit.";
    exit();
}


/* Vérification de la note et du commentaire */

if(!in_array($note, array("1", "2", "3", "4", "5"), true)){
    echo "Note invalide";
    exit();
}

if($commentaire == ""){
    echo "Le commentaire est vide";
    exit();
}


/* Filtrage par IA */

$fichier = file_get_contents("poids.json");
$poids = json_decode($fichier, true);

$texte = strtolower($commentaire);
$texte = preg_replace("/[^a-zA-Z ]/", " ", $texte);
$mots = explode(" ", $texte);

$score = 0;

foreach($mots as $mot){

    if(isset($poids[$mot])){
        $score = $score + $poids[$mot];
    }

}

if($score < -0.2){

    echo "Commentaire offensant, publication impossible.";

    exit();

}


/* Enregistrement du commentaire */

$requete = $bdd->prepare(
    "INSERT INTO Commentaires
    (id_client, id_art, commentaire, note)
    VALUES (?, ?, ?, ?)"
);

$requete->execute(array(
    $id_client,
    $id_art,
    $commentaire,
    $note
));

header("Location: Articles/articles.php?id_art=" . $id_art);
exit();

?>