<?php


session_start();

require_once("BD.php");
require_once("checkToken.php");
require_once("stripe.php");

$bdd = getBD();


/* Vérification des champs */

if(
    !isset($_POST["n"]) ||
    !isset($_POST["p"]) ||
    !isset($_POST["adr"]) ||
    !isset($_POST["num"]) ||
    !isset($_POST["mail"]) ||
    !isset($_POST["mdp1"]) ||
    !isset($_POST["mdp2"]) ||
    !isset($_POST["token"])
){

    echo "ERREUR";
    exit();

}


/* Vérification du token */

if(isTokenNotValid($_POST["token"])){

    echo "Token invalide";
    exit();

}


$nom = $_POST["n"];
$prenom = $_POST["p"];
$adresse = $_POST["adr"];
$numero = $_POST["num"];
$mail = $_POST["mail"];
$mdp1 = $_POST["mdp1"];
$mdp2 = $_POST["mdp2"];


/* Vérification que les champs ne sont pas vides */

if(
    $nom == "" ||
    $prenom == "" ||
    $adresse == "" ||
    $numero == "" ||
    $mail == "" ||
    $mdp1 == "" ||
    $mdp2 == ""
){

    echo "Tous les champs sont obligatoires";
    exit();

}


/* Vérification des mots de passe */

if($mdp1 != $mdp2){

    echo "Les mots de passe sont différents";
    exit();

}


/* Vérifier que l'email n'existe pas déjà */

$requete = $bdd->prepare(
    "SELECT * FROM client
     WHERE mail = ?"
);

$requete->execute(
    array($mail)
);

$client = $requete->fetch();

if($client){

    echo "Cet email existe déjà";
    exit();

}


/* Hachage du mot de passe */

$mdpHash = password_hash(
    $mdp1,
    PASSWORD_DEFAULT
);


/* Création du client sur Stripe */

$id_stripe = null;
if ($stripe !== null) {
    $clientStripe = $stripe->customers->create([
        "name" => $prenom . " " . $nom,
        "email" => $mail
    ]);
    $id_stripe = $clientStripe->id;
}


/* Enregistrement dans la base */

$requete = $bdd->prepare(
    "INSERT INTO client
    (nom, prenom, adresse, numero, mail, mdp, ID_STRIPE)
    VALUES (?, ?, ?, ?, ?, ?, ?)"
);

$requete->execute(
    array(
        $nom,
        $prenom,
        $adresse,
        $numero,
        $mail,
        $mdpHash,
        $id_stripe
    )
);


$id_client = $bdd->lastInsertId();


/* Connexion automatique du client */

$_SESSION["client"] = array(
    $id_client,
    $nom,
    $prenom,
    $adresse,
    $numero,
    $mail,
    $id_stripe
);


echo "OK";

?>