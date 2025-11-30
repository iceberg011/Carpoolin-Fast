<?php
include_once '../config.php';
include_once '../Model/NotificationModel.php';

class ReclamationController
{
    public function getAllReclamations()
    {
        $db = config::getConnexion();
        try {
            $query = $db->query("
            SELECT r.*, s.statut, s.commentaire AS reponse, s.date_mise_a_jour
            FROM reclamation r
            LEFT JOIN statut_reclamation s ON s.id_statut = (
                SELECT sr.id_statut
                FROM statut_reclamation sr
                WHERE sr.id_reclamation = r.id_reclamation
                ORDER BY sr.date_mise_a_jour DESC
                LIMIT 1
            )
        ");
            return $query;
        } catch (Exception $e) {
            die("Erreur : " . $e->getMessage());
        }
    }


    public function supprimerReclamation($id)
    {
        $db = config::getConnexion();
        try {
            // 1. Supprimer d'abord les lignes liées dans statut_reclamation
            $stmt1 = $db->prepare("DELETE FROM statut_reclamation WHERE id_reclamation = :id");
            $stmt1->execute(['id' => $id]);

            // 2. Puis supprimer la réclamation elle-même
            $stmt2 = $db->prepare("DELETE FROM reclamation WHERE id_reclamation = :id");
            $stmt2->execute(['id' => $id]);

            echo "Suppression réussie ";

        } catch (Exception $e) {
            die("Erreur : " . $e->getMessage());
        }
    }





    public function getReclamationById($id)
    {
        $db = config::getConnexion();
        try {
            $query = $db->prepare("SELECT * FROM reclamation WHERE id_reclamation = :id");
            $query->execute(['id' => $id]);
            return $query;
        } catch (Exception $e) {
            die("Erreur : " . $e->getMessage());
        }
    }

    public function modifierReclamation($id, $reclamation)
    {
        $db = config::getConnexion();
        try {
            $query = $db->prepare("UPDATE reclamation 
                                   SET type_reclamation = :type, description = :desc 
                                   WHERE id_reclamation = :id");

            $query->execute([
                'id' => $id,
                'type' => $reclamation->getTypeReclamation(),
                'desc' => $reclamation->getDescription()
            ]);
        } catch (Exception $e) {
            die("Erreur : " . $e->getMessage());
        }
    }
    public function repondreReclamation($id, $statut, $commentaire)
    {
        $db = config::getConnexion();
        try {
            $query = $db->prepare("INSERT INTO statut_reclamation (id_reclamation, statut, date_mise_a_jour, commentaire) 
                               VALUES (:id, :statut, NOW(), :commentaire)");
            $query->execute([
                'id' => $id,
                'statut' => $statut,
                'commentaire' => $commentaire
            ]);
            return true;
        } catch (Exception $e) {
            die("Erreur : " . $e->getMessage());
        }
    }
    public function rechercherReclamations($searchTerm) {
        $db = config::getConnexion();
        try {
            $query = $db->prepare("
                SELECT r.*, s.statut, s.commentaire AS reponse, s.date_mise_a_jour
                FROM reclamation r
                LEFT JOIN statut_reclamation s ON s.id_statut = (
                    SELECT sr.id_statut
                    FROM statut_reclamation sr
                    WHERE sr.id_reclamation = r.id_reclamation
                    ORDER BY sr.date_mise_a_jour DESC
                    LIMIT 1
                )
                WHERE r.id_reclamation LIKE :search 
                   OR r.type_reclamation LIKE :search
                   OR r.description LIKE :search
            ");
            $query->execute(['search' => '%'.$searchTerm.'%']);
            return $query;
        } catch (Exception $e) {
            die("Erreur : " . $e->getMessage());
        }
    }

}