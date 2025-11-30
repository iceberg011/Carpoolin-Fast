<?php
if (!class_exists('Trajet')) {

    class Trajet
    {
        private $id_trajet;
        private $id_conducteur;
        private $id_vehicule;
        private $lieu_depart;
        private $lieu_arrivee;
        private $date_heure_depart;
        private $date_heure_arrivee_prevue;
        private $nb_places_disponibles;
        private $prix_par_place;
        private $statut;

        public function __construct(
            $id_conducteur,
            $id_vehicule,
            $lieu_depart,
            $lieu_arrivee,
            $date_heure_depart,
            $date_heure_arrivee_prevue,
            $nb_places_disponibles,
            $prix_par_place,
            $statut,
            $id_trajet = null
        ) {
            $this->id_conducteur = $id_conducteur;
            $this->id_vehicule = $id_vehicule;
            $this->lieu_depart = $lieu_depart;
            $this->lieu_arrivee = $lieu_arrivee;
            $this->date_heure_depart = $date_heure_depart;
            $this->date_heure_arrivee_prevue = $date_heure_arrivee_prevue;
            $this->nb_places_disponibles = $nb_places_disponibles;
            $this->prix_par_place = $prix_par_place;
            $this->statut = $statut;
            $this->id_trajet = $id_trajet;
        }

        // Getters
        public function getIdTrajet() { return $this->id_trajet; }
        public function getIdConducteur() { return $this->id_conducteur; }
        public function getIdVehicule() { return $this->id_vehicule; }
        public function getLieuDepart() { return $this->lieu_depart; }
        public function getLieuArrivee() { return $this->lieu_arrivee; }
        public function getDateHeureDepart() { return $this->date_heure_depart; }
        public function getDateHeureArriveePrevue() { return $this->date_heure_arrivee_prevue; }
        public function getNbPlacesDisponibles() { return $this->nb_places_disponibles; }
        public function getPrixParPlace() { return $this->prix_par_place; }
        public function getStatut() { return $this->statut; }

        // Setters
        public function setIdTrajet($id_trajet) { $this->id_trajet = $id_trajet; }
        public function setIdConducteur($id_conducteur) { $this->id_conducteur = $id_conducteur; }
        public function setIdVehicule($id_vehicule) { $this->id_vehicule = $id_vehicule; }
        public function setLieuDepart($lieu_depart) { $this->lieu_depart = $lieu_depart; }
        public function setLieuArrivee($lieu_arrivee) { $this->lieu_arrivee = $lieu_arrivee; }
        public function setDateHeureDepart($date_heure_depart) { $this->date_heure_depart = $date_heure_depart; }
        public function setDateHeureArriveePrevue($date_heure_arrivee_prevue) { $this->date_heure_arrivee_prevue = $date_heure_arrivee_prevue; }
        public function setNbPlacesDisponibles($nb_places_disponibles) { $this->nb_places_disponibles = $nb_places_disponibles; }
        public function setPrixParPlace($prix_par_place) { $this->prix_par_place = $prix_par_place; }
        public function setStatut($statut) { $this->statut = $statut; }
    }

}