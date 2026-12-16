<?php

require_once "../includes/csrf.php";
require_once "../config/database.php";

verifierJetonCSRF();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../pages/connexion.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/profil.php");
    exit;
}

$user_id = (int) $_SESSION["user_id"];

$requete = mysqli_prepare(
    $connexion,
    "DELETE FROM users WHERE id = ?"
);

if (!$requete) {
    die("Erreur lors de la préparation de la suppression.");
}

mysqli_stmt_bind_param($requete, "i", $user_id);

if (!mysqli_stmt_execute($requete)) {
    mysqli_stmt_close($requete);
    die("Erreur SQL : la suppression du compte a échoué.");
}

$nombre_supprime = mysqli_stmt_affected_rows($requete);
mysqli_stmt_close($requete);

if ($nombre_supprime !== 1) {
    die("Aucun compte n'a été supprimé. Vérifie l'identifiant utilisateur.");
}

// Déconnexion et destruction de la session
$_SESSION = [];
session_destroy();

// Redirection vers l'accueil
header("Location: ../index.php?compte_supprime=1");
exit;
?>