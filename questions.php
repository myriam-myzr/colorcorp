<?php

require_once("../afficher_reponses.php");

if(!isset($token)){
    $token = "";
}

?>

<h2 id="questions">Questions</h2>

<form method="get" action="articles.php#questions">

    <input type="hidden" name="id_art"
           value="<?php echo $id_art; ?>">

    <input type="text" name="recherche"
       placeholder="Rechercher une question"
       value="<?php
       if(isset($_GET["recherche"])){
           echo htmlspecialchars($_GET["recherche"]);
       }
       ?>">

    <input type="submit" value="Rechercher">

    <a href="articles.php?id_art=<?php echo $id_art; ?>#questions">
    Toutes les questions
</a>

</form>


<!-- Formulaire pour poser une question -->

<?php

if(isset($_SESSION["client"])){

?>

<form action="../ajouter_question.php" method="post">

    <input type="hidden" name="id_art"
           value="<?php echo $id_art; ?>">

    <input type="hidden" name="token"
           value="<?php echo $token; ?>">

    <p>Votre question :</p>

    <textarea name="question" required></textarea>

    <p>
        <input type="submit" value="Poser ma question">
    </p>

</form>

<?php

}
else{

    echo "<p>Connectez-vous pour poser une question.</p>";

}


/* Recherche des questions */

$recherche = "";

if(isset($_GET["recherche"])){

    $recherche = $_GET["recherche"];

}

$requete = $bdd->prepare(
    "SELECT Questions.*, client.prenom
     FROM Questions
     JOIN client
     ON Questions.id_client = client.id_client
     WHERE Questions.id_art = ?
     AND Questions.question LIKE ?
     ORDER BY date_question DESC"
);

$requete->execute(array(
    $id_art,
    "%" . $recherche . "%"
));

$questions = $requete->fetchAll();

if(count($questions) == 0){

    echo "<p>Aucune question trouvée.</p>";

}


/* Affichage des questions */

foreach($questions as $ligne){

?>

<div class="question">

    <p>
        <strong>
            <?php echo htmlspecialchars($ligne["prenom"]); ?>
        </strong>
    </p>

    <p>
        <?php echo htmlspecialchars($ligne["question"]); ?>
    </p>

    <p>
        <?php echo htmlspecialchars($ligne["date_question"]); ?>
    </p>


    <?php

    /* Suppression de la question */

    if(isset($_SESSION["client"]) &&
       $_SESSION["client"][0] == $ligne["id_client"] &&
       $ligne["question"] != "Message supprimé"){

    ?>

    <form action="../supprimer_question.php" method="post">

        <input type="hidden" name="id_question"
               value="<?php echo $ligne["id_question"]; ?>">

        <input type="hidden" name="id_art"
               value="<?php echo $id_art; ?>">

        <input type="hidden" name="token"
               value="<?php echo $token; ?>">

        <input type="submit" value="Supprimer">

    </form>

    <?php

    }


    /* Affichage des réponses */

    afficherReponses(
        $bdd,
        $ligne["id_question"],
        NULL,
        $token,
        $id_art
    );


    /* Formulaire pour répondre */

    if(isset($_SESSION["client"])){

    ?>

    <form action="../ajouter_reponse.php" method="post">

        <input type="hidden" name="id_question"
               value="<?php echo $ligne["id_question"]; ?>">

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

    ?>

</div>

<?php

}

?>