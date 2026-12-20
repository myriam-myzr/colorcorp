<?php

session_start();

require_once("BD.php");
require_once("checkToken.php");
require_once("stripe.php");
if ($stripe === null) {
    http_response_code(503);
    echo "Le paiement de démonstration est désactivé : configurez Stripe en mode test.";
    exit();
}


if($_SERVER["REQUEST_METHOD"] != "POST"){
    exit();
}

if(!isset($_SESSION["client"])){
    header("Location: connexion.php");
    exit();
}

if(!isset($_POST["token"])){
    exit();
}

if(isTokenNotValid($_POST["token"])){
    exit();
}

if(!isset($_SESSION["panier"]) ||
   count($_SESSION["panier"]) == 0){
    header("Location: panier.php");
    exit();
}

$bdd = getBD();

$id_client = $_SESSION["client"][0];


/* Recuperer le client Stripe */

$requete = $bdd->prepare(
    "SELECT ID_STRIPE FROM client
     WHERE id_client = ?"
);

$requete->execute(array($id_client));

$client = $requete->fetch();

if(!$client || $client["ID_STRIPE"] == ""){
    echo "Ce client ne possède pas de compte Stripe.";
    exit();
}


/* Recuperer les produits du panier */

$produits = array();

foreach($_SESSION["panier"] as $element){

    $id_art = $element[0];
    $quantite = $element[1];

    $requete = $bdd->prepare(
        "SELECT ID_STRIPE FROM articles
         WHERE id_art = ?"
    );

    $requete->execute(array($id_art));

    $article = $requete->fetch();

    if(!$article || $article["ID_STRIPE"] == ""){
        echo "Produit non disponible sur Stripe.";
        exit();
    }

    $produits[] = array(
        "price" => $article["ID_STRIPE"],
        "quantity" => $quantite
    );

}


/* Creation du paiement Stripe */

$checkout_session = $stripe->checkout->sessions->create([

    "customer" => $client["ID_STRIPE"],

    "success_url" => rtrim(getenv("COLORCORP_BASE_URL") ?: "http://localhost/taghnakt", "/") . "/acheter.php?session_id={CHECKOUT_SESSION_ID}",

    "cancel_url" => rtrim(getenv("COLORCORP_BASE_URL") ?: "http://localhost/taghnakt", "/") . "/panier.php",

    "mode" => "payment",

    "automatic_tax" => ["enabled" => false],

    "line_items" => $produits

]);


/* Conservation du paiement et du panier */

$_SESSION["paiement_stripe"] = $checkout_session->id;

$_SESSION["panier_stripe"] = $_SESSION["panier"];


/* Redirection vers Stripe */

header("HTTP/1.1 303 See Other");
header("Location: " . $checkout_session->url);

exit();

?>