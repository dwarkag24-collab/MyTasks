
<?php

require_once "../includes/admin-auth.php";
require_once "../config/database.php";
require_once "../includes/csrf.php";
verifierJetonCSRF();

// Vérifier la méthode HTTP
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../admin/utilisateurs.php");
    exit;
}

// Récupérer les données
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$role = $_POST["role"] ?? "";

// Vérifier les données
if (!$id || $id <= 0 || !in_array($role, ["user", "admin"], true)) {
    header("Location: ../admin/utilisateurs.php?erreur=donnees");
    exit;
}

// Empêcher la modification de son propre rôle
if ($id === (int) $_SESSION["user_id"]) {
    header("Location: ../admin/utilisateurs.php?erreur=propre_compte");
    exit;
}

// Modifier le rôle
$requete = mysqli_prepare(
    $connexion,
    "UPDATE users SET role = ? WHERE id = ?"
);

mysqli_stmt_bind_param($requete, "si", $role, $id);
mysqli_stmt_execute($requete);

mysqli_stmt_close($requete);

header("Location: ../admin/utilisateurs.php?succes=role");
exit;

?>
