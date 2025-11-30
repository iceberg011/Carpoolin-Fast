<?php
include_once '../config.php';


class Reclamation
{
    private $id_reclamation, $id_utilisateur, $id_trajet;
    private $type_reclamation, $description, $date_reclamation;

    public function __construct($id_reclamation = 0, $id_utilisateur = 0, $id_trajet = 0, $type_reclamation = '', $description = '', $date_reclamation = '')
    {
        $this->id_reclamation = $id_reclamation;
        $this->id_utilisateur = $id_utilisateur;
        $this->id_trajet = $id_trajet;
        $this->type_reclamation = $type_reclamation;
        $this->description = $description;
        $this->date_reclamation = $date_reclamation;
    }

    public function getReclamations()
    {
        $db = config::getConnexion();
        try {
            $query = $db->query('SELECT * FROM reclamation');
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    // Getters and Setters

    public function getIdReclamation(): int
    {
        return $this->id_reclamation;
    }

    public function setIdReclamation(int $id_reclamation): void
    {
        $this->id_reclamation = $id_reclamation;
    }

    public function getIdUtilisateur(): int
    {
        return $this->id_utilisateur;
    }

    public function setIdUtilisateur(int $id_utilisateur): void
    {
        $this->id_utilisateur = $id_utilisateur;
    }

    public function getIdTrajet(): int
    {
        return $this->id_trajet;
    }

    public function setIdTrajet(int $id_trajet): void
    {
        $this->id_trajet = $id_trajet;
    }

    public function getTypeReclamation(): string
    {
        return $this->type_reclamation;
    }

    public function setTypeReclamation(string $type_reclamation): void
    {
        $this->type_reclamation = $type_reclamation;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getDateReclamation(): string
    {
        return $this->date_reclamation;
    }

    public function setDateReclamation(string $date_reclamation): void
    {
        $this->date_reclamation = $date_reclamation;
    }
    public function saisir(int $id_reclamation, int $id_utilisateur, int $id_trajet, string $type_reclamation, string $description, string $date_reclamation)
    {
        $this->id_reclamation = $id_reclamation;
        $this->id_utilisateur = $id_utilisateur;
        $this->id_trajet = $id_trajet;
        $this->type_reclamation = $type_reclamation;
        $this->description = $description;
        $this->date_reclamation = $date_reclamation;
    }

    // Méthode pour afficher les informations de la réclamation
    public function afficher()
    {
        echo "ID de réclamation : " . $this->id_reclamation . "<br>";
        echo "ID utilisateur : " . $this->id_utilisateur . "<br>";
        echo "ID trajet : " . $this->id_trajet . "<br>";
        echo "Type de réclamation : " . $this->type_reclamation . "<br>";
        echo "Description : " . $this->description . "<br>";
        echo "Date de réclamation : " . $this->date_reclamation . "<br>";
    }


}

?>