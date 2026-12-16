<?php
require_once "../includes/csrf.php";

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit;
}

require_once "../config/database.php";

// Récupérer l'identifiant de l'utilisateur
$user_id = (int) $_SESSION["user_id"];

// Lire et vérifier les préférences enregistrées dans les cookies
$filtre = $_COOKIE["filtre"] ?? "toutes";
$nombre = $_COOKIE["nombre_taches"] ?? "5";

$filtres_autorises = ["toutes", "todo", "in_progress", "done"];
$nombres_autorises = ["5", "10", "20"];

if (!in_array($filtre, $filtres_autorises, true)) {
    $filtre = "toutes";
}

if (!in_array($nombre, $nombres_autorises, true)) {
    $nombre = "5";
}

$nombre = (int) $nombre;

// Compter toutes les tâches de l'utilisateur
$requete = mysqli_prepare(
    $connexion,
    "SELECT COUNT(*) AS total
     FROM tasks
     WHERE user_id = ?"
);

mysqli_stmt_bind_param($requete, "i", $user_id);
mysqli_stmt_execute($requete);

$resultat = mysqli_stmt_get_result($requete);
$statistiques = mysqli_fetch_assoc($resultat);

$total_taches = (int) $statistiques["total"];

mysqli_stmt_close($requete);

// Préparer la récupération des tâches
$sql = "SELECT
            t.id,
            t.title,
            t.description,
            t.status,
            t.priority,
            t.due_date,
            GROUP_CONCAT(c.name ORDER BY c.name SEPARATOR ', ') AS categories
        FROM tasks t
        LEFT JOIN task_categories tc ON tc.task_id = t.id
        LEFT JOIN categories c ON c.id = tc.category_id
        WHERE t.user_id = ?";

// Ajouter le filtre si nécessaire
if ($filtre !== "toutes") {
    $sql .= " AND t.status = ?";
}

$sql .= " GROUP BY t.id
          ORDER BY t.created_at DESC
          LIMIT ?";

$requete = mysqli_prepare($connexion, $sql);

if ($filtre === "toutes") {
    mysqli_stmt_bind_param($requete, "ii", $user_id, $nombre);
} else {
    mysqli_stmt_bind_param($requete, "isi", $user_id, $filtre, $nombre);
}

mysqli_stmt_execute($requete);

$resultat_taches = mysqli_stmt_get_result($requete);

// Préparer le libellé du filtre
$libelles_filtres = [
    "toutes" => "Toutes les tâches",
    "todo" => "À faire",
    "in_progress" => "En cours",
    "done" => "Terminées"
];

require_once "../includes/header.php";
?>

<section class="dashboard">

    <h1>
        Bonjour
        <?php echo htmlspecialchars($_SESSION["prenom"]); ?> !
    </h1>

    <p>Bienvenue dans ton espace personnel.</p>

    <p>
        Nombre total de tâches : <strong><?php echo $total_taches; ?></strong>
    </p>

    <h2>Mes tâches</h2>

    <p>
        Filtre actuel :
        <strong><?php echo htmlspecialchars($libelles_filtres[$filtre]); ?></strong>
    </p>

    <p>
        Nombre maximum de tâches affichées :
        <strong><?php echo $nombre; ?></strong>
    </p>

    <p>
        <a href="ajouter-tache.php">+ Ajouter une tâche</a>
    </p>

    <?php if (mysqli_num_rows($resultat_taches) > 0): ?>

        <?php while ($tache = mysqli_fetch_assoc($resultat_taches)): ?>

            <div class="carte-tache">

                <h3>
                    <?php echo htmlspecialchars($tache["title"]); ?>
                </h3>

                <p>
                    <?php echo htmlspecialchars($tache["description"] ?? ""); ?>
                </p>

                <form action="../actions/tache-statut.php" method="POST">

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

                    <label for="status-<?php echo (int) $tache['id']; ?>">
                        Statut :
                    </label>

                    <select
                        name="status"
                        id="status-<?php echo (int) $tache['id']; ?>"
                        onchange="this.form.submit()"
                    >
                        <option value="todo" <?php if ($tache['status'] === 'todo') echo 'selected'; ?>>
                            À faire
                        </option>

                        <option value="in_progress" <?php if ($tache['status'] === 'in_progress') echo 'selected'; ?>>
                            En cours
                        </option>

                        <option value="done" <?php if ($tache['status'] === 'done') echo 'selected'; ?>>
                            Terminée
                        </option>
                    </select>
                </form>

                <p>
                    Priorité :
                    <?php echo htmlspecialchars($tache["priority"]); ?>
                </p>

                <p>
                    <strong>Catégories :</strong>
                    <?php echo htmlspecialchars($tache["categories"] ?? "Aucune catégorie"); ?>
                </p>

                <p>
                    Date limite :
                    <?php echo htmlspecialchars($tache["due_date"] ?? "Non définie"); ?>
                </p>

                <a href="modifier-tache.php?id=<?php echo (int) $tache['id']; ?>">
                    Modifier
                </a>

                <form
                    action="../actions/tache-supprimer.php"
                    method="POST"
                    onsubmit="return confirm('Veux-tu vraiment supprimer cette tâche ?');"
                >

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

                    <button type="submit">Supprimer</button>
                </form>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>Aucune tâche ne correspond à ce filtre.</p>

    <?php endif; ?>

    <?php mysqli_stmt_close($requete); ?>

    <p>
        Connecté avec :
        <?php echo htmlspecialchars($_SESSION["email"]); ?>
    </p>

    <p>
        <a href="../actions/deconnexion.php">Se déconnecter</a>
    </p>

</section>

<?php require_once "../includes/footer.php"; ?>
