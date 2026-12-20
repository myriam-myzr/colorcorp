<?php

session_start();

require_once("BD.php");
require_once("checkToken.php");

if(!isset($_SESSION["client"])){
    header("Location: connexion.php");
    exit();
}

if(!isset($_POST["id_commentaire"]) ||
   !isset($_POST["id_art"]) ||
   !isset($_POST["token"])){
    exit();
}

if(isTokenNotValid($_POST["token"])){
    exit();
}

$bdd = getBD();

$id_client = $_SESSION["client"][0];
$id_commentaire = $_POST["id_commentaire"];
$id_art = $_POST["id_art"];


/* Vérifier si le client a déjà liké */

$requete = $bdd->prepare(
    "SELECT * FROM Likes
     WHERE id_client = ?
     AND id_commentaire = ?"
);

$requete->execute(array($id_client, $id_commentaire));

$like = $requete->fetch();


if(!$like){

    $requete = $bdd->prepare(
        "INSERT INTO Likes
         (id_client, id_commentaire)
         VALUES (?, ?)"
    );

    $requete->execute(array($id_client, $id_commentaire));

}
else{

    $requete = $bdd->prepare(
        "DELETE FROM Likes
         WHERE id_client = ?
         AND id_commentaire = ?"
    );

    $requete->execute(array($id_client, $id_commentaire));

}

header("Location: Articles/articles.php?id_art=" . (int)$id_art);
exit();

?>