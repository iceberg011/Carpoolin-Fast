<?php
include_once "../controller/utilisateurP.php";
include_once "../model/utilisateur.php";

$pc = new utilisateurP();


$p = new utilisateur(
    $_POST['name'],  
    $_POST['last'],  
    $_POST['email'],    
    $_POST['password'],
    $_POST['phone'],
      "",
    $_POST['type'],
    ""
       
);
$pc->addperson($p);
header('location:listeutilisateur.php');
