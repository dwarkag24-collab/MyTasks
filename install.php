
<?php


// Connexion à la base de données
require_once "config/database.php";

// Vérifier si l'installation a déjà été effectuée
$verification = mysqli_query(
    $connexion,
    "SHOW TABLES LIKE 'users'"
);

if ($verification && mysqli_num_rows($verification) > 0) {
    http_response_code(403);
    exit("Installation déjà effectuée. Accès interdit.");
}


// Création de la table users
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";

// Création de la table tasks
$sql_tasks = "CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    status ENUM('todo','in_progress','done') DEFAULT 'todo',
    priority ENUM('low','medium','high') DEFAULT 'medium',
    due_date DATE DEFAULT NULL,
    reminder_sent_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB";

// Création de la table categories
$sql_categories = "CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
) ENGINE=InnoDB";

// Création de la table de liaison
$sql_task_categories = "CREATE TABLE IF NOT EXISTS task_categories (
    task_id INT NOT NULL,
    category_id INT NOT NULL,
    PRIMARY KEY (task_id, category_id),
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB";

// Exécution des créations de tables
$tables = [
    $sql_users,
    $sql_tasks,
    $sql_categories,
    $sql_task_categories
];

foreach ($tables as $sql) {
    if (!mysqli_query($connexion, $sql)) {
        die("Erreur pendant l'installation : " . htmlspecialchars(mysqli_error($connexion)));
    }
}

// Catégories initiales
$categories = [
    "Études",
    "Travail",
    "Personnel",
    "Sport",
    "Autres"
];

foreach ($categories as $nom) {
    $requete = mysqli_prepare(
        $connexion,
        "INSERT IGNORE INTO categories (name) VALUES (?)"
    );

    mysqli_stmt_bind_param($requete, "s", $nom);
    mysqli_stmt_execute($requete);
    mysqli_stmt_close($requete);
}

echo "Installation de MyTasks terminée avec succès !";

?>
