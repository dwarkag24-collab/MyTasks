
<?php

// Charger la configuration privée
$config = require __DIR__ . "/config.local.php";

// Récupérer les paramètres
$serveur = $config["serveur"];
$utilisateur = $config["utilisateur"];
$mot_de_passe = $config["mot_de_passe"];
$base_de_donnees = $config["base_de_donnees"];

// Connexion à MariaDB
$connexion = mysqli_connect(
    $serveur,
    $utilisateur,
    $mot_de_passe,
    $base_de_donnees
);

// Vérification de la connexion
if (!$connexion) {
    die("Erreur de connexion à la base de données.");
}

// Encodage des caractères
mysqli_set_charset($connexion, "utf8mb4");

?>
