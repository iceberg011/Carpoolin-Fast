<?php

include 'dashboard\assets\php\trajet\config.php';
include_once 'dashboard\assets\php\trajet\Model\Trajet.php';




class TrajetC
{
    private $db;

    public function __construct()
    {
        $this->db = config::getConnexion();
    }

    public function afficherTrajets($tri_colonne = 'date_heure_depart', $tri_ordre = 'ASC', $recherche = '', $filtre = 'tous')
    {
        $sql = "SELECT t.*, 
                       u.nom AS nom_conducteur, 
                       u.prenom AS prenom_conducteur, 
                       v.marque AS marque_vehicule, 
                       v.modele AS modele_vehicule 
                FROM trajet t
                LEFT JOIN covoitureur c ON t.id_conducteur = c.id_covoitureur
                LEFT JOIN utilisateur u ON c.id_utilisateur = u.id_utilisateur
                LEFT JOIN vehicule v ON t.id_vehicule = v.id_vehicule
                WHERE 1=1";
        
        if (!empty($recherche)) {
            $recherche = "%$recherche%";
            $sql .= " AND (
                t.id_trajet LIKE :recherche
                OR t.lieu_depart LIKE :recherche
                OR t.lieu_arrivee LIKE :recherche
                OR u.nom LIKE :recherche
                OR u.prenom LIKE :recherche
                OR v.marque LIKE :recherche
                OR v.modele LIKE :recherche
            )";
        }
        
        if ($filtre != 'tous') {
            $sql .= " AND t.statut = :statut";
        }
        
        $colonnes_valides = [
            'id_trajet', 'lieu_depart', 'lieu_arrivee', 'date_heure_depart',
            'nb_places_disponibles', 'prix_par_place', 'statut', 'nom_conducteur', 'marque_vehicule'
        ];
        
        $ordre_valide = ['ASC', 'DESC'];
        
        if (!in_array($tri_colonne, $colonnes_valides)) {
            $tri_colonne = 'date_heure_depart';
        }
        
        if (!in_array(strtoupper($tri_ordre), $ordre_valide)) {
            $tri_ordre = 'ASC';
        }
        
        $tri_colonne_sql = $tri_colonne;
        if ($tri_colonne == 'nom_conducteur') {
            $tri_colonne_sql = 'u.nom';
        } elseif ($tri_colonne == 'marque_vehicule') {
            $tri_colonne_sql = 'v.marque';
        } elseif (strpos($tri_colonne, '_') !== false && !strpos($tri_colonne, '.')) {
            $tri_colonne_sql = 't.' . $tri_colonne;
        }
        
        $sql .= " ORDER BY $tri_colonne_sql $tri_ordre";
        
