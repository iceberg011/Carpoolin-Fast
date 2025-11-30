<?php
class Offre {
    private $id_offre;
    private $id_partenaire;
    private $nbre_point;
    private $description;
    private $date_debut;
    private $date_fin;
    private $type_offre;

    public function __construct($id_partenaire, $nbre_point, $description, $date_debut, $date_fin, $type_offre) {
        $this->id_partenaire = $id_partenaire;
        $this->nbre_point = $nbre_point;
        $this->description = $description;
        $this->date_debut = $date_debut;
        $this->date_fin = $date_fin;
        $this->type_offre = $type_offre;
    }

    // Getters
    public function getIdPartenaire() {
        return $this->id_partenaire;
    }

    public function getNbrePoint() {
        return $this->nbre_point;
    }

    public function getDescription() {
        return $this->description;
    }

    public function getDateDebut() {
        return $this->date_debut;
    }

    public function getDateFin() {
        return $this->date_fin;
    }

    public function getTypeOffre() {
        return $this->type_offre;
    }

    // Setters
    public function setIdPartenaire($id_partenaire) {
        $this->id_partenaire = $id_partenaire;
    }

    public function setNbrePoint($nbre_point) {
        $this->nbre_point = $nbre_point;
    }

    public function setDescription($description) {
        $this->description = $description;
    }

    public function setDateDebut($date_debut) {
        $this->date_debut = $date_debut;
    }

    public function setDateFin($date_fin) {
        $this->date_fin = $date_fin;
    }

    public function setTypeOffre($type_offre) {
        $this->type_offre = $type_offre;
    }
}
?>
