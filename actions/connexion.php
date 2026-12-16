
<?php

session_start();

require_once "../config/database.php";

// Vérifier que le formulaire a été envoyé
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/connexion.php");
    exit;
}

// Récupérer les informations du formulaire
$email = trim($_POST["email"] ?? "");
$mot_de_passe = $_POST["mot_de_passe"] ?? "";

// Vérifier les champs
if (empty($email) || empty($mot_de_passe)) {
    header("Location: ../pages/connexion.php?erreur=champs");
    exit;
}

// Rechercher l'utilisateur
$requete = mysqli_prepare(
    $connexion,
    "SELECT id, name, prenom, email, password, role
     FROM users
     WHERE email = ?"
);

mysqli_stmt_bind_param($requete, "s", $email);
mysqli_stmt_execute($requete);

$resultat = mysqli_stmt_get_result($requete);
$utilisateur = mysqli_fetch_assoc($resultat);

mysqli_stmt_close($requete);

// Vérifier le mot de passe
if ($utilisateur && password_verify($mot_de_passe, $utilisateur["password"])) {

    // Régénérer l'identifiant de session
    session_regenerate_id(true);

    // Enregistrer les informations de session
    $_SESSION["user_id"] = $utilisateur["id"];
    $_SESSION["nom"] = $utilisateur["name"];
    $_SESSION["prenom"] = $utilisateur["prenom"];
    $_SESSION["email"] = $utilisateur["email"];
    $_SESSION["role"] = $utilisateur["role"];

    // Rediriger vers le tableau de bord
    header("Location: ../pages/dashboard.php");
    exit;

} else {

    header("Location: ../pages/connexion.php?erreur=identifiants");
    exit;
}

?>
