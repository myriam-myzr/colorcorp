<?php

session_start();

require_once("BD.php");
require_once("checkToken.php");

$bdd = getBD();

nettoyerReservations($bdd);

$requete = "SELECT Articles.*, AVG(Commentaires.note) AS moyenne
            FROM Articles
            LEFT JOIN Commentaires
            ON Articles.id_art = Commentaires.id_art
            GROUP BY Articles.id_art
            ORDER BY moyenne DESC";


$resultat = $bdd->query($requete);


/* Token pour le chat */

if(isset($_SESSION["client"])){

    $token_message = getToken();

}

?>

<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title>Chromapen</title>

    <link rel="stylesheet" href="styles/style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body>


<div class="entete">


    <div class="identite">

        <img
            class="logo"
            src="images/imagelogo.pnj.png"
            alt="Logo ColorCorp"
        >

        <h1>ColorCorp</h1>

    </div>


    <div class="menu">

        <?php

        if(!isset($_SESSION["client"])){

        ?>

            <a href="nouveau.php">
                Nouveau Client
            </a>

            <a href="connexion.php">
                Se connecter
            </a>

        <?php

        }
        else{

        ?>

            <span>

                Bonjour

                <?php
                echo htmlspecialchars(
                    $_SESSION["client"][2]
                );
                ?>

                <?php
                echo htmlspecialchars(
                    $_SESSION["client"][1]
                );
                ?>

            </span>


            <a href="panier.php">
                Panier
            </a>

            <a href="deconnexion.php">
                Se déconnecter
            </a>

            <a href="historique.php">
                Historique des commandes
            </a>

        <?php

        }

        ?>

    </div>

</div>


<div class="conteneur">


    <div class="presentation">


        <div class="texte_presentation">

            <h2>Le Chromapen</h2>

            <p>
                Scannez une couleur et reproduisez-la instantanément.
                Un stylo intelligent pensé pour créer librement.
            </p>

        </div>


        <div class="image_presentation">

            <img
                src="images/presentation.png"
                alt="Présentation Chromapen"
            >

        </div>


    </div>


    <h2 class="titre_section">
        Nos produits
    </h2>


</div>


<produits>


<?php

foreach($resultat as $article){

?>


    <produit
        id="<?php
        echo htmlspecialchars(
            $article["id_art"]
        );
        ?>"
    >


        <a
            href="Articles/articles.php?id_art=<?php
            echo htmlspecialchars(
                $article["id_art"]
            );
            ?>"
        >


            <img
                class="im_prod"
                src="<?php
                echo htmlspecialchars(
                    $article["url_photo"]
                );
                ?>"
                alt="<?php
                echo htmlspecialchars(
                    $article["nom"]
                );
                ?>"
            >


            <span class="nom">

                <?php
                echo htmlspecialchars(
                    $article["nom"]
                );
                ?>

            </span>


            <span class="prix">

                <?php
                echo (
                    $article["prix"]
                );
                ?> €

            </span>


            <span class="stock">

                Stock :

                <?php
                echo htmlspecialchars(
                    $article["quantite"]
                );
                ?>

            </span>


        </a>


    </produit>


<?php

}

?>


</produits>


<footer class="pied-page">
    <strong>ColorCorp</strong>
    <a href="contact/Contact.html">Contact</a>
</footer>


<?php

if(isset($_SESSION["client"])){

?>


<div class="chat">


    <h3>Discussion</h3>


    <div id="messages">

        <p>
            Aucun message pour le moment.
        </p>

    </div>


    <form id="form_message">


        <input
            type="text"
            id="message"
            name="message"
            maxlength="256"
            placeholder="Votre message"
        >


        <input
            type="hidden"
            id="token_message"
            name="token"
            value="<?php echo $token_message; ?>"
        >


        <input
            type="submit"
            value="Envoyer"
        >


    </form>


    <p id="erreur_message"></p>


</div>


<script>


function chargerMessages(){

    $.ajax({

        url: "afficher_messages.php",

        success: function(reponse){

            $("#messages").html(reponse);

        }

    });

}


/* Envoi du message */

$("#form_message").submit(function(e){

    e.preventDefault();


    var message =
        $("#message").val();


    var token =
        $("#token_message").val();


    if(message == ""){

        $("#erreur_message").css(
            "color",
            "red"
        );

        $("#erreur_message").text(
            "Le message est vide"
        );

    }
    else{

        $.ajax({

            url: "envoyer_message.php",

            method: "POST",

            data: {

                message: message,

                token: token

            },

            success: function(reponse){

                if(reponse == "OK"){

                    $("#message").val("");

                    $("#erreur_message").text("");

                    chargerMessages();

                }
                else if(reponse == "OFFENSANT"){

                    $("#erreur_message").css(
                        "color",
                        "red"
                    );

                    $("#erreur_message").text(
                        "Message offensant, envoi impossible."
                    );

                }
                else{

                    $("#erreur_message").css(
                        "color",
                        "red"
                    );

                    $("#erreur_message").text(
                        "Le message n'a pas été envoyé"
                    );

                }

            }

        });

    }

});


chargerMessages();

setInterval(
    chargerMessages,
    3000
);


</script>


<?php

}

?>


</body>

</html>