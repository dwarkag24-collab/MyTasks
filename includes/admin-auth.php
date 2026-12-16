
<?php

// Vérifier que la session est active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {
    header("Location: /MyTasks/pages/connexion.php");
    exit;
}

// Vérifier que l'utilisateur est administrateur
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: /MyTasks/pages/dashboard.php?erreur=acces_refuse");
    exit;
}
