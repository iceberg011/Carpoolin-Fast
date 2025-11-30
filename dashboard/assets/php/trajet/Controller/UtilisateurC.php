<?php
class UtilisateurC {
    private $db;

    public function __construct() {
        $this->db = config::getConnexion();
    }

    public function listeUtilisateurs() {
        $sql = "SELECT id_utilisateur, nom, prenom FROM utilisateur";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>