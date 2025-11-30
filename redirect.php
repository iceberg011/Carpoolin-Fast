<?php
require __DIR__ . '/dashboard/assets/php/utilisateur/controller/utilisateurP.php';
require __DIR__ . '/dashboard/assets/php/utilisateur/model/utilisateur.php';

require __DIR__ . "/vendor/autoload.php";

session_start([
    'cookie_lifetime' => 86400,
    'cookie_secure' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Strict'
]);

$client = new Google\Client;

$client->setClientId("71052765968-dqugdcrqo51qag7evf41psc7t4jp227f.apps.googleusercontent.com");
$client->setClientSecret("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");
$client->setRedirectUri("http://localhost/carpooler%20integration/html/redirect.php");
$client->addScope("email");
$client->addScope("profile");

if (!isset($_GET["code"])) {
    error_log("No authorization code provided in URL.");
    header("Location: sign-in.php?error=No authorization code provided.");
    exit;
}

try {
    $token = $client->fetchAccessTokenWithAuthCode($_GET["code"]);
    if (isset($token['error'])) {
        error_log("Token Error: " . $token['error'] . " - " . $token['error_description']);
        header("Location: sign-in.php?error=OAuth Error: " . htmlspecialchars($token['error']));
        exit;
    }

    $client->setAccessToken($token["access_token"]);
    $oauth = new Google\Service\Oauth2($client);
    $userinfo = $oauth->userinfo->get();

    $email = filter_var($userinfo->email, FILTER_SANITIZE_EMAIL);
    $givenName = filter_var($userinfo->givenName, FILTER_SANITIZE_STRING) ?: 'Unknown';
    $familyName = filter_var($userinfo->familyName, FILTER_SANITIZE_STRING) ?: 'User';
    $date = date('Y-m-d H:i:s');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        error_log("Invalid email format from Google OAuth: " . $email);
        header("Location: sign-in.php?error=Invalid email format.");
        exit;
    }

    $pc = new utilisateurP();

    $db = config::getConnexion();
    $query = $db->prepare("SELECT * FROM utilisateur WHERE email = :email");
    $query->execute(['email' => $email]);
    $existingUser = $query->fetch();

    if (!$existingUser) {
        $utilisateur = new utilisateur(
            $givenName,
            $familyName,
            $email,
            "", 
            00000000, 
            $date,
            "User",
            ""  
        );
        $pc->addperson($utilisateur);
    } else {

        $givenName = $existingUser['prenom'];
        $familyName = $existingUser['nom'];
        $email = $existingUser['email'];
    }

    $_SESSION['user'] = [
        'id_utilisateur' => $existingUser ? $existingUser['id_utilisateur'] : $db->lastInsertId(),
        'prenom' => $givenName,
        'nom' => $familyName,
        'email' => $email,
        'telephone' => $existingUser ? $existingUser['telephone'] : '',
        'type_utilisateur' => $existingUser ? $existingUser['type_utilisateur'] : 'User',
        'avatar_image' => $existingUser && $existingUser['profile_image'] ? $existingUser['profile_image'] : 'assets/img/profile/default.jpg'
    ];

    $type_utilisateur = $existingUser ? $existingUser['type_utilisateur'] : 'User';
    if ($type_utilisateur === "admin") {
        header("Location: dashboard/Dashboard.php");
        exit;
    } else {
        header("Location: 01_landing_page.php");
        exit;
    }
} catch (Exception $e) {
    error_log("OAuth Exception: " . $e->getMessage());
    header("Location: sign-in.php?error=Failed to process Google login: " . htmlspecialchars($e->getMessage()));
    exit;
}
?>