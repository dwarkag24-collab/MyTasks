
<?php
// Démarrer la session uniquement si elle n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Récupérer le thème choisi dans le cookie
$theme = $_COOKIE["theme"] ?? "clair";

// Sécurité : vérifier que le thème est autorisé
if (!in_array($theme, ["clair", "sombre"], true)) {
    $theme = "clair";
}
?>

<!DOCTYPE html>
<html lang="fr" class="<?= htmlspecialchars($theme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyTasks</title>
    <link rel="stylesheet" href="/MyTasks/assets/css/style.css">
</head>
<body>

<header class="entete">
    <a href="/MyTasks/index.php" class="logo">MyTasks</a>

    <?php if (isset($_SESSION["user_id"])): ?>
        <nav>
            <a href="/MyTasks/pages/dashboard.php">Tableau de bord</a>
            <a href="/MyTasks/pages/preferences.php">Préférences</a>
            <a href="/MyTasks/pages/profil.php">Mon profil</a>
        </nav>
    <?php endif; ?>
</header>

<main class="conteneur">
