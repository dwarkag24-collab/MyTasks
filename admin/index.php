
<?php

require_once "../includes/admin-auth.php";
require_once "../includes/header.php";

?>

<section class="dashboard">

    <h1>Administration MyTasks</h1>

    <p>Bienvenue dans ton espace administrateur.</p>

    <h2>Gestion de l'application</h2>

    <div class="carte-tache">
        <h3>Gestion des utilisateurs</h3>
        <p>Consulter et gérer les comptes utilisateurs.</p>
        <a href="utilisateurs.php">Gérer les utilisateurs</a>
    </div>

    <div class="carte-tache">
        <h3>Gestion des catégories</h3>
        <p>Ajouter, modifier et supprimer des catégories.</p>
        <a href="categories.php">Gérer les catégories</a>
    </div>

    <div class="carte-tache">
        <h3>Gestion des tâches</h3>
        <p>Consulter et gérer les tâches enregistrées.</p>
        <a href="taches.php">Gérer les tâches</a>
    </div>

    <p>
        <a href="../pages/dashboard.php">Retour au tableau de bord</a>
    </p>

</section>

<?php require_once "../includes/footer.php"; ?>
