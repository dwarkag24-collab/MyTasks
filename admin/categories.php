
<?php
require_once "../includes/admin-auth.php";
require_once "../config/database.php";
require_once "../includes/csrf.php";

$requete = mysqli_query(
    $connexion,
    "SELECT id, name, description FROM categories ORDER BY name ASC"
);

if (!$requete) {
    die("Impossible de récupérer les catégories.");
}

require_once "../includes/header.php";
?>

<section class="dashboard">

    <h1>Gestion des catégories</h1>

    <p>Consulte et gère les catégories de MyTasks.</p>

    <p>
        Nombre de catégories :
        <strong><?php echo mysqli_num_rows($requete); ?></strong>
    </p>

    <p>
        <a href="ajouter-categorie.php" class="bouton">
            Ajouter une catégorie
        </a>
    </p>

    <div class="tableau-responsive">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php while ($categorie = mysqli_fetch_assoc($requete)) : ?>

                    <tr>
                        <td>
                            <?php echo (int) $categorie["id"]; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($categorie["name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($categorie["description"] ?? ""); ?>
                        </td>

                        <td>
                            <td>
                                <a href="modifier-categorie.php?id=<?php echo (int) $categorie["id"]; ?>">
                                    Modifier
                                </a>

                                <form action="../actions/admin-categorie-supprimer.php"
                                    method="POST"
                                    onsubmit="return confirm('Veux-tu vraiment supprimer cette catégorie ?');">

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?php echo htmlspecialchars(genererJetonCSRF()); ?>"
                                    >

                                    <input type="hidden" name="id"
                                        value="<?php echo (int) $categorie["id"]; ?>">

                                    <button type="submit" class="bouton-suppression">
                                        Supprimer
                                    </button>

                                </form>
                            </td>
                        </td>
                    </tr>

                <?php endwhile; ?>

            </tbody>
        </table>

    </div>

    <p>
        <a href="index.php">Retour à l'administration</a>
    </p>

</section>

<?php
mysqli_free_result($requete);
require_once "../includes/footer.php";
?>
