# MyTasks

MyTasks est une application web de gestion personnelle des tâches développée en PHP procédural et MySQL.

## Fonctionnalités

- Création de compte et connexion sécurisée.
- Gestion du profil et du mot de passe.
- Ajout, modification et suppression des tâches.
- Gestion des priorités, statuts et dates limites.
- Organisation des tâches par catégories.
- Tableau de bord avec filtres et statistiques.
- Préférences utilisateur enregistrées dans des cookies.
- Espace administrateur sécurisé.
- Gestion des utilisateurs, catégories et tâches.
- Envoi d'e-mails automatiques via SMTP.
- Rappels automatiques des tâches proches de leur échéance.
- Protection contre les injections SQL et les attaques CSRF.

## Technologies utilisées

- PHP procédural
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- Apache

## Installation

1. Cloner le dépôt GitHub dans le répertoire web d'Apache.
2. Créer une base de données MySQL nommée `mytasks`.
3. Copier `config/config.example.php` vers `config/config.local.php`.
4. Modifier `config/config.local.php` avec les identifiants de la base de données.
5. Créer le fichier privé `config/mail.php` avec les paramètres SMTP.
6. Ouvrir `http://localhost/MyTasks/install.php` pour installer les tables.
7. Créer un compte utilisateur.
8. Attribuer le rôle `admin` à ce compte dans la table `users`.

## Rappels automatiques

Le script `scripts/rappels-taches.php` permet d'envoyer les rappels par e-mail.

Une tâche cron peut être configurée pour exécuter ce script quotidiennement.

## Sécurité

Les fichiers contenant les identifiants de connexion et les clés SMTP ne doivent jamais être publiés sur GitHub.

Après l'installation, protéger ou désactiver l'accès public à `install.php`.

## Auteur

Projet universitaire PHP - Licence 2.