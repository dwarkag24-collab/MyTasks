
<?php

require_once "../includes/csrf.php";
require_once "../config/database.php";

verifierJetonCSRF();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {
    header("Location: ../pages/connexion.php");
    exit;
}

// Accepter uniquement les requêtes POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/dashboard.php");
    exit;
}

// Récupérer les informations
$user_id = $_SESSION["user_id"];
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

// Vérifier l'identifiant
if (!$id || $id <= 0) {
    die("Identifiant invalide.");
}

// Supprimer uniquement une tâche appartenant à l'utilisateur
$requete = mysqli_prepare(
    $connexion,
    "DELETE FROM tasks WHERE id = ? AND user_id = ?"
);

mysqli_stmt_bind_param($requete, "ii", $id, $user_id);

if (mysqli_stmt_execute($requete)) {
    mysqli_stmt_close($requete);

    header("Location: ../pages/dashboard.php");
    exit;
}

mysqli_stmt_close($requete);

die("Une erreur est survenue pendant la suppression.");

?>
