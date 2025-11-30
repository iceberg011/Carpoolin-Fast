<?php
include "connection.php";

try {
    $db = config::getConnexion();

    $Name = $_POST["name"];
    $last = $_POST["last"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $pass = $_POST["password"];
    $date = date('Y-m-d H:i:s');
    $type = "User";

    $liste = $db->prepare('INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, telephone, date_inscription, type_utilisateur) VALUES (:Name, :last, :email, :pass, :tel, :date, :type)');

    $liste->execute([
        'Name' => $Name,
        'last' => $last,
        'email' => $email,
        'pass' => $pass,
        'tel' => $phone,
        'date' => $date,
        'type' => $type
    ]);

    // Redirect to the correct URL path
    header("Location: /Carpooler/html/01_landing_page.php");
    exit();

} catch (Exception $e) {
    die('Erreur lors de l\'insertion : ' . $e->getMessage());
}
?>