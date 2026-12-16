
<?php
require_once "../includes/header.php";
?>

<div class="page-authentification">

    <h2>Connexion à MyTasks</h2>

    <?php if (isset($_GET["erreur"])) : ?>

        <p class="message-erreur">
            <?php
            if ($_GET["erreur"] === "identifiants") {
                echo "Email ou mot de passe incorrect.";
            } elseif ($_GET["erreur"] === "champs") {
                echo "Veuillez remplir tous les champs.";
            }
            ?>
        </p>

    <?php endif; ?>

    <form method="POST" action="../actions/connexion.php">

        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required>

        <label for="mot_de_passe">Mot de passe :</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>

        <button type="submit">Se connecter</button>

    </form>

    <p>
        Pas encore de compte ?
        <a href="inscription.php">Créer un compte</a>
    </p>

</div>

<?php require_once "../includes/footer.php"; ?>
