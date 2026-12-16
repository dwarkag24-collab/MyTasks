
<?php
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $email = trim($_POST["email"]);
    $mot_de_passe = $_POST["mot_de_passe"];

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
                $message = "Votre compte a été créé avec succès !";
            } else {
                $message = "Une erreur est survenue.";
            }

            mysqli_stmt_close($requete);
        }

        mysqli_stmt_close($verification);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - MyTasks</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <main>
        <h2>Créer un compte</h2>

        <?php if (!empty($message)) : ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <form method="POST" action="../actions/inscription.php">

            <label>Nom :</label>
            <input type="text" name="nom" required>
            <label>Prénom :</label>
            <input type="text" name="prenom" required>

            <label>Email :</label>
            <input type="email" name="email" required>

            <label>Mot de passe :</label>
            <input type="password" name="mot_de_passe" required>

            <button type="submit">Créer mon compte</button>

        </form>
    </main>

</body>
</html>
