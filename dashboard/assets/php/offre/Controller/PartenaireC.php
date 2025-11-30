<?php

include_once '../config.php';

class PartenaireC
{
    public function ListePartenaire()
    {
        $db = config::getConnexion();
        try {
            $liste = $db->query("SELECT * FROM Partenaire");
            return $liste;
        } catch (Exception $e) {
            die("Error: " . $e->getMessage());
        }
    }

    public function RemovePartenaire($id)
    {
        $db = config::getConnexion();
        try {
            $liste = $db->query("DELETE FROM Partenaire WHERE id_partenaire='$id'");
            return $liste;
        } catch (Exception $e) {
            die("Error: " . $e->getMessage());
        }
    }

    public function addPartenaire($partenaire)
    {
        $db = config::getConnexion();
        try {
            $req = $db->prepare(
                "INSERT INTO Partenaire (nom, secteur_activite, contact_principal, email, telephone, date_creation, statut, logo) 
                VALUES (:nom, :secteur_activite, :contact_principal, :email, :telephone, :date_creation, :statut, :logo)"
            );

            $req->execute([
                'nom' => $partenaire->getNom(),
                'secteur_activite' => $partenaire->getSecteurActivite(),
                'contact_principal' => $partenaire->getContactPrincipal(),
                'email' => $partenaire->getEmail(),
                'telephone' => $partenaire->getTelephone(),
                'date_creation' => $partenaire->getDateCreation(),
                'statut' => $partenaire->getStatut(),
                'logo' => $partenaire->getLogo()
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function getPartenaire($id)
    {
        $db = config::getConnexion();
        try {
            $req = $db->prepare("SELECT * FROM Partenaire WHERE id_partenaire=:id");
            $req->execute(['id' => $id]);
            return $req->fetch();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function updatePartenaire($id, $partenaire)
    {
        $db = config::getConnexion();
        try {
            $req = $db->prepare(
                "UPDATE Partenaire SET 
                    nom=:nom, 
                    secteur_activite=:secteur_activite, 
                    contact_principal=:contact_principal, 
                    email=:email, 
                    telephone=:telephone, 
                    date_creation=:date_creation, 
                    statut=:statut, 
                    logo=:logo 
                WHERE id_partenaire=:id"
            );

            $req->execute([
                'id' => $id,
                'nom' => $partenaire->getNom(),
                'secteur_activite' => $partenaire->getSecteurActivite(),
                'contact_principal' => $partenaire->getContactPrincipal(),
                'email' => $partenaire->getEmail(),
                'telephone' => $partenaire->getTelephone(),
                'date_creation' => $partenaire->getDateCreation(),
                'statut' => $partenaire->getStatut(),
                'logo' => $partenaire->getLogo()
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
}