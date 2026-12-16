
<?php

function lireReponseSMTP($connexion)
{
    $reponse = "";

    while (($ligne = fgets($connexion, 515)) !== false) {
        $reponse .= $ligne;

        if (isset($ligne[3]) && $ligne[3] === " ") {
            break;
        }
    }

    return $reponse;
}

function envoyerCommandeSMTP($connexion, $commande, $codes)
{
    fwrite($connexion, $commande . "\r\n");

    $reponse = lireReponseSMTP($connexion);
    $code = (int) substr($reponse, 0, 3);

    if (!in_array($code, $codes, true)) {
        error_log("Erreur SMTP : " . $reponse);
        return false;
    }

    return true;
}

function envoyerEmail($destinataire, $sujet, $message)
{
    $configuration = require __DIR__ . "/../config/mail.php";

    $serveur = $configuration["serveur"];
    $port = $configuration["port"];
    $identifiant = $configuration["identifiant"];
    $mot_de_passe = $configuration["mot_de_passe"];
    $expediteur = $configuration["expediteur"];
    $nom_expediteur = $configuration["nom_expediteur"];

    $connexion = fsockopen(
        "tcp://" . $serveur,
        $port,
        $erreur_numero,
        $erreur_message,
        15
    );

    if (!$connexion) {
        error_log("Erreur SMTP : " . $erreur_message);
        return false;
    }

    stream_set_timeout($connexion, 15);

    $reponse = lireReponseSMTP($connexion);

    if ((int) substr($reponse, 0, 3) !== 220) {
        fclose($connexion);
        return false;
    }

    if (!envoyerCommandeSMTP($connexion, "EHLO localhost", [250])) {
        fclose($connexion);
        return false;
    }

    if (!envoyerCommandeSMTP($connexion, "STARTTLS", [220])) {
        fclose($connexion);
        return false;
    }

    if (!stream_socket_enable_crypto(
        $connexion,
        true,
        STREAM_CRYPTO_METHOD_TLS_CLIENT
    )) {
        fclose($connexion);
        return false;
    }

    if (!envoyerCommandeSMTP($connexion, "EHLO localhost", [250])) {
        fclose($connexion);
        return false;
    }

    if (!envoyerCommandeSMTP($connexion, "AUTH LOGIN", [334])) {
        fclose($connexion);
        return false;
    }

    if (!envoyerCommandeSMTP($connexion, base64_encode($identifiant), [334])) {
        fclose($connexion);
        return false;
    }

    if (!envoyerCommandeSMTP($connexion, base64_encode($mot_de_passe), [235])) {
        fclose($connexion);
        return false;
    }

    if (!envoyerCommandeSMTP(
        $connexion,
        "MAIL FROM:<" . $expediteur . ">",
        [250]
    )) {
        fclose($connexion);
        return false;
    }

    if (!envoyerCommandeSMTP(
        $connexion,
        "RCPT TO:<" . $destinataire . ">",
        [250, 251]
    )) {
        fclose($connexion);
        return false;
    }

    if (!envoyerCommandeSMTP($connexion, "DATA", [354])) {
        fclose($connexion);
        return false;
    }

    $sujet_encode = "=?UTF-8?B?" . base64_encode($sujet) . "?=";

    $contenu =
        "From: " . $nom_expediteur . " <" . $expediteur . ">\r\n" .
        "To: " . $destinataire . "\r\n" .
        "Subject: " . $sujet_encode . "\r\n" .
        "MIME-Version: 1.0\r\n" .
        "Content-Type: text/plain; charset=UTF-8\r\n" .
        "Content-Transfer-Encoding: 8bit\r\n" .
        "\r\n" .
        $message;

    $contenu = str_replace("\r\n.", "\r\n..", $contenu);

    fwrite($connexion, $contenu . "\r\n.\r\n");

    $reponse = lireReponseSMTP($connexion);

    if ((int) substr($reponse, 0, 3) !== 250) {
        fclose($connexion);
        return false;
    }

    envoyerCommandeSMTP($connexion, "QUIT", [221]);

    fclose($connexion);

    return true;
}

?>
