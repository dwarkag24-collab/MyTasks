<?php

require_once "../includes/csrf.php";
require_once "../config/database.php";

verifierJetonCSRF();

// Vérifier la connexion
if (!isset($_SESSION["user_id"])) {
    header("Location: ../pages/connexion.php");
    exit;
}

// Accepter uniquement les formulaires POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/dashboard.php");
    exit;
}

// Récupérer les informations
$user_id = $_SESSION["user_id"];
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$title = trim($_POST["title"] ?? "");
$description = trim($_POST["description"] ?? "");
$priority = $_POST["priority"] ?? "";
$due_date = $_POST["due_date"] ?? "";
$categories = $_POST["categories"] ?? [];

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

$verification = mysqli_prepare(
    $connexion,
    "SELECT id FROM categories WHERE id = ?"
);

foreach ($categories as $categorie_id) {
    mysqli_stmt_bind_param($verification, "i", $categorie_id);
    mysqli_stmt_execute($verification);

    $resultat = mysqli_stmt_get_result($verification);

    if (!mysqli_fetch_assoc($resultat)) {
        mysqli_stmt_close($verification);
        die("Une catégorie sélectionnée est invalide.");
    }
}

mysqli_stmt_close($verification);

// Vérifier les informations
if (!$id || $id <= 0 || $title === "" || strlen($title) > 150) {
    die("Informations invalides.");
}

if (!in_array($priority, ["low", "medium", "high"], true)) {
    die("Priorité invalide.");
}

// Vérifier que la tâche appartient à l'utilisateur
$verification = mysqli_prepare(
    $connexion,
    "SELECT id FROM tasks WHERE id = ? AND user_id = ?"
);

mysqli_stmt_bind_param($verification, "ii", $id, $user_id);
mysqli_stmt_execute($verification);

$resultat = mysqli_stmt_get_result($verification);
$tache = mysqli_fetch_assoc($resultat);

mysqli_stmt_close($verification);

if (!$tache) {
    die("Tâche introuvable.");
}


// Commencer une transaction SQL
mysqli_begin_transaction($connexion);

try {

    // 1. Modifier les informations de la tâche
    $requete = mysqli_prepare(
        $connexion,
        "UPDATE tasks
         SET title = ?, description = ?, priority = ?,
             due_date = NULLIF(?, '')
         WHERE id = ? AND user_id = ?"
    );

    mysqli_stmt_bind_param(
        $requete,
        "ssssii",
        $title,
        $description,
        $priority,
        $due_date,
        $id,
        $user_id
    );

    if (!mysqli_stmt_execute($requete)) {
        throw new Exception("Erreur lors de la modification de la tâche.");
    }

    mysqli_stmt_close($requete);


    // 2. Supprimer les anciennes associations
    $suppression = mysqli_prepare(
        $connexion,
        "DELETE FROM task_categories WHERE task_id = ?"
    );

    mysqli_stmt_bind_param($suppression, "i", $id);

    if (!mysqli_stmt_execute($suppression)) {
        throw new Exception("Erreur lors de la suppression des anciennes catégories.");
    }

    mysqli_stmt_close($suppression);


    // 3. Enregistrer les nouvelles associations
    $association = mysqli_prepare(
        $connexion,
        "INSERT INTO task_categories (task_id, category_id)
         VALUES (?, ?)"
    );

    foreach ($categories as $categorie_id) {

        mysqli_stmt_bind_param(
            $association,
            "ii",
            $id,
            $categorie_id
        );

        if (!mysqli_stmt_execute($association)) {
            throw new Exception("Erreur lors de l'enregistrement des catégories.");
        }
    }

    mysqli_stmt_close($association);


    // 4. Valider toutes les modifications
    mysqli_commit($connexion);

    header("Location: ../pages/dashboard.php");
    exit;

} catch (Throwable $erreur) {

    // Annuler toutes les modifications en cas d'erreur
    mysqli_rollback($connexion);

    die("Une erreur est survenue pendant la modification.");
}
?>
