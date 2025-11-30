<?php
include_once '../config.php';

if(isset($_GET['id'])) {
    try {
        $id = $_GET['id'];
        $db = config::getConnexion();
        $query = $db->prepare("DELETE FROM trajet WHERE id_trajet = ?");
        $query->execute([$id]);
        
        // Redirection vers la liste après suppression
        header('Location: list.php');
        exit();
    } catch(Exception $e) {
        die('Erreur : ' . $e->getMessage());
    }
} else {
    header('Location: list.php');
    exit();
}
?>