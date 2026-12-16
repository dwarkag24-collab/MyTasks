
<?php
require_once "../includes/csrf.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit;
}

require_once "../config/database.php";

// Récupérer toutes les catégories
$requete_categories = mysqli_query(
    $connexion,
    "SELECT id, name FROM categories ORDER BY name ASC"
);

if (!$requete_categories) {
    die("Impossible de récupérer les catégories.");
}

require_once "../includes/header.php";
?>

<section class="page-formulaire">
    <h1>Ajouter une nouvelle tâche</h1>
    <p>Organise ton travail en créant une tâche.</p>

    <h2>Créer une tâche</h2>

    <form action="../actions/tache-ajouter.php" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars(genererJetonCSRF()); ?>"
        >

        <label for="title">Titre de la tâche</label>
        <input
            type="text"
            id="title"
            name="title"
            required
            maxlength="150"
        >

        <label for="description">Description</label>
        <textarea id="description" name="description"></textarea>

        <label for="priority">Priorité</label>
        <select id="priority" name="priority">
            <option value="low">Basse</option>
            <option value="medium" selected>Moyenne</option>
            <option value="high">Haute</option>
        </select>

        <label for="due_date">Date limite</label>
        <input type="date" id="due_date" name="due_date">

        <label>Catégories</label>

        <div class="liste-categories">
            <?php while ($categorie = mysqli_fetch_assoc($requete_categories)): ?>
                <label class="categorie-option">
                    <input
                        type="checkbox"
                        name="categories[]"
                        value="<?php echo (int) $categorie['id']; ?>"
                    >
                    <?php echo htmlspecialchars($categorie['name']); ?>
                </label>
            <?php endwhile; ?>
        </div>

        <button type="submit">Enregistrer la tâche</button>
    </form>

    <p>
        <a href="dashboard.php">Retour au tableau de bord</a>
    </p>
</section>

<?php
mysqli_free_result($requete_categories);
require_once "../includes/footer.php";
?>
