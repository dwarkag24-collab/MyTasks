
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
$nom = trim($_POST["nom"] ?? "");
$description = trim($_POST["description"] ?? "");

if (!$id || $id <= 0 || $nom === "" || strlen($nom) > 100) {
    header("Location: ../admin/categories.php?erreur=donnees");
    exit;
}

// Vérifier que la catégorie existe
$verification = mysqli_prepare(
    $connexion,
    "SELECT id FROM categories WHERE id = ?"
);

mysqli_stmt_bind_param($verification, "i", $id);
mysqli_stmt_execute($verification);

$resultat = mysqli_stmt_get_result($verification);
$existe = mysqli_num_rows($resultat) > 0;

mysqli_stmt_close($verification);

if (!$existe) {
    header("Location: ../admin/categories.php?erreur=introuvable");
    exit;
}

// Vérifier que le nom n'est pas déjà utilisé
$verification = mysqli_prepare(
    $connexion,
    "SELECT id FROM categories WHERE name = ? AND id != ?"
);

mysqli_stmt_bind_param($verification, "si", $nom, $id);
mysqli_stmt_execute($verification);

$resultat = mysqli_stmt_get_result($verification);
$nom_existe = mysqli_num_rows($resultat) > 0;

mysqli_stmt_close($verification);

if ($nom_existe) {
    header("Location: ../admin/modifier-categorie.php?id=" . $id . "&erreur=existe");
    exit;
}

// Modifier la catégorie
$requete = mysqli_prepare(
    $connexion,
    "UPDATE categories SET name = ?, description = ? WHERE id = ?"
);

mysqli_stmt_bind_param($requete, "ssi", $nom, $description, $id);

if (!mysqli_stmt_execute($requete)) {
    mysqli_stmt_close($requete);
    die("Impossible de modifier la catégorie.");
}

mysqli_stmt_close($requete);

header("Location: ../admin/categories.php?succes=modification");
exit;
?>
