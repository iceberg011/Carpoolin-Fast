<?php
if (!class_exists('Commande')) {

    class Commande
    {
        private int $id_commande;
        private int $id_trajet;
        private int $id_utilisateur;
        private int $nb_places_reservees;
        private DateTime $date_commande;
        private float $montant_total;
        private string $statut_paiement;

        public function __construct(
            int $id_trajet,
            int $id_utilisateur,
            int $nb_places_reservees,
            string $statut_paiement = 'en attente'
        ) {
            $this->id_trajet = $id_trajet;
            $this->id_utilisateur = $id_utilisateur;
            $this->nb_places_reservees = $nb_places_reservees;
            $this->statut_paiement = $statut_paiement;
            $this->date_commande = new DateTime();
        }

        // Getters
        public function getIdCommande(): int { return $this->id_commande; }
        public function getIdTrajet(): int { return $this->id_trajet; }
        public function getIdUtilisateur(): int { return $this->id_utilisateur; }
        public function getNbPlacesReservees(): int { return $this->nb_places_reservees; }
        public function getDateCommande(): DateTime { return $this->date_commande; }
        public function getMontantTotal(): float { return $this->montant_total; }
        public function getStatutPaiement(): string { return $this->statut_paiement; }

        // Setters
        public function setIdCommande(int $id): void { $this->id_commande = $id; }
        public function setIdTrajet(int $id): void { $this->id_trajet = $id; }
        public function setIdUtilisateur(int $id): void { $this->id_utilisateur = $id; }
        public function setNbPlacesReservees(int $nb): void { $this->nb_places_reservees = $nb; }
        public function setMontantTotal(float $montant): void { $this->montant_total = $montant; }
        
        public function setStatutPaiement(string $statut): void 
        { 
            $allowed_status = ['en attente', 'payé', 'remboursé', 'échoué'];
            if (in_array($statut, $allowed_status)) {
                $this->statut_paiement = $statut;
            }
        }

        public function getFormattedDate(): string
        {
            return $this->date_commande->format('d/m/Y H:i');
        }
    }
}