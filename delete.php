<?php
// delete.php

include_once 'config.php';
include_once 'dashboard/assets/php/trajet/Controller/TrajetC.php';

if (isset($_GET['annuler'])) {
    $id_trajet = $_GET['annuler'];
    $trajetC = new TrajetC();
    
    // Appeler la méthode pour annuler le trajet
    if ($trajetC->supprimerTrajet($id_trajet)) {
        // Redirection vers la page mes_trajets.php après l'annulation
        header("Location: mes_trajets.php");
        exit();
    } else {
        // Gérer l'erreur si nécessaire
        echo "Erreur lors de l'annulation du trajet";
    }
}
?>