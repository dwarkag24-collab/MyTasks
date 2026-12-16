
<?php

$titre = "MyTasks";
$message = "Organise tes tâches simplement et efficacement.";

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titre; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <h1><?php echo $titre; ?></h1>
        <p>Ton gestionnaire de tâches personnel</p>
    </header>

    <main>
        <h2>Bienvenue sur <?php echo $titre; ?> !</h2>

        <p><?php echo $message; ?></p>

        <div class="boutons-accueil">
            <a href="pages/connexion.php" class="bouton">
                Se connecter
            </a>

            <a href="pages/inscription.php" class="bouton bouton-secondaire">
                Créer un compte
            </a>
        </div>
    </main>

</body>
</html>
