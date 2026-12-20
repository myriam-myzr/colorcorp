<?php

session_start();

require_once("BD.php");
require_once("checkToken.php");


/* Vérifier que le client est connecté */

if(!isset($_SESSION["client"])){

    header("Location: connexion.php");
    exit();

}


/* Vérifier que le panier existe et n'est pas vide */

if(
    !isset($_SESSION["panier"]) ||
    count($_SESSION["panier"]) == 0
){

    header("Location: panier.php");
    exit();

}


$bdd = getBD();

nettoyerReservations($bdd);


/*
Après nettoyage, certaines réservations
peuvent avoir expiré.
On vérifie donc une nouvelle fois le panier.
*/

$id_client = $_SESSION["client"][0];


foreach($_SESSION["panier"] as $cle => $element){

    $id_art = $element[0];


    $requete = $bdd->prepare(
        "SELECT * FROM reservations
         WHERE id_client = ?
         AND id_art = ?
         AND statut = 'active'"
    );

    $requete->execute(
        array(
            $id_client,
            $id_art
        )
    );

    $reservation = $requete->fetch();


    if(!$reservation){

        unset($_SESSION["panier"][$cle]);

    }

}


$_SESSION["panier"] =
    array_values($_SESSION["panier"]);


/* Si toutes les réservations ont expiré */

if(count($_SESSION["panier"]) == 0){

    header("Location: panier.php");
    exit();

}


$token = getToken();

?>

<!DOCTYPE html>

<html lang="fr">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta charset="UTF-8">

    <title>Commande</title>

    <link rel="stylesheet" href="styles/style.css">

</head>

<body class="page-commandes">


<h1 id="titre-commandes">Récapitulatif de votre commande</h1>


<div class="table-commandes" tabindex="0" role="region" aria-labelledby="titre-commandes">
<table>

<tr>

    <th>Nom</th>
    <th>Prix</th>
    <th>Quantité</th>
    <th>Total</th>

</tr>


<?php

$total_commande = 0;


foreach($_SESSION["panier"] as $element){

    $id_art = $element[0];

    $quantite = $element[1];


    /* Requête préparée */

    $requete = $bdd->prepare(
        "SELECT * FROM Articles
         WHERE id_art = ?"
    );

    $requete->execute(
        array($id_art)
    );

    $article = $requete->fetch();


    if($article){

        $total_article =
            $article["prix"] * $quantite;

        $total_commande =
            $total_commande + $total_article;

?>


<tr>

    <td>
        <?php
        echo htmlspecialchars($article["nom"]);
        ?>
    </td>


    <td>
        <?php
        echo htmlspecialchars($article["prix"]);
        ?> €
    </td>


    <td>
        <?php
        echo htmlspecialchars($quantite);
        ?>
    </td>


    <td>
        <?php
        echo htmlspecialchars($total_article);
        ?> €
    </td>

</tr>


<?php

    }

}

?>


</table>
</div>


<h2 class="total-commande">

    Montant de votre commande :

    <?php
    echo htmlspecialchars($total_commande);
    ?> €

</h2>


<section class="adresse-commande">
<h2>
    La commande sera expédiée à l'adresse suivante :
</h2>


<p>

    <?php
    echo htmlspecialchars($_SESSION["client"][1]);
    ?>

    <?php
    echo htmlspecialchars($_SESSION["client"][2]);
    ?>

</p>


<p>

    <?php
    echo htmlspecialchars($_SESSION["client"][3]);
    ?>

</p>


</section>

<form class="form-paiement" action="paiement.php" method="post">

    <input
        type="hidden"
        name="token"
        value="<?php echo $token; ?>"
    >


    <input
        type="submit"
        value="Procéder au paiement"
    >

</form>


<p>

    <a href="panier.php">
        Retour au panier
    </a>

</p>


</body>

</html>