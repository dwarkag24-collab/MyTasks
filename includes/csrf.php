
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function genererJetonCSRF()
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

function verifierJetonCSRF()
{
    if (
        $_SERVER["REQUEST_METHOD"] !== "POST"
        || !isset($_POST["csrf_token"])
        || !isset($_SESSION["csrf_token"])
        || !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        http_response_code(403);
        exit("Requête refusée : jeton de sécurité invalide.");
    }
}

?>
