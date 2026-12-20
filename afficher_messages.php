<?php

session_start();

require_once("BD.php");


/* Vérifier que le client est connecté */

if(!isset($_SESSION["client"])){

    echo "ERREUR";
    exit();

}


$bdd = getBD();


/* Supprimer les messages de plus de 10 minutes */

$requete_supprimer =
    "DELETE FROM Messages
     WHERE date_message < NOW() - INTERVAL 10 MINUTE";

$bdd->query($requete_supprimer);


/* Récupérer les messages */

$requete =
    "SELECT Messages.message,
            client.prenom
     FROM Messages
     JOIN client
     ON Messages.id_client = client.id_client
     ORDER BY Messages.date_message ASC";

$resultat = $bdd->query($requete);


/* Afficher les messages */

foreach($resultat as $ligne){

    echo "<p>";

    echo htmlspecialchars(
        $ligne["prenom"]
    );

    echo " dit '";

    echo htmlspecialchars(
        $ligne["message"]
    );

    echo "'";

    echo "</p>";

}

?>