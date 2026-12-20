<?php

function getBD(){

    $host = getenv("COLORCORP_DB_HOST") ?: "localhost";
    $database = getenv("COLORCORP_DB_NAME") ?: "colorcorp";
    $user = getenv("COLORCORP_DB_USER");
    $password = getenv("COLORCORP_DB_PASSWORD");
    if ($user === false || $user === "") {
        throw new RuntimeException("Configurez COLORCORP_DB_USER avant de démarrer le site.");
    }

    $bdd = new PDO(
        "mysql:host=" . $host . ";dbname=" . $database . ";charset=utf8",
        $user,
        $password === false ? "" : $password
    );

    return $bdd;
}


function nettoyerReservations($bdd){

    /* Chercher les réservations expirées */

    $requete =
        "SELECT * FROM reservations
         WHERE statut = 'active'
         AND date_expiration <= NOW()";

    $resultat = $bdd->query($requete);


    foreach($resultat as $reservation){

        $id_art =
            $reservation["id_art"];

        $quantite =
            $reservation["quantite"];

        $id_reservation =
            $reservation["id_reservation"];


        /* Remettre la quantité dans le stock */

        $requete_stock = $bdd->prepare(
            "UPDATE Articles
             SET quantite = quantite + ?
             WHERE id_art = ?"
        );

        $requete_stock->execute(
            array(
                $quantite,
                $id_art
            )
        );


        /* Passer la réservation en expirée */

        $requete_reservation = $bdd->prepare(
            "UPDATE reservations
             SET statut = 'expiree'
             WHERE id_reservation = ?"
        );

        $requete_reservation->execute(
            array(
                $id_reservation
            )
        );

    }

}

?>