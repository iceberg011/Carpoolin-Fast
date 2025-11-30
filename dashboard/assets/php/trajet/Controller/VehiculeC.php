<?php
include_once '../config.php';
include_once '../Model/Vehicule.php';

class VehiculeC
{
    private $db;

    public function __construct()
    {
        $this->db = config::getConnexion();
    }

    /**
     * Ajouter un nouveau véhicule
     */
    public function ajouterVehicule(Vehicule $vehicule)
    {
        try {
            $sql = "INSERT INTO vehicule 
                    (marque, modele, couleur, plaque_immatriculation, nb_places, id_utilisateur) 
                    VALUES 
                    (:marque, :modele, :couleur, :plaque, :nb_places, :id_utilisateur)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':marque' => $vehicule->getMarque(),
                ':modele' => $vehicule->getModele(),
                ':couleur' => $vehicule->getCouleur(),
                ':plaque' => $vehicule->getPlaque(),
                ':nb_places' => $vehicule->getNbPlaces(),
                ':id_utilisateur' => $vehicule->getIdUtilisateur()
            ]);
            
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            error_log('Erreur ajout véhicule: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Modifier un véhicule existant
     */
    public function modifierVehicule(Vehicule $vehicule, $id_vehicule) {
        try {
            $sql = "UPDATE vehicule SET 
                    marque = :marque,
                    modele = :modele,
                    couleur = :couleur,
                    plaque_immatriculation = :plaque,
                    nb_places = :nb_places,
                    id_utilisateur = :id_utilisateur
                    WHERE id_vehicule = :id";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':marque' => $vehicule->getMarque(),
                ':modele' => $vehicule->getModele(),
                ':couleur' => $vehicule->getCouleur(),
                ':plaque' => $vehicule->getPlaque(),
                ':nb_places' => $vehicule->getNbPlaces(),
                ':id_utilisateur' => $vehicule->getIdUtilisateur(),
                ':id' => $id_vehicule
            ]);
        } catch (PDOException $e) {
            error_log('Erreur modification véhicule: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Supprimer un véhicule
     */
    public function supprimerVehicule($id_vehicule)
    {
        try {
            // Vérifier si le véhicule est utilisé dans des trajets
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM trajet WHERE id_vehicule = ?");
            $stmt->execute([$id_vehicule]);
            
            if ($stmt->fetchColumn() > 0) {
                throw new Exception("Impossible de supprimer: ce véhicule est utilisé dans des trajets");
            }
            
            $stmt = $this->db->prepare("DELETE FROM vehicule WHERE id_vehicule = ?");
            return $stmt->execute([$id_vehicule]);
        } catch (PDOException $e) {
            error_log('Erreur suppression véhicule: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupérer tous les véhicules
     */
    

    /**
     * Récupérer un véhicule par son ID
     */
    public function getVehiculeById($id_vehicule)
    {
        try {
            $sql = "SELECT * FROM vehicule WHERE id_vehicule = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_vehicule]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Erreur getVehiculeById: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupérer les véhicules d'un utilisateur
     */
    public function getVehiculesByUser($id_utilisateur)
    {
        try {
            $sql = "SELECT * FROM vehicule WHERE id_utilisateur = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_utilisateur]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Erreur getVehiculesByUser: ' . $e->getMessage());
            return [];
        }
    }

    // Ajoutez cette méthode à votre classe VehiculeC

public function listeVehiculesTries($sort_by = 'id_vehicule', $order = 'ASC', $search = '') {
    $db = config::getConnexion();
    try {
        $query = "SELECT v.*, u.nom, u.prenom 
                 FROM vehicule v 
                 LEFT JOIN utilisateur u ON v.id_utilisateur = u.id_utilisateur 
                 WHERE 1=1";
                 
        // Ajouter la condition de recherche si un terme est fourni
        if (!empty($search)) {
            $query .= " AND (v.marque LIKE :search 
                      OR v.modele LIKE :search 
                      OR v.couleur LIKE :search 
                      OR v.plaque_immatriculation LIKE :search 
                      OR u.nom LIKE :search 
                      OR u.prenom LIKE :search)";
        }
        
        // Ajouter l'ordre de tri
        $query .= " ORDER BY " . ($sort_by == 'nom' ? "u.nom" : "v." . $sort_by) . " " . $order;
        
        $stmt = $db->prepare($query);
        
        // Lier le paramètre de recherche si nécessaire
        if (!empty($search)) {
            $search_param = "%" . $search . "%";
            $stmt->bindParam(':search', $search_param);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Exception $e) {
        die('Erreur: ' . $e->getMessage());
    }
} 
public function listeVehicules() {
    try {
        $sql = "SELECT v.*, u.nom, u.prenom 
                FROM vehicule v 
                LEFT JOIN utilisateur u ON v.id_utilisateur = u.id_utilisateur";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log('Erreur listeVehicules: ' . $e->getMessage());
        return [];
    }
}
}
?>