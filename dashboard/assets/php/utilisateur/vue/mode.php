<?php
include_once __DIR__ . "/../controller/utilisateurP.php";
include_once __DIR__ . "/../model/utilisateur.php";

$pc = new utilisateurP();
if (isset($_GET['id'])) {
    $p = $pc->getuser($_GET['id']);

// Create updated user object from form data
$updatedUser = new utilisateur(
    $_POST["nom"],
    $_POST["prenom"],
    $_POST["email"],
    $_POST["mdp"],
    (int)$_POST["tel"],
    $_POST["date"],
    $_POST["type"],
    '' // assuming the last argument is optional or unused
);

// Modify user using POST 'id'
$pc->modifier($_POST['id'], $updatedUser);

// Redirect to user list
header('Location: listeutilisateur.php');
exit();}
?>