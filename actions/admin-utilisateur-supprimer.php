
<?php
require_once "../includes/admin-auth.php";
require_once "../config/database.php";
require_once "../includes/csrf.php";
verifierJetonCSRF();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../admin/utilisateurs.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: ../admin/utilisateurs.php?erreur=donnees");
    exit;
}

// Empêcher la suppression de son propre compte
if ($id === (int) $_SESSION["user_id"]) {
    header("Location: ../admin/utilisateurs.php?erreur=propre_compte");
    exit;
}

$requete = mysqli_prepare(
    $connexion,
    "DELETE FROM users WHERE id = ?"
);

if (!$requete) {
    die("Impossible de préparer la suppression.");
}

mysqli_stmt_bind_param($requete, "i", $id);

if (!mysqli_stmt_execute($requete)) {
    mysqli_stmt_close($requete);
    die("Impossible de supprimer cet utilisateur.");
}

mysqli_stmt_close($requete);

header("Location: ../admin/utilisateurs.php?succes=suppression");
exit;
?>
