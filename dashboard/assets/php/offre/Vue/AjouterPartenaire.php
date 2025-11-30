<?php
include_once '../Controller/PartenaireC.php';
include_once '../Model/Partenaire.php';

$pc=new partenaireC();

$p = new Partenaire(
    $_POST['nom'],
    $_POST['secteur_activite'],
    $_POST['contact_principal'],
    $_POST['email'],
    $_POST['telephone'],
    $_POST['date_creation'],
    $_POST['statut'],
    $_POST['logo']
);

$pc->addPartenaire($p);

header('Location: listePartenaires.php');


