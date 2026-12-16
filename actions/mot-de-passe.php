<?php

require_once "../includes/csrf.php";
require_once "../config/database.php";

verifierJetonCSRF();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {
    header("Location: ../pages/connexion.php");
    exit;
}

// Accepter uniquement POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/profil.php");
    exit;
}

// Récupérer les données
$user_id = $_SESSION["user_id"];

$ancien = $_POST["ancien_mot_de_passe"] ?? "";
$nouveau = $_POST["nouveau_mot_de_passe"] ?? "";
$confirmation = $_POST["confirmation"] ?? "";

// Vérifier les champs
if ($ancien === "" || $nouveau === "" || $confirmation === "") {
    die("Tous les champs sont obligatoires.");
}

// Vérifier la longueur du nouveau mot de passe
if (strlen($nouveau) < 8) {
    die("Le nouveau mot de passe doit contenir au moins 8 caractères.");
}

// Vérifier la confirmation
if ($nouveau !== $confirmation) {
    die("Les nouveaux mots de passe ne correspondent pas.");
}

// Récupérer l'ancien mot de passe enregistré
$requete = mysqli_prepare(
    $connexion,
    "SELECT password FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($requete, "i", $user_id);
mysqli_stmt_execute($requete);

$resultat = mysqli_stmt_get_result($requete);
$utilisateur = mysqli_fetch_assoc($resultat);

mysqli_stmt_close($requete);

// Vérifier l'ancien mot de passe
if (!$utilisateur || !password_verify($ancien, $utilisateur["password"])) {
    die("L'ancien mot de passe est incorrect.");
}

// Hasher le nouveau mot de passe
$nouveau_hash = password_hash($nouveau, PASSWORD_DEFAULT);

// Enregistrer le nouveau mot de passe
$modification = mysqli_prepare(
    $connexion,
    "UPDATE users SET password = ? WHERE id = ?"
);

mysqli_stmt_bind_param(
    $modification,
    "si",
    $nouveau_hash,
    $user_id
);

if (mysqli_stmt_execute($modification)) {

    mysqli_stmt_close($modification);

    header("Location: ../pages/profil.php?mdp_succes=1");
    exit;
}

mysqli_stmt_close($modification);

die("Une erreur est survenue pendant la modification.");

?>
