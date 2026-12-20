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
$id_commentaire = (int)$_POST["id_commentaire"];
$id_art = (int)$_POST["id_art"];

$requete = $bdd->prepare(
    "SELECT * FROM Commentaires
     WHERE id_commentaire = ?
     AND id_client = ?
     AND id_art = ?"
);

$requete->execute(array(
    $id_commentaire,
    $id_client,
    $id_art
));

$commentaire = $requete->fetch();

if($commentaire){

    $requete = $bdd->prepare(
        "DELETE FROM Likes
         WHERE id_commentaire = ?"
    );

    $requete->execute(array($id_commentaire));

    $requete = $bdd->prepare(
        "DELETE FROM Commentaires
         WHERE id_commentaire = ?
         AND id_client = ?"
    );

    $requete->execute(array(
        $id_commentaire,
        $id_client
    ));

}

header("Location: Articles/articles.php?id_art=" . $id_art);
exit();

?>
