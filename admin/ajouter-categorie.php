
<?php
require_once "../includes/admin-auth.php";
require_once "../includes/header.php";
require_once "../includes/csrf.php";
?>

<section class="page-formulaire">

    <h1>Ajouter une catégorie</h1>

    <p>Renseigne les informations de la nouvelle catégorie.</p>

    <form action="../actions/admin-categorie-ajouter.php" method="POST">
        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars(genererJetonCSRF()); ?>"
        >

        <label for="nom">Nom de la catégorie</label>
        <input
            type="text"
            id="nom"
            name="nom"
            maxlength="100"
            required
        >

        <label for="description">Description</label>
        <textarea
            id="description"
            name="description"
            rows="4"
        ></textarea>

        <button type="submit" class="bouton">
            Ajouter la catégorie
        </button>

    </form>

    <p>
        <a href="categories.php">Retour aux catégories</a>
    </p>

</section>

<?php require_once "../includes/footer.php"; ?>
