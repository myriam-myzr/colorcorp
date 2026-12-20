<?php

session_start();

unset($_SESSION["client"]);
unset($_SESSION["panier"]);

header("Location: index.php");
exit();

?>