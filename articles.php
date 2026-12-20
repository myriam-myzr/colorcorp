<?php

session_start();

require_once("../BD.php");
require_once("../checkToken.php");
require_once("../verifier_achat.php");

$bdd = getBD();

nettoyerReservations($bdd);

if(!isset($_GET["id_art"])){
    header("Location: ../index.php");
    exit();
}

$id_art = (int)$_GET["id_art"];

$requete = $bdd->prepare(
    "SELECT * FROM Articles WHERE id_art = ?"
);

$requete->execute(array($id_art));

$article = $requete->fetch();

if(!$article){
    header("Location: ../index.php");
    exit();
}

if(isset($_SESSION["client"])){
    $token = getToken();
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title><?php echo htmlspecialchars($article["nom"]); ?></title>

    <link rel="stylesheet" href="../styles/style.css?v=3">

</head>

<body>

<!-- FICHE DU PRODUIT -->

<div class="fiche_article">

    <div class="photo_article">

        <img class="image_article"
             src="../<?php echo htmlspecialchars($article["url_photo"]); ?>"
             alt="<?php echo htmlspecialchars($article["nom"]); ?>">

    </div>

    <div class="infos_article">

        <h1><?php echo htmlspecialchars($article["nom"]); ?></h1>

        <p class="prix_article">
            <?php echo htmlspecialchars($article["prix"]); ?> €
        </p>

        <h2>Description</h2>

        <p class="description_article">
            <?php echo htmlspecialchars($article["description"]); ?>
        </p>

        <p class="stock_article">
            Stock : <?php echo htmlspecialchars($article["quantite"]); ?>
        </p>

        <?php

        if(isset($_SESSION["client"]) && $article["quantite"] > 0){

        ?>

        <form class="form_panier" action="../ajouter.php" method="post">

            <input type="hidden" name="id_art"
                   value="<?php echo $id_art; ?>">

            <input type="hidden" name="token"
                   value="<?php echo $token; ?>">

            <p>
                Quantité :

                <input type="number" name="quantite"
                       value="1" min="1"
                       max="<?php echo $article["quantite"]; ?>">
            </p>

            <p>
                <input type="submit" value="Ajouter au panier">
            </p>

        </form>

        <?php

        }

        ?>

        <p class="retour_article">
            <a href="../index.php">← Retour à l'accueil</a>
        </p>

    </div>

</div>


<!-- PARTIE COMMENTAIRES -->

<div class="espace_avis">

    <h2>Commentaires</h2>

    <?php

    /* Note moyenne du produit */

    $requete = $bdd->prepare(
        "SELECT AVG(note) AS moyenne, COUNT(*) AS nombre
         FROM Commentaires
         WHERE id_art = ?"
    );

    $requete->execute(array($id_art));

    $resultat_note = $requete->fetch();

    if($resultat_note["nombre"] > 0){

        echo "<h3>" . round($resultat_note["moyenne"], 1) . "/5 ★</h3>";

        echo "<p>" . $resultat_note["nombre"] . " avis</p>";


        /* Repartition des etoiles */

        for($i = 5; $i >= 1; $i--){

            $requete = $bdd->prepare(
                "SELECT COUNT(*) AS nombre
                 FROM Commentaires
                 WHERE id_art = ?
                 AND note = ?"
            );

            $requete->execute(array($id_art, $i));

            $resultat = $requete->fetch();

            $nombre = $resultat["nombre"];

            $pourcentage = $nombre * 100 / $resultat_note["nombre"];

            echo "<p>";

            echo $i . " ★ ";

            echo "<progress value='$pourcentage' max='100'></progress>";

            echo " " . $nombre;

            echo "</p>";

        }

    }
    else{

        echo "<p>Aucun avis pour le moment.</p>";

    }


    /* Formulaire de commentaire */

    if(isset($_SESSION["client"])){

        $id_client = $_SESSION["client"][0];

        if(aAchete($bdd, $id_client, $id_art)){

    ?>

    <form action="../ajouter_commentaire.php" method="post">

        <input type="hidden" name="id_art"
               value="<?php echo $id_art; ?>">

        <input type="hidden" name="token"
               value="<?php echo $token; ?>">

        <p>Votre note :</p>

        <select name="note" required>

            <option value="1">★</option>
            <option value="2">★★</option>
            <option value="3">★★★</option>
            <option value="4">★★★★</option>
            <option value="5">★★★★★</option>

        </select>

        <p>Votre commentaire :</p>

        <textarea name="commentaire" required></textarea>

        <p>
            <input type="submit" value="Publier">
        </p>

    </form>

    <?php

        }
        else{

            echo "<p>Vous devez avoir acheté ce produit pour laisser un commentaire.</p>";

        }

    }
    else{

        echo "<p>Connectez-vous pour laisser un commentaire.</p>";

    }

    ?>


    <h3>Les avis des clients</h3>

    <?php

    /* Recuperation des commentaires */

    $requete = $bdd->prepare(
        "SELECT Commentaires.*, client.prenom
         FROM Commentaires
         JOIN client
         ON Commentaires.id_client = client.id_client
         WHERE Commentaires.id_art = ?
         ORDER BY date_commentaire DESC"
    );

    $requete->execute(array($id_art));

    foreach($requete as $ligne){

    ?>

    <div class="commentaire">

        <p>
            <strong>
                <?php echo htmlspecialchars($ligne["prenom"]); ?>
            </strong>
        </p>

        <p class="etoiles">

            <?php

            for($i = 1; $i <= 5; $i++){

                if($i <= $ligne["note"]){
                    echo "★";
                }
                else{
                    echo "☆";
                }

            }

            ?>

        </p>

        <p>
            <?php echo htmlspecialchars($ligne["commentaire"]); ?>
        </p>

        <p>
            <?php echo htmlspecialchars($ligne["date_commentaire"]); ?>
        </p>

        <?php

        /* Nombre de likes */

        $requete_like = $bdd->prepare(
            "SELECT COUNT(*) AS nombre
             FROM Likes
             WHERE id_commentaire = ?"
        );

        $requete_like->execute(array($ligne["id_commentaire"]));

        $nombre_likes = $requete_like->fetch();

        echo "<p>" . $nombre_likes["nombre"] . " likes</p>";


        /* Bouton Pertinent */

        if(isset($_SESSION["client"])){

        ?>

        <form action="../ajouter_like.php" method="post">

            <input type="hidden" name="id_commentaire"
                   value="<?php echo $ligne["id_commentaire"]; ?>">

            <input type="hidden" name="id_art"
                   value="<?php echo $id_art; ?>">

            <input type="hidden" name="token"
                   value="<?php echo $token; ?>">

            <input type="submit" value="Pertinent">

        </form>

        <?php

        }


        /* Bouton Supprimer */

        if(isset($_SESSION["client"]) &&
           $_SESSION["client"][0] == $ligne["id_client"]){

        ?>

        <form action="../supprimer_commentaire.php" method="post">

            <input type="hidden" name="id_commentaire"
                   value="<?php echo $ligne["id_commentaire"]; ?>">

            <input type="hidden" name="id_art"
                   value="<?php echo $id_art; ?>">

            <input type="hidden" name="token"
                   value="<?php echo $token; ?>">

            <input type="submit" value="Supprimer">

        </form>

        <?php

        }

        ?>

    </div>

    <?php

    }

    ?>

</div>


<!-- PARTIE QUESTIONS ET REPONSES -->

<div class="espace_questions">

    <?php

    require_once("../questions.php");

    ?>

</div>


<!-- RETOUR A L'ACCUEIL -->

<p class="retour_article">

    <a href="../index.php">← Retour à l'accueil</a>

</p>

</body>

</html>