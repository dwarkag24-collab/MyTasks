
<?php

require_once "../config/database.php";
require_once "../includes/csrf.php";
verifierJetonCSRF();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {
    header("Location: ../pages/connexion.php");
    exit;
}

// Vérifier que le formulaire a été envoyé
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/ajouter-tache.php");
    exit;
}

// Récupérer les informations du formulaire
$user_id = $_SESSION["user_id"];
$title = trim($_POST["title"] ?? "");
$description = trim($_POST["description"] ?? "");
$priority = $_POST["priority"] ?? "medium";
$due_date = $_POST["due_date"] ?? "";

$categories = $_POST["categories"] ?? [];

// Vérifier que les catégories sont des identifiants valides
if (!is_array($categories)) {
    die("Sélection de catégories invalide.");
}

$categories = array_unique($categories);

foreach ($categories as $categorie_id) {
    if (
        !is_string($categorie_id) ||
        !ctype_digit($categorie_id) ||
        (int)$categorie_id <= 0
    ) {
        die("Identifiant de catégorie invalide.");
    }
}

$categories = array_map("intval", $categories);


if (!empty($categories)) {

    $verification = mysqli_prepare(
        $connexion,
        "SELECT id FROM categories WHERE id = ?"
    );

    foreach ($categories as $categorie_id) {

        mysqli_stmt_bind_param(
            $verification,
            "i",
            $categorie_id
        );

        mysqli_stmt_execute($verification);

        $resultat = mysqli_stmt_get_result($verification);

        if (!mysqli_fetch_assoc($resultat)) {
            mysqli_stmt_close($verification);
            die("Une catégorie sélectionnée est invalide.");
        }
    }

    mysqli_stmt_close($verification);
}


// Vérifier le titre
if ($title === "" || strlen($title) > 150) {
    die("Le titre est obligatoire et ne doit pas dépasser 150 caractères.");
}

// Vérifier la priorité
if (!in_array($priority, ["low", "medium", "high"], true)) {
    die("Priorité invalide.");
}

// Préparer la requête SQL
$requete = mysqli_prepare(
    $connexion,
    "INSERT INTO tasks (user_id, title, description, priority, due_date)
     VALUES (?, ?, ?, ?, NULLIF(?, ''))"
);

// Associer les valeurs
mysqli_stmt_bind_param(
    $requete,
    "issss",
    $user_id,
    $title,
    $description,
    $priority,
    $due_date
);

// Exécuter la requête

if (mysqli_stmt_execute($requete)) {

    // Récupérer l'identifiant de la tâche créée
    $task_id = mysqli_insert_id($connexion);

    mysqli_stmt_close($requete);

    // Enregistrer les catégories sélectionnées
    if (!empty($categories)) {

        $association = mysqli_prepare(
            $connexion,
            "INSERT INTO task_categories (task_id, category_id)
             VALUES (?, ?)"
        );

        foreach ($categories as $categorie_id) {

            mysqli_stmt_bind_param(
                $association,
                "ii",
                $task_id,
                $categorie_id
            );

            if (!mysqli_stmt_execute($association)) {
                mysqli_stmt_close($association);
                die("Erreur lors de l'enregistrement des catégories.");
            }
        }

        mysqli_stmt_close($association);
    }

    header("Location: ../pages/dashboard.php");
    exit;

} else {

    mysqli_stmt_close($requete);
    die("Une erreur est survenue lors de l'enregistrement.");

}


?>
