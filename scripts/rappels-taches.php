
<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/smtp.php";

// Récupérer les tâches non terminées
// dont la date limite est aujourd'hui ou demain.
// Un seul rappel est envoyé par tâche.

$requete = mysqli_prepare(
    $connexion,
    "SELECT
        tasks.id,
        tasks.title,
        tasks.due_date,
        users.email,
        users.prenom,
        users.name
     FROM tasks
     INNER JOIN users ON tasks.user_id = users.id
     WHERE tasks.status != 'done'
     AND tasks.due_date IS NOT NULL
     AND tasks.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 1 DAY)
     AND tasks.reminder_sent_at IS NULL"
);

mysqli_stmt_execute($requete);

$resultat = mysqli_stmt_get_result($requete);

while ($tache = mysqli_fetch_assoc($resultat)) {

    $sujet = "Rappel : une tâche approche de sa date limite";

    $message = "Bonjour " . $tache["prenom"] . " " . $tache["name"] . " !

Nous te rappelons que la tâche suivante approche de sa date limite :

" . $tache["title"] . "

Date limite : " . $tache["due_date"] . "

Connecte-toi à MyTasks pour consulter tes tâches.

À bientôt !
L'équipe MyTasks";

    $email_envoye = envoyerEmail(
        $tache["email"],
        $sujet,
        $message
    );

    if ($email_envoye) {

        $mise_a_jour = mysqli_prepare(
            $connexion,
            "UPDATE tasks
             SET reminder_sent_at = NOW()
             WHERE id = ? AND reminder_sent_at IS NULL"
        );

        mysqli_stmt_bind_param(
            $mise_a_jour,
            "i",
            $tache["id"]
        );

        mysqli_stmt_execute($mise_a_jour);
        mysqli_stmt_close($mise_a_jour);

        echo "Rappel envoyé pour la tâche : "
            . htmlspecialchars($tache["title"])
            . "\n";

    } else {

        echo "Échec de l'envoi pour la tâche : "
            . htmlspecialchars($tache["title"])
            . "\n";
    }
}

mysqli_stmt_close($requete);

echo "Vérification des rappels terminée.\n";

?>
