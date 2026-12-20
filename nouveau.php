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

    <title>Nouveau Client</title>

    <link rel="stylesheet" href="styles/style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body class="page-compte">


<h1>Nouveau Client</h1>


<form id="form_nouveau" method="post" action="enregistrement.php">


    <p>
        Nom :

        <input
            type="text"
            name="n"
            id="n"
        >

        <span id="erreur_n"></span>
    </p>


    <p>
        Prénom :

        <input
            type="text"
            name="p"
            id="p"
        >

        <span id="erreur_p"></span>
    </p>


    <p>
        Adresse :

        <input
            type="text"
            name="adr"
            id="adr"
        >

        <span id="erreur_adr"></span>
    </p>


    <p>
        Numéro de téléphone :

        <input
            type="text"
            name="num"
            id="num"
        >

        <span id="erreur_num"></span>
    </p>


    <p>
        Adresse e-mail :

        <input
            type="text"
            name="mail"
            id="mail"
        >

        <span id="erreur_mail"></span>
    </p>


    <p>
        Mot de passe :

        <input
            type="password"
            name="mdp1"
            id="mdp1"
        >

        <span id="erreur_mdp1"></span>
    </p>


    <p>
        Confirmer votre mot de passe :

        <input
            type="password"
            name="mdp2"
            id="mdp2"
        >

        <span id="erreur_mdp2"></span>
    </p>


    <!-- Token de sécurité -->

    <input
        type="hidden"
        name="token"
        value="<?php echo $token; ?>"
    >


    <input
        type="submit"
        value="Enregistrer"
        id="envoyer"
        disabled
    >


    <div class="liens-compte">
        <a href="index.php">Retour</a>
    </div>
</form>

<p id="message"></p>


<script>


