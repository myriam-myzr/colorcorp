<?php

session_start();

require_once("BD.php");


/* Vérifier que le client est connecté */

if(!isset($_SESSION["client"])){

    header("Location: connexion.php");
    exit();

}


$bdd = getBD();

nettoyerReservations($bdd);


/* Supprimer du panier les réservations qui ont expiré */

if(isset($_SESSION["panier"])){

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

}

?>

<!DOCTYPE html>

<html lang="fr">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta charset="UTF-8">

    <title>Panier</title>

    <link rel="stylesheet" href="styles/style.css">

</head>

<body class="page-commandes">


<h1 id="titre-commandes">Mon panier</h1>


<?php

/* Panier inexistant OU panier vide */

if(
    !isset($_SESSION["panier"]) ||
    count($_SESSION["panier"]) == 0
){

    echo "<p>Votre panier ne contient aucun article.</p>";

}
else{

?>


<div class="table-commandes" tabindex="0" role="region" aria-labelledby="titre-commandes">
<table>

    <tr>

        <th>Identifiant</th>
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
        echo htmlspecialchars($article["id_art"]);
        ?>
    </td>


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

    Total de la commande :

    <?php
    echo htmlspecialchars($total_commande);
    ?> €

</h2>


<p>

    <a class="bouton-colorcorp" href="commande.php">
        Passer la commande
    </a>

</p>


<?php

}

?>


<p>

    <a href="index.php">
        Retour
    </a>

</p>


</body>

</html>