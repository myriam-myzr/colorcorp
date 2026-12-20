<?php

require_once("BD.php");

$bdd = getBD();


if(!isset($_POST["mail"])){

    echo "false";
    exit();

}


$mail = $_POST["mail"];


/* Requête préparée pour éviter l'injection SQL */

$requete = $bdd->prepare(
    "SELECT * FROM client
     WHERE mail = ?"
);

$requete->execute(
    array($mail)
);

$client = $requete->fetch();


if($client){

    echo "true";

}
else{

    echo "false";

}

?>