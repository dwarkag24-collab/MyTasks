
<?php
require_once "../includes/admin-auth.php";
require_once "../config/database.php";
require_once "../includes/csrf.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: categories.php");
    exit;
}

$requete = mysqli_prepare(
    $connexion,
    "SELECT id, name, description FROM categories WHERE id = ?"
);

mysqli_stmt_bind_param($requete, "i", $id);
mysqli_stmt_execute($requete);

$resultat = mysqli_stmt_get_result($requete);
$categorie = mysqli_fetch_assoc($resultat);

mysqli_stmt_close($requete);

if (!$categorie) {
    header("Location: categories.php");
    exit;
}

require_once "../includes/header.php";
?>

<section class="page-formulaire">

    <h1>Modifier une catégorie</h1>

    <form action="../actions/admin-categorie-modifier.php" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars(genererJetonCSRF()); ?>"
        >

        <input type="hidden" name="id"
               value="<?php echo (int) $categorie["id"]; ?>">

        <label for="nom">Nom de la catégorie</label>

        <input
            type="text"
            id="nom"
            name="nom"
            maxlength="100"
            value="<?php echo htmlspecialchars($categorie["name"]); ?>"
            required
        >

        <label for="description">Description</label>

        <textarea
            id="description"
            name="description"
            rows="4"
        ><?php echo htmlspecialchars($categorie["description"] ?? ""); ?></textarea>

        <button type="submit" class="bouton">
            Enregistrer les modifications
        </button>

    </form>

    <p><a href="categories.php">Retour aux catégories</a></p>

</section>

<?php require_once "../includes/footer.php"; ?>
