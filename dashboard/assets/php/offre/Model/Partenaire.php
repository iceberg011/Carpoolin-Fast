<?php

class Partenaire
{
    private int $id_partenaire;
    private string $nom;
    private string $secteur_activite;
    private string $contact_principal;
    private string $email;
    private string $telephone;
    private string $date_creation;
    private string $statut;
    private ?string $logo;

    public function __construct(
        string $nom,
        string $secteur_activite,
        string $contact_principal,
        string $email,
        string $telephone,
        string $date_creation,
        string $statut,
        ?string $logo = null
    ) {
        $this->nom = $nom;
        $this->secteur_activite = $secteur_activite;
        $this->contact_principal = $contact_principal;
        $this->email = $email;
        $this->telephone = $telephone;
        $this->date_creation = $date_creation;
        $this->statut = $statut;
        $this->logo = $logo;
    }

    public function getIdPartenaire(): int
    {
        return $this->id_partenaire;
    }

    public function setIdPartenaire(int $id_partenaire): void
    {
        $this->id_partenaire = $id_partenaire;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function getSecteurActivite(): string
    {
        return $this->secteur_activite;
    }

    public function setSecteurActivite(string $secteur_activite): void
    {
        $this->secteur_activite = $secteur_activite;
    }

    public function getContactPrincipal(): string
    {
        return $this->contact_principal;
    }

    public function setContactPrincipal(string $contact_principal): void
    {
        $this->contact_principal = $contact_principal;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): void
    {
        $this->telephone = $telephone;
    }

    public function getDateCreation(): string
    {
        return $this->date_creation;
    }

    public function setDateCreation(string $date_creation): void
    {
        $this->date_creation = $date_creation;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): void
    {
        $this->statut = $statut;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function setLogo(?string $logo): void
    {
        $this->logo = $logo;
    }
}