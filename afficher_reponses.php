<?php

function afficherReponses($bdd, $id_question, $parent, $token, $id_art){

    if($parent == NULL){

        $requete = $bdd->prepare(
            "SELECT Reponses.*, client.prenom
             FROM Reponses
             JOIN client
             ON Reponses.id_client = client.id_client
             WHERE id_question = ?
             AND id_reponse_parent IS NULL
             ORDER BY date_reponse ASC"
        );

        $requete->execute(array($id_question));

    }
    else{

        $requete = $bdd->prepare(
            "SELECT Reponses.*, client.prenom
             FROM Reponses
             JOIN client
             ON Reponses.id_client = client.id_client
             WHERE id_question = ?
             AND id_reponse_parent = ?
             ORDER BY date_reponse ASC"
        );

        $requete->execute(array($id_question, $parent));

    }

    foreach($requete as $rep){

?>

<div class="reponse">

    <p>
        <strong>
            <?php echo htmlspecialchars($rep["prenom"]); ?>
        </strong>
    </p>

    <p>
        <?php echo htmlspecialchars($rep["reponse"]); ?>
    </p>

    <p>
        <?php echo htmlspecialchars($rep["date_reponse"]); ?>
    </p>

    <?php

    /* Bouton de suppression */

    if(isset($_SESSION["client"]) &&
       $_SESSION["client"][0] == $rep["id_client"] &&
       $rep["reponse"] != "Message supprimé"){

    ?>

    <form action="../supprimer_reponse.php" method="post">

        <input type="hidden" name="id_reponse"
               value="<?php echo $rep["id_reponse"]; ?>">

        <input type="hidden" name="id_art"
               value="<?php echo $id_art; ?>">

        <input type="hidden" name="token"
               value="<?php echo $token; ?>">

        <input type="submit" value="Supprimer">

    </form>

    <?php

    }

    /* Formulaire de réponse */

    if(isset($_SESSION["client"])){

    ?>

    <form action="../ajouter_reponse.php" method="post">

        <input type="hidden" name="id_question"
               value="<?php echo $id_question; ?>">

        <input type="hidden" name="id_reponse_parent"
               value="<?php echo $rep["id_reponse"]; ?>">

        <input type="hidden" name="token"
               value="<?php echo $token; ?>">

        <textarea name="reponse"
                  placeholder="Votre réponse" required></textarea>

        <p>
            <input type="submit" value="Répondre">
        </p>

    </form>

    <?php

    }

    afficherReponses(
        $bdd,
        $id_question,
        $rep["id_reponse"],
        $token,
        $id_art
    );

    ?>

</div>

<?php

    }

}

?>