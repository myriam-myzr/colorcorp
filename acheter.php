<?php

session_start();

require_once("BD.php");
require_once("stripe.php");
if ($stripe === null) {
    http_response_code(503);
    echo "Le paiement de démonstration est désactivé : configurez Stripe en mode test.";
    exit();
}


if(!isset($_SESSION["client"])){
    header("Location: connexion.php");
    exit();
}

if(!isset($_GET["session_id"]) ||
   !isset($_SESSION["paiement_stripe"])){
    header("Location: panier.php");
    exit();
}

$session_id = $_GET["session_id"];

if($session_id !== $_SESSION["paiement_stripe"]){
    echo "Paiement invalide";
    exit();
}


/* Verification du paiement */

$checkout_session = $stripe->checkout->sessions->retrieve($session_id);

if($checkout_session->payment_status != "paid"){
    echo "Le paiement n'a pas été effectué.";
    exit();
}


/* Verification du panier associe au paiement */

if(!isset($_SESSION["panier_stripe"]) ||
   count($_SESSION["panier_stripe"]) == 0){
    echo "Impossible de retrouver le panier associé au paiement.";
    exit();
}

$bdd = getBD();

$id_client = $_SESSION["client"][0];


/* Verification du client Stripe */

$requete = $bdd->prepare(
    "SELECT ID_STRIPE FROM client
     WHERE id_client = ?"
);

$requete->execute(array($id_client));

$client = $requete->fetch();

if(!$client || $checkout_session->customer != $client["ID_STRIPE"]){
    echo "Client invalide";
    exit();
}


/* Verification des reservations */

$reservations = array();

foreach($_SESSION["panier_stripe"] as $element){

    $id_art = $element[0];
    $quantite = $element[1];

    $requete = $bdd->prepare(
        "SELECT * FROM reservations
         WHERE id_client = ?
         AND id_art = ?
         AND quantite = ?
         AND statut = 'active'
         AND date_expiration > NOW()"
    );

    $requete->execute(array(
        $id_client,
        $id_art,
        $quantite
    ));

    $reservation = $requete->fetch();

    if(!$reservation){
        echo "Paiement reçu mais réservation expirée.";
        exit();
    }

    /* Ne pas utiliser deux fois la meme reservation */

    foreach($reservations as $ancienne){

        if($ancienne["id_reservation"] == $reservation["id_reservation"]){

            $reservation = $requete->fetch();

            if(!$reservation){
                echo "Réservation introuvable.";
                exit();
            }

        }

    }

    $reservations[] = $reservation;

}


/* Enregistrement de la commande */

foreach($reservations as $reservation){

    $requete = $bdd->prepare(
        "INSERT INTO commande
         (id_art, id_client, quantite, envoie)
         VALUES (?, ?, ?, 0)"
    );

    $requete->execute(array(
        $reservation["id_art"],
        $id_client,
        $reservation["quantite"]
    ));


    /* Validation de la reservation */

    $requete = $bdd->prepare(
        "UPDATE reservations
         SET statut = 'validee'
         WHERE id_reservation = ?"
    );

    $requete->execute(array(
        $reservation["id_reservation"]
    ));

}


/* Vider le panier */

unset($_SESSION["panier"]);
unset($_SESSION["paiement_stripe"]);
unset($_SESSION["panier_stripe"]);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta charset="UTF-8">

    <title>Paiement réussi</title>

    <link rel="stylesheet" href="styles/style.css">

</head>

<body class="page-confirmation">

    <main class="carte-confirmation">
    <h1>Paiement réussi !</h1>

    <p>Votre commande a bien été enregistrée.</p>

    <p>Merci pour votre achat chez ColorCorp.</p>

    <p>
        <a class="bouton-colorcorp" href="historique.php">Voir mes commandes</a>
    </p>

    <p>
        <a href="index.php">Retour à l'accueil</a>
    </p>

    </main>

</body>

</html>