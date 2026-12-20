<?php

session_start();

require_once("BD.php");
require_once("checkToken.php");


/* Vérifier que le client est connecté */

if(!isset($_SESSION["client"])){

    header("Location: index.php");
    exit();

}


/* Vérifier que les données existent */

if(
    !isset($_POST["id_art"]) ||
    !isset($_POST["quantite"]) ||
    !isset($_POST["token"])
){

    header("Location: index.php");
    exit();

}


/* Vérifier le token */

if(isTokenNotValid($_POST["token"])){

    header("Location: index.php");
    exit();

}


$bdd = getBD();

nettoyerReservations($bdd);


$id_art = $_POST["id_art"];
$quantite = $_POST["quantite"];
$id_client = $_SESSION["client"][0];


/* Vérifier la quantité */

if($quantite <= 0){

    header("Location: index.php");
    exit();

}


/* Réserver le stock */

$requete_stock = $bdd->prepare(
    "UPDATE Articles
     SET quantite = quantite - ?
     WHERE id_art = ?
     AND quantite >= ?"
);

$requete_stock->execute(
    array(
        $quantite,
        $id_art,
        $quantite
    )
);


/* Si le stock était suffisant */

if($requete_stock->rowCount() > 0){


    /* Créer la réservation */

    $requete_reservation = $bdd->prepare(
        "INSERT INTO reservations
        (id_client, id_art, quantite, date_reservation, date_expiration, statut)
        VALUES
        (?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 5 MINUTE), 'active')"
    );

    $requete_reservation->execute(
        array(
            $id_client,
            $id_art,
            $quantite
        )
    );


    /* Ajouter au panier */

    if(!isset($_SESSION["panier"])){

        $_SESSION["panier"] = array(
            array($id_art, $quantite)
        );

    }
    else{

        array_push(
            $_SESSION["panier"],
            array($id_art, $quantite)
        );

    }

}


header("Location: index.php");
exit();

?>