
<?php
require_once "../includes/admin-auth.php";
require_once "../config/database.php";
require_once "../includes/csrf.php";
verifierJetonCSRF();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../admin/categories.php");
    exit;
}

$nom = trim($_POST["nom"] ?? "");
$description = trim($_POST["description"] ?? "");

if ($nom === "" || strlen($nom) > 100) {
    header("Location: ../admin/ajouter-categorie.php?erreur=nom");
    exit;
}

// Vérifier si la catégorie existe déjà
$verification = mysqli_prepare(
    $connexion,
    "SELECT id FROM categories WHERE name = ?"
);

mysqli_stmt_bind_param($verification, "s", $nom);
mysqli_stmt_execute($verification);

$resultat = mysqli_stmt_get_result($verification);
$existe = mysqli_num_rows($resultat) > 0;

mysqli_stmt_close($verification);

if ($existe) {
    header("Location: ../admin/ajouter-categorie.php?erreur=existe");
    exit;
}

// Ajouter la catégorie
$requete = mysqli_prepare(
    $connexion,
    "INSERT INTO categories (name, description) VALUES (?, ?)"
);

mysqli_stmt_bind_param($requete, "ss", $nom, $description);

if (!mysqli_stmt_execute($requete)) {
    mysqli_stmt_close($requete);
    die("Impossible d'ajouter la catégorie.");
}

mysqli_stmt_close($requete);

header("Location: ../admin/categories.php?succes=ajout");
exit;
?>
