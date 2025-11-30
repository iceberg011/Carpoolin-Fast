<?php
include_once '../config.php';

class PromotionC {
    public function getPromotionsActives() {
        $pdo = config::getConnexion();
        $query = $pdo->prepare("SELECT * FROM promotion WHERE dateDEB <= CURDATE() AND dateFIN >= CURDATE()");
        $query->execute();
        return $query->fetchAll();
    } 

    public function supprimerPromotionsExpirees()
{
    $sql = "DELETE FROM promotion WHERE dateFIN < CURDATE()";
    $db = config::getConnexion();
    try {
        $query = $db->prepare($sql);
        $query->execute();
    } catch (Exception $e) {
        die('Erreur : ' . $e->getMessage());
    }
} 
public function getTotalUsers() {
    try {
        $sql = "SELECT COUNT(*) as total FROM utilisateur"; // Replace 'utilisateur' with your actual table name
        $db = config::getConnexion();
        $result = $db->query($sql);
        return $result->fetch()['total'];
    } catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }
}
}
