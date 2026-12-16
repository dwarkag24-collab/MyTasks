
<?php

require_once "../includes/admin-auth.php";
require_once "../config/database.php";
require_once "../includes/csrf.php";

// Récupérer tous les utilisateurs
$requete = mysqli_query(
    $connexion,
    "SELECT id, name, prenom, email, role, created_at
     FROM users
     ORDER BY id DESC"
);

if (!$requete) {
    die("Impossible de récupérer les utilisateurs.");
}

require_once "../includes/header.php";

?>

<section class="dashboard">

    <h1>Gestion des utilisateurs</h1>

    <p>Consulte les comptes enregistrés sur MyTasks.</p>

    <p>
        Nombre d'utilisateurs :
        <strong><?php echo mysqli_num_rows($requete); ?></strong>
    </p>

    <div class="tableau-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Date de création</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php while ($utilisateur = mysqli_fetch_assoc($requete)) : ?>

                    <tr>
                        <td>
                            <?php echo (int) $utilisateur["id"]; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($utilisateur["name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($utilisateur["prenom"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($utilisateur["email"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($utilisateur["role"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($utilisateur["created_at"]); ?>
                        </td>

                        <td>
                            <?php if ((int) $utilisateur["id"] !== (int) $_SESSION["user_id"]) : ?>

                                <form action="../actions/admin-role.php" method="POST">



                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?php echo htmlspecialchars(genererJetonCSRF()); ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?php echo (int) $utilisateur["id"]; ?>"
                                    >

                                    <select name="role">
                                        <option value="user"
                                            <?php if ($utilisateur["role"] === "user") echo "selected"; ?>>
                                            Utilisateur
                                        </option>

                                        <option value="admin"
                                            <?php if ($utilisateur["role"] === "admin") echo "selected"; ?>>
                                            Administrateur
                                        </option>
                                    </select>

                                    <button type="submit">Modifier le rôle</button>

                                </form>

                            <?php endif; ?>


                            <?php if ((int) $utilisateur["id"] !== (int) $_SESSION["user_id"]) : ?>

                                <form action="../actions/admin-utilisateur-supprimer.php"
                                    method="POST"
                                    onsubmit="return confirm('Veux-tu vraiment supprimer ce compte ?');">
                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?php echo htmlspecialchars(genererJetonCSRF()); ?>"
                                    >
                                    <input type="hidden" name="id"
                                        value="<?php echo (int) $utilisateur["id"]; ?>">

                                    <button type="submit" class="bouton-suppression">
                                        Supprimer
                                    </button>

                                </form>

                            <?php else : ?>

                                <span>Ton compte</span>

                            <?php endif; ?>
                        </td>
                    </tr>

                <?php endwhile; ?>

            </tbody>
        </table>
    </div>

    <p>
        <a href="index.php">Retour à l'administration</a>
    </p>

</section>

<?php
mysqli_free_result($requete);
require_once "../includes/footer.php";
?>
