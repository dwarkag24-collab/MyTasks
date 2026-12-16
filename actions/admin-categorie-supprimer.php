
<?php
require_once "../includes/admin-auth.php";
require_once "../config/database.php";
require_once "../includes/csrf.php";
verifierJetonCSRF();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../admin/categories.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: ../admin/categories.php?erreur=donnees");
    exit;
}

$requete = mysqli_prepare(
    $connexion,
    "DELETE FROM categories WHERE id = ?"
);

if (!$requete) {
    die("Impossible de préparer la suppression.");
}

mysqli_stmt_bind_param($requete, "i", $id);

if (!mysqli_stmt_execute($requete)) {
    mysqli_stmt_close($requete);
    die("Impossible de supprimer cette catégorie.");
}

mysqli_stmt_close($requete);

header("Location: ../admin/categories.php?succes=suppression");
exit;
?>
