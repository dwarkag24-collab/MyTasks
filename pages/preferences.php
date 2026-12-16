<?php
require_once "../includes/csrf.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit;
}

// Récupérer les préférences enregistrées dans les cookies
$theme = $_COOKIE["theme"] ?? "clair";
$filtre = $_COOKIE["filtre"] ?? "toutes";
$nombre = $_COOKIE["nombre_taches"] ?? "5";

// Vérifier les valeurs autorisées
if (!in_array($theme, ["clair", "sombre"], true)) {
    $theme = "clair";
}

if (!in_array($filtre, ["toutes", "todo", "in_progress", "done"], true)) {
    $filtre = "toutes";
}

if (!in_array($nombre, ["5", "10", "20"], true)) {
    $nombre = "5";
}

require_once "../includes/header.php";
?>

<section class="page-formulaire">
    <h1>Mes préférences</h1>
    <p>Personnalise ton expérience MyTasks.</p>

    <?php if (isset($_GET["succes"])): ?>
        <p class="message-succes">
            Tes préférences ont été enregistrées avec succès !
        </p>
    <?php endif; ?>

    <?php if (isset($_GET["reinitialise"])): ?>
        <p class="message-succes">
            Tes préférences ont été réinitialisées !
        </p>
    <?php endif; ?>

    <h2>Personnalisation</h2>

    <form action="../actions/preferences.php" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars(genererJetonCSRF()); ?>"
        >

        <label for="theme">Thème :</label>
        <select id="theme" name="theme">
            <option value="clair" <?php echo $theme === "clair" ? "selected" : ""; ?>>
                Clair
            </option>
            <option value="sombre" <?php echo $theme === "sombre" ? "selected" : ""; ?>>
                Sombre
            </option>
        </select>

        <label for="filtre">Filtre préféré :</label>
        <select id="filtre" name="filtre">
            <option value="toutes" <?php echo $filtre === "toutes" ? "selected" : ""; ?>>
                Toutes les tâches
            </option>
            <option value="todo" <?php echo $filtre === "todo" ? "selected" : ""; ?>>
                À faire
            </option>
            <option value="in_progress" <?php echo $filtre === "in_progress" ? "selected" : ""; ?>>
                En cours
            </option>
            <option value="done" <?php echo $filtre === "done" ? "selected" : ""; ?>>
                Terminées
            </option>
        </select>

        <label for="nombre_taches">Nombre de tâches par page :</label>
        <select id="nombre_taches" name="nombre_taches">
            <option value="5" <?php echo $nombre === "5" ? "selected" : ""; ?>>
                5
            </option>
            <option value="10" <?php echo $nombre === "10" ? "selected" : ""; ?>>
                10
            </option>
            <option value="20" <?php echo $nombre === "20" ? "selected" : ""; ?>>
                20
            </option>
        </select>

        <button type="submit">
            Enregistrer mes préférences
        </button>
    </form>
    <br>

    <section class="zone-dangereuse">
        <h2>Réinitialiser les préférences</h2>
        <p>Cette action remettra les préférences aux valeurs par défaut.</p>

        <form action="../actions/preferences.php" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars(genererJetonCSRF()); ?>"
            >
            <input type="hidden" name="action" value="reinitialiser">

            <button type="submit" class="bouton-suppression">
                Réinitialiser mes préférences
            </button>
        </form>
    </section>
    <br>

    <p>
        <a href="dashboard.php">Retour au tableau de bord</a>
    </p>
</section>

<?php require_once "../includes/footer.php"; ?>
