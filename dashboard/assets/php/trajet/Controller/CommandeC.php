<?php

include_once 'config.php';
include_once __DIR__ . '/../Model/Commande.php';



class CommandeC
{
    private $db;

    public function __construct()
    {
        $this->db = config::getConnexion();
    }

    public function listCommandes()
    {
        try {
            $query = "SELECT c.*, t.lieu_depart, t.lieu_arrivee, 
                     u.nom as client_nom, u.prenom as client_prenom,
                     t.prix_par_place, t.nb_places_disponibles as places_disponibles
                     FROM commande c
                     JOIN trajet t ON c.id_trajet = t.id_trajet
                     JOIN utilisateur u ON c.id_utilisateur = u.id_utilisateur";
            return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            error_log("Error listing commandes: " . $e->getMessage());
            return [];
        }
    }

    public function addCommande($commande)
    {
        try {
            // Check available seats
            $trajetQuery = $this->db->prepare(
                "SELECT prix_par_place, nb_places_disponibles 
                 FROM trajet 
                 WHERE id_trajet = :id_trajet"
            );
            $trajetQuery->execute(['id_trajet' => $commande->getIdTrajet()]);
            $trajet = $trajetQuery->fetch(PDO::FETCH_ASSOC);

            if (!$trajet) {
                return ['success' => false, 'message' => 'Trajet introuvable'];
            }

            if ($trajet['nb_places_disponibles'] < $commande->getNbPlacesReservees()) {
                return ['success' => false, 'message' => 'Places insuffisantes'];
            }

            // Calculate total
            $montant_total = $trajet['prix_par_place'] * $commande->getNbPlacesReservees();

            // Start transaction
            $this->db->beginTransaction();

            try {
                // Insert command
                $req = $this->db->prepare(
                    "INSERT INTO commande 
                    (id_trajet, id_utilisateur, nb_places_reservees, montant_total, statut_paiement) 
                    VALUES 
                    (:id_trajet, :id_utilisateur, :nb_places, :montant, :statut)"
                );
                
                $req->execute([
                    'id_trajet' => $commande->getIdTrajet(),
                    'id_utilisateur' => $commande->getIdUtilisateur(),
                    'nb_places' => $commande->getNbPlacesReservees(),
                    'montant' => $montant_total,
                    'statut' => $commande->getStatutPaiement()
                ]);

                // Update available seats
                $this->db->prepare(
                    "UPDATE trajet 
                     SET nb_places_disponibles = nb_places_disponibles - :places 
                     WHERE id_trajet = :id_trajet"
                )->execute([
                    'places' => $commande->getNbPlacesReservees(),
                    'id_trajet' => $commande->getIdTrajet()
                ]);

                $this->db->commit();
                return [
                    'success' => true,
                    'id_commande' => $this->db->lastInsertId()
                ];
            } catch (Exception $e) {
                $this->db->rollBack();
                throw $e;
            }
        } catch(Exception $e) {
            error_log("Error adding commande: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur système'];
        }
    }

    public function getCommande($id_commande)
    {
        try {
            $req = $this->db->prepare(
                "SELECT c.*, t.lieu_depart, t.lieu_arrivee, 
                 u.nom as client_nom, u.prenom as client_prenom
                 FROM commande c
                 JOIN trajet t ON c.id_trajet = t.id_trajet
                 JOIN utilisateur u ON c.id_utilisateur = u.id_utilisateur
                 WHERE c.id_commande = :id"
            );
            $req->execute(['id' => $id_commande]);
            return $req->fetch(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            error_log("Error getting commande: " . $e->getMessage());
            return false;
        }
    }

    public function updateCommande($id_commande, $commande)
    {
        try {
            // Get current command
            $current = $this->getCommande($id_commande);
            if (!$current) {
                return ['success' => false, 'message' => 'Commande introuvable'];
            }

            // Get trajet info
            $trajetQuery = $this->db->prepare(
                "SELECT prix_par_place, nb_places_disponibles 
                 FROM trajet 
                 WHERE id_trajet = :id_trajet"
            );
            $trajetQuery->execute(['id_trajet' => $commande->getIdTrajet()]);
            $trajet = $trajetQuery->fetch(PDO::FETCH_ASSOC);

            if (!$trajet) {
                return ['success' => false, 'message' => 'Trajet introuvable'];
            }

            // Calculate new total
            $montant_total = $trajet['prix_par_place'] * $commande->getNbPlacesReservees();

            // Calculate seat difference
            $seatDifference = $current['nb_places_reservees'] - $commande->getNbPlacesReservees();

            // Start transaction
            $this->db->beginTransaction();

            try {
                // Update command
                $this->db->prepare(
                    "UPDATE commande SET 
                    id_trajet = :id_trajet,
                    id_utilisateur = :id_utilisateur,
                    nb_places_reservees = :nb_places,
                    montant_total = :montant,
                    statut_paiement = :statut
                    WHERE id_commande = :id"
                )->execute([
                    'id' => $id_commande,
                    'id_trajet' => $commande->getIdTrajet(),
                    'id_utilisateur' => $commande->getIdUtilisateur(),
                    'nb_places' => $commande->getNbPlacesReservees(),
                    'montant' => $montant_total,
                    'statut' => $commande->getStatutPaiement()
                ]);

                // Update seats if changed
                if ($seatDifference != 0) {
                    $this->db->prepare(
                        "UPDATE trajet 
                         SET nb_places_disponibles = nb_places_disponibles + :difference 
                         WHERE id_trajet = :id_trajet"
                    )->execute([
                        'difference' => $seatDifference,
                        'id_trajet' => $commande->getIdTrajet()
                    ]);
                }

                $this->db->commit();
                return ['success' => true];
            } catch (Exception $e) {
                $this->db->rollBack();
                throw $e;
            }
        } catch(Exception $e) {
            error_log("Error updating commande: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur système'];
        }
    }

    public function deleteCommande($id_commande)
    {
        try {
            // Get command details first
            $commande = $this->getCommande($id_commande);
            if (!$commande) {
                return ['success' => false, 'message' => 'Commande introuvable'];
            }

            // Start transaction
            $this->db->beginTransaction();

            try {
                // Delete the command
                $this->db->prepare(
                    "DELETE FROM commande WHERE id_commande = :id"
                )->execute(['id' => $id_commande]);

                // Update available seats
                $this->db->prepare(
                    "UPDATE trajet 
                     SET nb_places_disponibles = nb_places_disponibles + :places 
                     WHERE id_trajet = :id_trajet"
                )->execute([
                    'places' => $commande['nb_places_reservees'],
                    'id_trajet' => $commande['id_trajet']
                ]);

                $this->db->commit();
                return ['success' => true];
            } catch (Exception $e) {
                $this->db->rollBack();
                throw $e;
            }
        } catch(Exception $e) {
            error_log("Error deleting commande: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur système'];
        }
    }

    public function commandeExists($id_commande)
    {
        try {
            if (!is_numeric($id_commande)) {
                return false;
            }
            
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM commande WHERE id_commande = ?");
            $stmt->execute([$id_commande]);
            return $stmt->fetchColumn() > 0;
        } catch(Exception $e) {
            error_log("Error checking commande existence: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Recherche et trie les commandes selon les critères spécifiés
     * 
     * @param string $searchQuery Terme de recherche
     * @param string $sortField Champ de tri
     * @param string $sortDirection Direction du tri (ASC ou DESC)
     * @return array Liste des commandes filtrées et triées
     */
    public function searchAndSortCommandes($searchQuery = '', $sortField = 'id_commande', $sortDirection = 'DESC') {
        // Validation de la direction de tri
        $sortDirection = strtoupper($sortDirection) === 'ASC' ? 'ASC' : 'DESC';
        
        // Liste des champs de tri autorisés
        $allowedFields = ['id_commande', 'nom', 'date_commande', 'montant_total', 'statut_paiement'];
        
        // Validation du champ de tri
        if (!in_array($sortField, $allowedFields)) {
            $sortField = 'id_commande';
        }
        
        $sql = "SELECT c.*, t.lieu_depart as depart, t.lieu_arrivee as arrivee, 
                u.nom, u.prenom
                FROM commande c
                JOIN trajet t ON c.id_trajet = t.id_trajet
                JOIN utilisateur u ON c.id_utilisateur = u.id_utilisateur
                WHERE 1=1";
        
        // Ajout de la condition de recherche si un terme est fourni
        if (!empty($searchQuery)) {
            $searchTerm = '%' . $searchQuery . '%';
            $sql .= " AND (
                u.nom LIKE :searchTerm OR 
                u.prenom LIKE :searchTerm OR 
                t.lieu_depart LIKE :searchTerm OR 
                t.lieu_arrivee LIKE :searchTerm OR 
                c.statut_paiement LIKE :searchTerm OR
                c.id_commande LIKE :searchTerm
            )";
        }
        
        // Ajout de l'ordre de tri
        $sql .= " ORDER BY $sortField $sortDirection";
        
        try {
            $query = $this->db->prepare($sql);
            
            // Binding des paramètres de recherche si nécessaire
            if (!empty($searchQuery)) {
                $query->bindValue(':searchTerm', '%' . $searchQuery . '%', PDO::PARAM_STR);
            }
            
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error searching commandes: " . $e->getMessage());
            return [];
        }
    }
}
?>