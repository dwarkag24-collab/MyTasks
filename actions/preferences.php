<?php

require_once "../includes/csrf.php";

verifierJetonCSRF();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../pages/connexion.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/preferences.php");
    exit;
}

// Récupération des valeurs du formulaire
$theme = $_POST["theme"] ?? "clair";
$filtre = $_POST["filtre"] ?? "toutes";
$nombre = $_POST["nombre_taches"] ?? "5";

// Vérifier si l'utilisateur souhaite réinitialiser ses préférences
if (($_POST["action"] ?? "") === "reinitialiser") {

    $options = [
        "expires" => time() - 3600,
        "path" => "/MyTasks/",
        "secure" => isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax"
    ];

    setcookie("theme", "", $options);
    setcookie("filtre", "", $options);
    setcookie("nombre_taches", "", $options);

    header("Location: ../pages/preferences.php?reinitialise=1");
    exit;
}

// Vérification des valeurs autorisées
$themes_autorises = ["clair", "sombre"];
$filtres_autorises = ["toutes", "todo", "in_progress", "done"];
$nombres_autorises = ["5", "10", "20"];

if (
    !in_array($theme, $themes_autorises, true) ||
    !in_array($filtre, $filtres_autorises, true) ||
    !in_array($nombre, $nombres_autorises, true)
) {
    die("Les préférences sélectionnées sont invalides.");
}

// Durée des cookies : 30 jours
$expiration = time() + (30 * 24 * 60 * 60);

// Options communes
$options = [
    "expires" => $expiration,
    "path" => "/MyTasks/",
    "secure" => isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
    "httponly" => true,
    "samesite" => "Lax"
];

// Enregistrement des trois cookies
setcookie("theme", $theme, $options);
setcookie("filtre", $filtre, $options);
setcookie("nombre_taches", $nombre, $options);

// Retour à la page des préférences
header("Location: ../pages/preferences.php?succes=1");
exit;
?>
