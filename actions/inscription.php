
<?php
require_once "../config/database.php";
require_once "../includes/smtp.php";

$message = "";
$inscription_reussie = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";

    if (empty($nom) || empty($prenom) || empty($email) || empty($mot_de_passe)) {
        $message = "Tous les champs sont obligatoires.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Adresse email invalide.";

    } elseif (strlen($mot_de_passe) < 8) {
        $message = "Le mot de passe doit contenir au moins 8 caractères.";

    } else {

        $verification = mysqli_prepare(
            $connexion,
            "SELECT id FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($verification, "s", $email);
        mysqli_stmt_execute($verification);

        $resultat = mysqli_stmt_get_result($verification);

        if (mysqli_num_rows($resultat) > 0) {

            $message = "Cette adresse email est déjà utilisée.";

        } else {

            $mot_de_passe_hash = password_hash(
                $mot_de_passe,
                PASSWORD_DEFAULT
            );

            $requete = mysqli_prepare(
                $connexion,
                "INSERT INTO users (name, prenom, email, password)
                 VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $requete,
                "ssss",
                $nom,
                $prenom,
                $email,
                $mot_de_passe_hash
            );

            if (mysqli_stmt_execute($requete)) {

                $inscription_reussie = true;

                $sujet = "Bienvenue sur MyTasks !";

                $contenu = "Bonjour " . $prenom . " " . $nom . " !

Bienvenue sur MyTasks.

Ton compte a été créé avec succès.

Tu peux maintenant te connecter à ton espace personnel
et commencer à organiser tes tâches.

À bientôt sur MyTasks !
L'équipe MyTasks";

                $email_envoye = envoyerEmail(
                    $email,
                    $sujet,
                    $contenu
                );

                if ($email_envoye) {
                    $message = "Votre compte a été créé avec succès ! Un email de bienvenue vous a été envoyé.";
                } else {
                    $message = "Votre compte a été créé avec succès, mais l'email de bienvenue n'a pas pu être envoyé.";
                }

            } else {
                $message = "Une erreur est survenue.";
            }

            mysqli_stmt_close($requete);
        }

        mysqli_stmt_close($verification);
    }
}

require_once "../includes/header.php";
?>

<div class="page-authentification">

    <h2>Résultat de l'inscription</h2>

    <p class="<?php echo $inscription_reussie ? 'message-succes' : 'message-erreur'; ?>">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <?php if ($inscription_reussie) : ?>

        <p>
            <a href="../pages/connexion.php">Se connecter à MyTasks</a>
        </p>

    <?php else : ?>

        <p>
            <a href="../pages/inscription.php">Retour au formulaire</a>
        </p>

    <?php endif; ?>

</div>

<?php require_once "../includes/footer.php"; ?>
