<?php
require_once "../includes/csrf.php";
require_once "../config/database.php";

// Vérifier la connexion
if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit;
}

// Vérifier l'identifiant de la tâche
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Identifiant de tâche invalide.");
}

// Récupérer uniquement une tâche appartenant à l'utilisateur
$user_id = $_SESSION["user_id"];

$requete = mysqli_prepare(
    $connexion,
    "SELECT * FROM tasks WHERE id = ? AND user_id = ?"
);

mysqli_stmt_bind_param($requete, "ii", $id, $user_id);
mysqli_stmt_execute($requete);

$resultat = mysqli_stmt_get_result($requete);
$tache = mysqli_fetch_assoc($resultat);

mysqli_stmt_close($requete);

if (!$tache) {
    die("Tâche introuvable.");
}

// Récupérer les catégories déjà associées
$requete_categories = mysqli_prepare(
    $connexion,
    "SELECT category_id
     FROM task_categories
     WHERE task_id = ?"
);

mysqli_stmt_bind_param($requete_categories, "i", $id);
mysqli_stmt_execute($requete_categories);

$resultat_categories = mysqli_stmt_get_result($requete_categories);

$categories_selectionnees = [];

while ($categorie = mysqli_fetch_assoc($resultat_categories)) {
    $categories_selectionnees[] = (int) $categorie["category_id"];
}

mysqli_stmt_close($requete_categories);

// Récupérer toutes les catégories disponibles
$requete_toutes_categories = mysqli_query(
    $connexion,
    "SELECT id, name FROM categories ORDER BY name"
);

if (!$requete_toutes_categories) {
    die("Impossible de récupérer les catégories.");
}

require_once "../includes/header.php";
?>

<section class="page-formulaire">
    <h1>Modifier une tâche</h1>
    <p>Modifie les informations de ta tâche.</p>

    <h2>Modifier ma tâche</h2>

    <form action="../actions/tache-modifier.php" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars(genererJetonCSRF()); ?>"
        >

        <input
            type="hidden"
            name="id"
            value="<?php echo (int) $tache['id']; ?>"
        >

        <label for="title">Titre</label>
        <input
            type="text"
            id="title"
            name="title"
            value="<?php echo htmlspecialchars($tache['title']); ?>"
            maxlength="150"
            required
        >

        <label for="description">Description</label>
        <textarea id="description" name="description"><?php
            echo htmlspecialchars($tache['description'] ?? '');
        ?></textarea>

        <label for="priority">Priorité</label>
        <select id="priority" name="priority">
            <option value="low" <?php if ($tache['priority'] === 'low') echo 'selected'; ?>>
                Basse
            </option>
            <option value="medium" <?php if ($tache['priority'] === 'medium') echo 'selected'; ?>>
                Moyenne
            </option>
            <option value="high" <?php if ($tache['priority'] === 'high') echo 'selected'; ?>>
                Haute
            </option>
        </select>

        <h3>Catégories</h3>

        <div class="liste-categories">
            <?php while ($categorie = mysqli_fetch_assoc($requete_toutes_categories)) : ?>
                <label class="categorie-option">
                    <input
                        type="checkbox"
                        name="categories[]"
                        value="<?php echo (int) $categorie["id"]; ?>"
                        <?php
                        echo in_array(
                            (int) $categorie["id"],
                            $categories_selectionnees,
                            true
                        ) ? "checked" : "";
                        ?>
                    >

                    <?php echo htmlspecialchars($categorie["name"]); ?>
                </label>
            <?php endwhile; ?>
        </div>

        <label for="due_date">Date limite</label>
        <input
            type="date"
            id="due_date"
            name="due_date"
            value="<?php echo htmlspecialchars($tache['due_date'] ?? ''); ?>"
        >

        <button type="submit">Enregistrer les modifications</button>
    </form>

    <p>
        <a href="dashboard.php">Retour au tableau de bord</a>
    </p>
</section>

<?php
mysqli_free_result($requete_toutes_categories);
require_once "../includes/footer.php";
?>