        try {
            $query = $this->db->prepare($sql);
            
            if (!empty($recherche)) {
                $query->bindValue(':recherche', $recherche, PDO::PARAM_STR);
            }
            
            if ($filtre != 'tous') {
                $query->bindValue(':statut', $filtre, PDO::PARAM_STR);
            }
            
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Erreur lors de la récupération des trajets : ' . $e->getMessage());
            return [];
        }
    }

    public function ListeTrajets()
    {
        $sql = "SELECT t.*, 
                       v.nb_places as nb_places_disponibles_max,
                       u.nom as conducteur_nom, 
                       u.prenom as conducteur_prenom,
                       v.marque, 
                       v.modele, 
                       v.plaque_immatriculation
                FROM trajet t
                JOIN vehicule v ON t.id_vehicule = v.id_vehicule
                JOIN covoitureur c ON t.id_conducteur = c.id_covoitureur
                JOIN utilisateur u ON c.id_utilisateur = u.id_utilisateur";
        
        try {
            $query = $this->db->query($sql);
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Erreur ListeTrajets: ' . $e->getMessage());
            return [];
        }
    }

    public function supprimerTrajet($id_trajet)
    {
        try {
            $this->db->beginTransaction();
            
            $query1 = "DELETE FROM commande WHERE id_trajet = :id_trajet";
            $stmt1 = $this->db->prepare($query1);
            $stmt1->bindParam(':id_trajet', $id_trajet);
            $stmt1->execute();
            
            $query2 = "DELETE FROM trajet WHERE id_trajet = :id_trajet";
            $stmt2 = $this->db->prepare($query2);
            $stmt2->bindParam(':id_trajet', $id_trajet);
            $stmt2->execute();
            
            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log('Erreur suppression trajet: ' . $e->getMessage());
            return false;
        }
    }

    public function ajouterTrajet($data)
    {
        try {
            $sql = "INSERT INTO trajet 
                    (lieu_depart, lieu_arrivee, date_heure_depart, date_heure_arrivee_prevue, 
                    nb_places_disponibles, prix_par_place, id_conducteur, id_vehicule, statut)
                    VALUES 
                    (:lieu_depart, :lieu_arrivee, :date_heure_depart, :date_heure_arrivee_prevue, 
                    :nb_places_disponibles, :prix_par_place, :id_conducteur, :id_vehicule, :statut)";
            
            // Determine if $data is an array or object
            $lieu_depart = is_array($data) ? ($data['lieu_depart'] ?? '') : $data->getLieuDepart();
            $lieu_arrivee = is_array($data) ? ($data['lieu_arrivee'] ?? '') : $data->getLieuArrivee();
            $date_heure_depart = is_array($data) ? ($data['date_heure_depart'] ?? '') : $data->getDateHeureDepart();
            $date_heure_arrivee_prevue = is_array($data) ? ($data['date_heure_arrivee_prevue'] ?? '') : $data->getDateHeureArriveePrevue();
            $nb_places_disponibles = is_array($data) ? ($data['nb_places_disponibles'] ?? 0) : $data->getNbPlacesDisponibles();
            $prix_par_place = is_array($data) ? ($data['prix_par_place'] ?? 0) : $data->getPrixParPlace();
            $id_conducteur = is_array($data) ? ($data['id_conducteur'] ?? 0) : $data->getIdConducteur();
            $id_vehicule = is_array($data) ? ($data['id_vehicule'] ?? 0) : $data->getIdVehicule();
            $statut = is_array($data) ? ($data['statut'] ?? 'planifié') : ($data->getStatut() ?? 'planifié');
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':lieu_depart' => $lieu_depart,
                ':lieu_arrivee' => $lieu_arrivee,
                ':date_heure_depart' => $date_heure_depart,
                ':date_heure_arrivee_prevue' => $date_heure_arrivee_prevue,
                ':nb_places_disponibles' => $nb_places_disponibles,
                ':prix_par_place' => $prix_par_place,
                ':id_conducteur' => $id_conducteur,
                ':id_vehicule' => $id_vehicule,
                ':statut' => $statut
            ]);
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            error_log('Erreur ajout trajet: ' . $e->getMessage());
            return false;
        }
    }

    public function modifierTrajet($id, $data)
    {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM covoitureur WHERE id_covoitureur = ?");
            $stmt->execute([$data['id_conducteur'] ?? $data->getIdConducteur()]);
            if ($stmt->fetchColumn() == 0) {
                throw new Exception("Le conducteur sélectionné n'existe pas");
            }

            $stmt = $this->db->prepare("SELECT COUNT(*) FROM vehicule WHERE id_vehicule = ?");
            $stmt->execute([$data['id_vehicule'] ?? $data->getIdVehicule()]);
            if ($stmt->fetchColumn() == 0) {
                throw new Exception("Le véhicule sélectionné n'existe pas");
            }

            $sql = "UPDATE trajet SET 
                    id_conducteur = :id_conducteur,
                    id_vehicule = :id_vehicule,
                    lieu_depart = :lieu_depart,
                    lieu_arrivee = :lieu_arrivee,
                    date_heure_depart = :date_heure_depart,
                    date_heure_arrivee_prevue = :date_heure_arrivee_prevue,
                    nb_places_disponibles = :nb_places_disponibles,
                    prix_par_place = :prix_par_place,
                    statut = :statut
                    WHERE id_trajet = :id";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':id' => $id,
                ':id_conducteur' => $data['id_conducteur'] ?? $data->getIdConducteur(),
                ':id_vehicule' => $data['id_vehicule'] ?? $data->getIdVehicule(),
                ':lieu_depart' => $data['lieu_depart'] ?? $data->getLieuDepart(),
                ':lieu_arrivee' => $data['lieu_arrivee'] ?? $data->getLieuArrivee(),
                ':date_heure_depart' => $data['date_heure_depart'] ?? $data->getDateHeureDepart(),
                ':date_heure_arrivee_prevue' => $data['date_heure_arrivee_prevue'] ?? $data->getDateHeureArriveePrevue(),
                ':nb_places_disponibles' => $data['nb_places_disponibles'] ?? $data->getNbPlacesDisponibles(),
                ':prix_par_place' => $data['prix_par_place'] ?? $data->getPrixParPlace(),
                ':statut' => $data['statut'] ?? $data->getStatut() ?? 'planifié'
            ]);
        } catch (Exception $e) {
            error_log('Erreur modification trajet: ' . $e->getMessage());
            return false;
        }
    }

    public function recupererTrajet($id)
    {
        try {
            $query = $this->db->prepare("SELECT * FROM trajet WHERE id_trajet = :id");
            $query->execute([':id' => $id]);
            return $query->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération trajet: " . $e->getMessage());
            return false;
        }
    }

    public function confirmerAjoutTrajet($postData)
    {
        $trajet = new Trajet(
            null,
            $postData['id_conducteur'],
            $postData['id_vehicule'],
            $postData['lieu_depart'],
            $postData['lieu_arrivee'],
            $postData['date_heure_depart'],
            $postData['date_heure_arrivee_prevue'],
            $postData['nb_places_disponibles'],
            $postData['prix_par_place'],
            $postData['statut']
        );

        return $this->ajouterTrajet($trajet);
    }

    public function updatePlacesDisponibles($id_trajet, $places_reservees)
    {
        try {
            $sql = "UPDATE trajet 
                    SET nb_places_disponibles = nb_places_disponibles - :places
                    WHERE id_trajet = :id 
                    AND nb_places_disponibles >= :places";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':places', $places_reservees, PDO::PARAM_INT);
            $stmt->bindValue(':id', $id_trajet, PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('Erreur updatePlacesDisponibles: ' . $e->getMessage());
            return false;
        }
    }

    public function getTrajetById($id_trajet)
    {
        try {
            $sql = "SELECT * FROM trajet WHERE id_trajet = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id_trajet, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Erreur getTrajetById: ' . $e->getMessage());
            return false;
        }
    }

    public function getConducteurs()
    {
        $query = "SELECT id_utilisateur, nom FROM utilisateur WHERE type_utilisateur = 'carpooler'";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getVehicules()
    {
        $query = "SELECT id_vehicule, marque, modele FROM vehicule";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>