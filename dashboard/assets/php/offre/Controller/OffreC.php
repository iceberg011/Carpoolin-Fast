<?php

include_once '../config.php';

class OffreC
{
    public function ListeOffres()
    {
        $db = config::getConnexion();
        try {
            $liste = $db->query("SELECT * FROM offre");
            return $liste;
        } catch (Exception $e) {
            die("Error: " . $e->getMessage());
        }
    }

    public function RemoveOffre($id)
    {
        $db = config::getConnexion();
        try {
            $db->query("DELETE FROM offre WHERE id_offre='$id'");
        } catch (Exception $e) {
            die("Error: " . $e->getMessage());
        }
    }

    public function addOffre($offre)
    {
        $db = config::getConnexion();
        try {
            $req = $db->prepare("INSERT INTO offre (id_partenaire, nbre_point, description, date_debut, date_fin, type_offre) 
                                 VALUES (:id_partenaire, :nbre_point, :description, :date_debut, :date_fin, :type_offre)");

            $req->execute([
                'id_partenaire' => $offre->getIdPartenaire(),
                'nbre_point' => $offre->getNbrePoint(),
                'description' => $offre->getDescription(),
                'date_debut' => $offre->getDateDebut(),
                'date_fin' => $offre->getDateFin(),
                'type_offre' => $offre->getTypeOffre()
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function getOffre($id)
    {
        $db = config::getConnexion();
        try {
            $req = $db->prepare("SELECT * FROM offre WHERE id_offre=:id");
            $req->execute(['id' => $id]);
            return $req->fetch();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function updateOffre($id, $offre)
    {
        $db = config::getConnexion();
        try {
            $req = $db->prepare("UPDATE offre SET 
                id_partenaire = :id_partenaire,
                nbre_point = :nbre_point,
                description = :description,
                date_debut = :date_debut,
                date_fin = :date_fin,
                type_offre = :type_offre
                WHERE id_offre = :id");

            $req->execute([
                'id' => $id,
                'id_partenaire' => $offre->getIdPartenaire(),
                'nbre_point' => $offre->getNbrePoint(),
                'description' => $offre->getDescription(),
                'date_debut' => $offre->getDateDebut(),
                'date_fin' => $offre->getDateFin(),
                'type_offre' => $offre->getTypeOffre()
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    function verifierPartenaireExiste($id_partenaire, $pdo) {
        $sql = "SELECT COUNT(*) FROM partenaire WHERE id_partenaire = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_partenaire]);
        return $stmt->fetchColumn() > 0;
    }

}
