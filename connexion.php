<?php

session_start();

require_once("checkToken.php");

$token = getToken();

?>

<!DOCTYPE html>

<html lang="fr">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta charset="UTF-8">

    <title>Connexion</title>

    <link rel="stylesheet" href="styles/style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body class="page-compte">

<h1>Connexion</h1>


<form id="form_connexion" method="post" action="connecter.php">

    <p>
        E-mail :

        <input
            type="text"
            name="mail"
            id="mail"
        >
    </p>


    <p>
        Mot de passe :

        <input
            type="password"
            name="mdp"
            id="mdp"
        >
    </p>


    <input
        type="hidden"
        name="token"
        value="<?php echo $token; ?>"
    >


    <p>
        <input
            type="submit"
            value="Se connecter"
        >
    </p>

    <div class="liens-compte">
        <a href="nouveau.php">Nouveau client</a>
        <a href="index.php">Retour</a>
    </div>
</form>

<p id="message_connexion"></p>


<script>

$("#form_connexion").submit(function(e){

    e.preventDefault();

    $.ajax({

        url: "connecter.php",

        method: "POST",

        data: $("#form_connexion").serialize(),

        success: function(reponse){

            if(reponse == "OK"){

                $("#message_connexion").css(
                    "color",
                    "green"
                );

                $("#message_connexion").text(
                    "Connexion réussie"
                );

                setTimeout(function(){

                    window.location.href =
                        "index.php";

                }, 1000);

            }
            else{

                $("#message_connexion").css(
                    "color",
                    "red"
                );

                $("#message_connexion").text(
                    "Email ou mot de passe incorrect"
                );

            }

        }

    });

});

</script>


</body>

</html>
