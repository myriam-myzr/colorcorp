<?php

session_start();

require_once("BD.php");

if(!isset($_SESSION["client"])){
    header("Location: connexion.php");
    exit();
}

$bdd = getBD();

$id_client = $_SESSION["client"][0];

$requete = $bdd->prepare(
    "SELECT commande.id_commande,
            articles.nom,
            articles.prix,
            commande.quantite,
            commande.envoie
     FROM commande
     JOIN articles
     ON commande.id_art = articles.id_art
     WHERE commande.id_client = ?
     ORDER BY commande.id_commande DESC"
);

$requete->execute(array($id_client));

$commandes = $requete->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes commandes</title>
    <link rel="stylesheet" href="styles/style.css">
</head>

<body class="page-commandes">

<h1 id="titre-commandes">Historique de mes commandes</h1>

<?php if(count($commandes) == 0){ ?>

    <p>Vous n'avez encore passé aucune commande.</p>

<?php } else { ?>

<div class="table-commandes">

<table>

    <tr>
        <th>Commande</th>
        <th>Article</th>
        <th>Prix</th>
        <th>Quantité</th>
        <th>Total</th>
        <th>Statut</th>
    </tr>

    <?php foreach($commandes as $commande){ ?>

    <tr>
        <td><?php echo htmlspecialchars($commande["id_commande"]); ?></td>

        <td><?php echo htmlspecialchars($commande["nom"]); ?></td>

        <td><?php echo htmlspecialchars($commande["prix"]); ?> €</td>

        <td><?php echo htmlspecialchars($commande["quantite"]); ?></td>

        <td>
            <?php
            echo htmlspecialchars(
                $commande["prix"] * $commande["quantite"]
            );
            ?> €
        </td>

        <td>
            <?php
            if($commande["envoie"] == 1){
                echo "Expédiée";
            }
            else{
                echo "En préparation";
            }
            ?>
        </td>
    </tr>

    <?php } ?>

</table>

</div>

<?php } ?>

<p><a href="index.php">Retour à l'accueil</a></p>

</body>
</html>
