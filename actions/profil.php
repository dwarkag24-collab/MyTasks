<?php

require_once "../includes/csrf.php";
require_once "../config/database.php";

verifierJetonCSRF();

// Vérifier la connexion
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

$nom = trim($_POST["nom"] ?? "");
$prenom = trim($_POST["prenom"] ?? "");
$email = trim($_POST["email"] ?? "");

// Vérifier les champs
if ($nom === "" || $prenom === "" || $email === "") {
    die("Tous les champs sont obligatoires.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Adresse e-mail invalide.");
}

if (strlen($nom) > 100 || strlen($prenom) > 100 || strlen($email) > 150) {
    die("Un des champs est trop long.");
}

// Vérifier si l'e-mail appartient déjà à un autre utilisateur
$verification = mysqli_prepare(
    $connexion,
    "SELECT id FROM users WHERE email = ? AND id != ?"
);

mysqli_stmt_bind_param($verification, "si", $email, $user_id);
mysqli_stmt_execute($verification);

$resultat = mysqli_stmt_get_result($verification);
$existant = mysqli_fetch_assoc($resultat);

mysqli_stmt_close($verification);

if ($existant) {
    die("Cette adresse e-mail est déjà utilisée.");
}

// Modifier le profil
$requete = mysqli_prepare(
    $connexion,
    "UPDATE users
     SET name = ?, prenom = ?, email = ?
     WHERE id = ?"
);

mysqli_stmt_bind_param(
    $requete,
    "sssi",
    $nom,
    $prenom,
    $email,
    $user_id
);

if (mysqli_stmt_execute($requete)) {

    $_SESSION["nom"] = $nom;
    $_SESSION["prenom"] = $prenom;
    $_SESSION["email"] = $email;

    mysqli_stmt_close($requete);

    header("Location: ../pages/profil.php?succes=1");
    exit;
}

mysqli_stmt_close($requete);

die("Une erreur est survenue pendant la modification.");

?>