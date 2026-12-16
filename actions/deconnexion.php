
<?php

session_start();

// Vider les données de session
$_SESSION = [];

// Détruire la session
session_destroy();

// Retourner à l'accueil
header("Location: ../index.php");
exit;

?>
