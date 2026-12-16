
<?php
require_once "../includes/admin-auth.php";
require_once "../includes/smtp.php";

$resultat_envoi = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $destinataire = $_SESSION["email"];

    $sujet = "Test de MyTasks";

    $message = "Bonjour !

Ceci est un email de test envoyé depuis MyTasks avec Brevo.

La configuration SMTP fonctionne correctement.

À bientôt !
L'équipe MyTasks";

    $resultat_envoi = envoyerEmail(
        $destinataire,
        $sujet,
        $message
    );
}

require_once "../includes/header.php";
?>

<section class="page-formulaire">

    <h1>Test des emails MyTasks</h1>

    <p>
        Un email de test sera envoyé à :
        <strong><?php echo htmlspecialchars($_SESSION["email"]); ?></strong>
    </p>

    <?php if ($resultat_envoi === true) : ?>

        <p class="message-succes">
            Le serveur SMTP a accepté l'email !
            Vérifie ta boîte de réception.
        </p>

    <?php elseif ($resultat_envoi === false) : ?>

        <p class="message-erreur">
            L'envoi a échoué. Vérifie la configuration SMTP.
        </p>

    <?php endif; ?>

    <form method="POST">

        <button type="submit" class="bouton">
            Envoyer un email de test
        </button>

    </form>

    <p>
        <a href="dashboard.php">Retour au tableau de bord</a>
    </p>

</section>

<?php require_once "../includes/footer.php"; ?>
