
<?php
require_once "../includes/csrf.php";
require_once "../config/database.php";

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit;
}

// Récupérer les informations de l'utilisateur
$user_id = $_SESSION["user_id"];

$requete = mysqli_prepare(
    $connexion,
    "SELECT name, prenom, email
     FROM users
     WHERE id = ?"
);

mysqli_stmt_bind_param($requete, "i", $user_id);
mysqli_stmt_execute($requete);

$resultat = mysqli_stmt_get_result($requete);
$utilisateur = mysqli_fetch_assoc($resultat);

mysqli_stmt_close($requete);

if (!$utilisateur) {
    die("Utilisateur introuvable.");
}

require_once "../includes/header.php";
?>

<section class="page-formulaire">
    <h1>Mon profil</h1>
    <p>Consulte et gère tes informations personnelles.</p>

    <?php if (isset($_GET["succes"]) && $_GET["succes"] == 1) : ?>
        <p class="message-succes">
            Votre profil a été modifié avec succès !
        </p>
    <?php endif; ?>

    <?php if (isset($_GET["mdp_succes"]) && $_GET["mdp_succes"] == 1) : ?>
        <p class="message-succes">
            Votre mot de passe a été modifié avec succès !
        </p>
    <?php endif; ?>

    <div class="carte-tache">
        <h2>Mes informations</h2>

        <p>
            <strong>Nom :</strong>
            <?php echo htmlspecialchars($utilisateur["name"]); ?>
        </p>

        <p>
            <strong>Prénom :</strong>
            <?php echo htmlspecialchars($utilisateur["prenom"]); ?>
        </p>

        <p>
            <strong>Email :</strong>
            <?php echo htmlspecialchars($utilisateur["email"]); ?>
        </p>
    </div>

    <h2>Modifier mes informations</h2>

    <form action="../actions/profil.php" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars(genererJetonCSRF()); ?>"
        >

        <label for="nom">Nom :</label>
        <input
            type="text"
            id="nom"
            name="nom"
            value="<?php echo htmlspecialchars($utilisateur["name"]); ?>"
            required
        >

        <label for="prenom">Prénom :</label>
        <input
            type="text"
            id="prenom"
            name="prenom"
            value="<?php echo htmlspecialchars($utilisateur["prenom"]); ?>"
            required
        >

        <label for="email">Adresse e-mail :</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?php echo htmlspecialchars($utilisateur["email"]); ?>"
            required
        >

        <button type="submit">
            Enregistrer les modifications
        </button>
    </form>
    <br>

    <h2>Modifier mon mot de passe</h2>

    <form action="../actions/mot-de-passe.php" method="POST">
        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars(genererJetonCSRF()); ?>"
        >

        <label for="ancien_mot_de_passe">Ancien mot de passe :</label>
        <input
            type="password"
            id="ancien_mot_de_passe"
            name="ancien_mot_de_passe"
            required
        >

        <label for="nouveau_mot_de_passe">Nouveau mot de passe :</label>
        <input
            type="password"
            id="nouveau_mot_de_passe"
            name="nouveau_mot_de_passe"
            minlength="8"
            required
        >

        <label for="confirmation">Confirmer le nouveau mot de passe :</label>
        <input
            type="password"
            id="confirmation"
            name="confirmation"
            minlength="8"
            required
        >

        <button type="submit">
            Modifier mon mot de passe
        </button>
    </form>
    <br>

    <section class="zone-dangereuse">
        <h2>Zone dangereuse</h2>

        <p>
            La suppression de ton compte est définitive.
            Tes tâches associées seront également supprimées.
        </p>

        <form
            action="../actions/supprimer-compte.php"
            method="POST"
            onsubmit="return confirm('Attention ! Voulez-vous vraiment supprimer votre compte ? Cette action est définitive.');"
        >
            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars(genererJetonCSRF()); ?>"
            >
            <button type="submit" class="bouton-suppression">
                Supprimer mon compte
            </button>
        </form>
    </section>

    <p>
        <a href="dashboard.php">Retour au tableau de bord</a>
    </p>
</section>

<?php require_once "../includes/footer.php"; ?>
