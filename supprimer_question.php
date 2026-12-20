<?php

session_start();

require_once("BD.php");
require_once("checkToken.php");

if(!isset($_SESSION["client"])){
    header("Location: connexion.php");
    exit();
}

if(!isset($_POST["id_question"]) ||
   !isset($_POST["id_art"]) ||
   !isset($_POST["token"])){
    exit();
}

if(isTokenNotValid($_POST["token"])){
    exit();
}

$bdd = getBD();

$id_client = $_SESSION["client"][0];
$id_question = (int)$_POST["id_question"];
$id_art = (int)$_POST["id_art"];

$requete = $bdd->prepare(
    "UPDATE Questions
     SET question = 'Message supprimé'
     WHERE id_question = ?
     AND id_client = ?
     AND id_art = ?"
);

$requete->execute(array(
    $id_question,
    $id_client,
    $id_art
));

header("Location: Articles/articles.php?id_art=" . $id_art);
exit();

?>