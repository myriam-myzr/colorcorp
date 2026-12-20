<?php

function aAchete($bdd, $id_client, $id_art){

    $requete = $bdd->prepare(
        "SELECT * FROM commande
         WHERE id_client = ?
         AND id_art = ?"
    );

    $requete->execute(array($id_client, $id_art));

    $commande = $requete->fetch();

    if($commande){
        return true;
    }
    else{
        return false;
    }

}

?>
