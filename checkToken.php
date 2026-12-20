<?php

function getToken(){

    if(!isset($_SESSION["token"])){

        $_SESSION["token"] = array();
        $_SESSION["idtoken"] = 0;

    }

    $token = bin2hex(random_bytes(32));

    $_SESSION["token"][$_SESSION["idtoken"]] = $token;

    $_SESSION["idtoken"]++;

    if($_SESSION["idtoken"] >= 5){

        $_SESSION["idtoken"] = 0;

    }

    return $token;
}


function isTokenNotValid($token){

    if(!isset($_SESSION["token"])){

        return true;

    }

    if(!in_array($token, $_SESSION["token"])){

        return true;

    }

    return false;
}

?>