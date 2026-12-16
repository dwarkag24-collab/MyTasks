
<?php
require_once "../includes/admin-auth.php";
require_once "../config/database.php";
require_once "../includes/csrf.php";

$requete = mysqli_query(
    $connexion,
    "SELECT
        t.id,
        t.title,
        t.description,
        t.status,
        t.priority,
        t.due_date,
        u.name,
        u.prenom,
        u.email,
        GROUP_CONCAT(c.name ORDER BY c.name SEPARATOR ', ') AS categories
    FROM tasks t
    INNER JOIN users u ON t.user_id = u.id
    LEFT JOIN task_categories tc ON t.id = tc.task_id
    LEFT JOIN categories c ON tc.category_id = c.id
    GROUP BY t.id
    ORDER BY t.created_at DESC"
);

if (!$requete) {
    die("Impossible de récupérer les tâches.");
}

require_once "../includes/header.php";
?>

<section class="dashboard">

    <h1>Gestion des tâches</h1>

    <p>Consulte toutes les tâches enregistrées sur MyTasks.</p>

    <p>
        Nombre de tâches :
        <strong><?php echo mysqli_num_rows($requete); ?></strong>
    </p>

    <div class="tableau-responsive">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Utilisateur</th>
                    <th>Email</th>
                    <th>Statut</th>
                    <th>Priorité</th>
                    <th>Date limite</th>
                    <th>Catégories</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php while ($tache = mysqli_fetch_assoc($requete)) : ?>

                    <tr>
                        <td><?php echo (int) $tache["id"]; ?></td>

                        <td><?php echo htmlspecialchars($tache["title"]); ?></td>

                        <td>
                            <?php
                            echo htmlspecialchars($tache["prenom"] . " " . $tache["name"]);
                            ?>
                        </td>

                        <td><?php echo htmlspecialchars($tache["email"]); ?></td>

                        <td><?php echo htmlspecialchars($tache["status"]); ?></td>

                        <td><?php echo htmlspecialchars($tache["priority"]); ?></td>

                        <td>
                            <?php echo htmlspecialchars($tache["due_date"] ?? "Aucune"); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($tache["categories"] ?? "Aucune"); ?>
                        </td>

                        <td>
                            <form action="../actions/admin-tache-supprimer.php"
                                method="POST"
                                onsubmit="return confirm('Veux-tu vraiment supprimer cette tâche ?');">

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?php echo htmlspecialchars(genererJetonCSRF()); ?>"
                                >

                                <input type="hidden" name="id"
                                    value="<?php echo (int) $tache["id"]; ?>">

                                <button type="submit" class="bouton-suppression">
                                    Supprimer
                                </button>

                            </form>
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