$(document).ready(function(){


    var mailDisponible = false;


    /* NOM */

    $("#n").keyup(function(){

        if($("#n").val() == ""){

            $("#n").css("border", "2px solid red");

            $("#erreur_n").text(
                "Le nom est obligatoire"
            );

        }
        else{

            $("#n").css("border", "2px solid green");

            $("#erreur_n").text("");

        }

        verifierFormulaire();

    });



    /* PRENOM */

    $("#p").keyup(function(){

        if($("#p").val() == ""){

            $("#p").css("border", "2px solid red");

            $("#erreur_p").text(
                "Le prénom est obligatoire"
            );

        }
        else{

            $("#p").css("border", "2px solid green");

            $("#erreur_p").text("");

        }

        verifierFormulaire();

    });



    /* ADRESSE */

    $("#adr").keyup(function(){

        if($("#adr").val() == ""){

            $("#adr").css("border", "2px solid red");

            $("#erreur_adr").text(
                "L'adresse est obligatoire"
            );

        }
        else{

            $("#adr").css("border", "2px solid green");

            $("#erreur_adr").text("");

        }

        verifierFormulaire();

    });



    /* NUMERO */

    $("#num").keyup(function(){

        if($("#num").val() == ""){

            $("#num").css("border", "2px solid red");

            $("#erreur_num").text(
                "Le numéro est obligatoire"
            );

        }
        else{

            $("#num").css("border", "2px solid green");

            $("#erreur_num").text("");

        }

        verifierFormulaire();

    });



    /* EMAIL */

    $("#mail").keyup(function(){

        var mail = $("#mail").val();

        if(mail == ""){

            mailDisponible = false;

            $("#mail").css(
                "border",
                "2px solid red"
            );

            $("#erreur_mail").text(
                "L'email est obligatoire"
            );

        }
        else if(!mail.includes("@")){

            mailDisponible = false;

            $("#mail").css(
                "border",
                "2px solid red"
            );

            $("#erreur_mail").text(
                "Email invalide"
            );

        }
        else{

            $.ajax({

                url: "verifier_mail.php",

                method: "POST",

                data: {
                    mail: mail
                },

                success: function(reponse){

                    if(reponse == "true"){

                        mailDisponible = false;

                        $("#mail").css(
                            "border",
                            "2px solid red"
                        );

                        $("#erreur_mail").text(
                            "Cet email existe déjà"
                        );

                    }
                    else{

                        mailDisponible = true;

                        $("#mail").css(
                            "border",
                            "2px solid green"
                        );

                        $("#erreur_mail").text("");

                    }

                    verifierFormulaire();

                }

            });

        }

        verifierFormulaire();

    });



    /* MOT DE PASSE */

    $("#mdp1").keyup(function(){

        var mdp = $("#mdp1").val();

        var lettre = /[a-zA-Z]/;

        var chiffre = /[0-9]/;

        var special = /[^a-zA-Z0-9]/;


        if(mdp == ""){

            $("#mdp1").css(
                "border",
                "2px solid red"
            );

            $("#erreur_mdp1").text(
                "Le mot de passe est obligatoire"
            );

        }
        else if(!lettre.test(mdp)){

            $("#mdp1").css(
                "border",
                "2px solid red"
            );

            $("#erreur_mdp1").text(
                "Il faut au moins une lettre"
            );

        }
        else if(!chiffre.test(mdp)){

            $("#mdp1").css(
                "border",
                "2px solid red"
            );

            $("#erreur_mdp1").text(
                "Il faut au moins un chiffre"
            );

        }
        else if(!special.test(mdp)){

            $("#mdp1").css(
                "border",
                "2px solid red"
            );

            $("#erreur_mdp1").text(
                "Il faut au moins un caractère spécial"
            );

        }
        else{

            $("#mdp1").css(
                "border",
                "2px solid green"
            );

            $("#erreur_mdp1").text("");

        }

        verifierFormulaire();

    });



    /* CONFIRMATION DU MOT DE PASSE */

    $("#mdp2").keyup(function(){

        if($("#mdp2").val() == ""){

            $("#mdp2").css(
                "border",
                "2px solid red"
            );

            $("#erreur_mdp2").text(
                "Confirme le mot de passe"
            );

        }
        else if(
            $("#mdp2").val() !=
            $("#mdp1").val()
        ){

            $("#mdp2").css(
                "border",
                "2px solid red"
            );

            $("#erreur_mdp2").text(
                "Les mots de passe sont différents"
            );

        }
        else{

            $("#mdp2").css(
                "border",
                "2px solid green"
            );

            $("#erreur_mdp2").text("");

        }

        verifierFormulaire();

    });



    /* VERIFICATION DU FORMULAIRE */

    function verifierFormulaire(){

        var nom = $("#n").val();

        var prenom = $("#p").val();

        var adresse = $("#adr").val();

        var numero = $("#num").val();

        var mail = $("#mail").val();

        var mdp1 = $("#mdp1").val();

        var mdp2 = $("#mdp2").val();


        var lettre = /[a-zA-Z]/;

        var chiffre = /[0-9]/;

        var special = /[^a-zA-Z0-9]/;


        if(

            nom != "" &&

            prenom != "" &&

            adresse != "" &&

            numero != "" &&

            mail.includes("@") &&

            mailDisponible == true &&

            lettre.test(mdp1) &&

            chiffre.test(mdp1) &&

            special.test(mdp1) &&

            mdp1 == mdp2

        ){

            $("#envoyer").prop(
                "disabled",
                false
            );

        }
        else{

            $("#envoyer").prop(
                "disabled",
                true
            );

        }

    }



    /* ENVOI AJAX */

    $("#form_nouveau").submit(function(e){

        e.preventDefault();

        $.ajax({

            url: "enregistrement.php",

            method: "POST",

            data: $("#form_nouveau").serialize(),

            success: function(reponse){

                if(reponse == "OK"){

                    $("#message").css(
                        "color",
                        "green"
                    );

                    $("#message").text(
                        "Compte créé avec succès"
                    );

                    setTimeout(function(){

                        window.location.href =
                            "index.php";

                    }, 1000);

                }
                else{

                    $("#message").css(
                        "color",
                        "red"
                    );

                    $("#message").text(
                        reponse
                    );

                }

            }

        });

    });


});


</script>


</body>

</html>