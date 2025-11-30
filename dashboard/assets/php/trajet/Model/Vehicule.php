<?php
class Vehicule
{
    private $id_vehicule;
    private $marque;
    private $modele;
    private $couleur;
    private $plaque_immatriculation;
    private $nb_places;
    private $id_utilisateur;

    public function __construct($marque, $modele, $couleur, $plaque, $nb_places, $id_utilisateur, $id = null)
    {
        $this->id_vehicule = $id;
        $this->marque = $marque;
        $this->modele = $modele;
        $this->couleur = $couleur;
        $this->plaque_immatriculation = $plaque;
        $this->nb_places = $nb_places;
        $this->id_utilisateur = $id_utilisateur;
    }

    // Getters
    public function getId() { return $this->id_vehicule; }
    public function getMarque() { return $this->marque; }
    public function getModele() { return $this->modele; }
    public function getCouleur() { return $this->couleur; }
    public function getPlaque() { return $this->plaque_immatriculation; }
    public function getNbPlaces() { return $this->nb_places; }
    public function getIdUtilisateur() { return $this->id_utilisateur; }

    // Setters
    public function setMarque($marque) { $this->marque = $marque; }
    public function setModele($modele) { $this->modele = $modele; }
    public function setCouleur($couleur) { $this->couleur = $couleur; }
    public function setPlaque($plaque) { $this->plaque_immatriculation = $plaque; }
    public function setNbPlaces($nb_places) { $this->nb_places = $nb_places; }
}
?>