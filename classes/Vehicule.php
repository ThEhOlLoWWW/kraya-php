<?php

class Vehicule
{
    private ?int $id;
    private string $immatriculation;
    private string $marque;
    private string $modele;
    private int $annee;
    private string $carburant;
    private string $couleur;
    private int $prixJourCentimes;
    private int $kilometrage;

    public function __construct(string $immatriculation, string $marque, string $modele, int $annee, string $carburant, string $couleur, int $prixJourCentimes, int $kilometrage, ?int $id = null)
    {
        $this->validerImmatriculation($immatriculation);
        $this->validerMarque($marque);
        $this->validerModele($modele);
        $this->validerAnnee($annee);
        $this->validerCarburant($carburant);
        $this->validerCouleur($couleur);
        $this->validerPrixJourCentimes($prixJourCentimes);
        $this->validerKilometrage($kilometrage);

        $this->id = $id;
        $this->immatriculation = $immatriculation;
        $this->marque = $marque;
        $this->modele = $modele;
        $this->annee = $annee;
        $this->carburant = $carburant;
        $this->couleur = $couleur;
        $this->prixJourCentimes = $prixJourCentimes;
        $this->kilometrage = $kilometrage;
    }

    private function validerImmatriculation(string $immatriculation): void
    {
        if (!preg_match('/^[0-9]{5}-[A-Z]-[0-9]$/', $immatriculation)) {
            throw new Exception("Invalid immatriculation.");
        }
    }

    private function validerMarque(string $marque): void
    {
        if (trim($marque) === '' || mb_strlen($marque) > 50) {
            throw new Exception("Invalid marque.");
        }
    }

    private function validerModele(string $modele): void
    {
        if (trim($modele) === '' || mb_strlen($modele) > 100) {
            throw new Exception("Invalid modele");
        }
    }

    private function validerAnnee(int $annee): void
    {
        if ($annee > 2155 || $annee < 1901) {
            throw new Exception("Invalid annee");
        }
    }

    private function validerCarburant(string $carburant): void
    {
        if (trim($carburant) === '' || mb_strlen($carburant) > 30) {
            throw new Exception("Invalid Carburant");
        }
    }

    private function validerCouleur(string $couleur): void
    {
        if (trim($couleur) === '' || mb_strlen($couleur) > 30) {
            throw new Exception("Invalid Couleur");
        }
    }

    private function validerPrixJourCentimes(int $prixJourCentimes): void
    {
        if ($prixJourCentimes > 80000 || $prixJourCentimes < 20000) {
            throw new Exception("Invalid prix");
        }
    }

    private function validerKilometrage(int $kilometrage): void
    {
        if ($kilometrage > 2147483647 || $kilometrage < 0) {
            throw new Exception("Invalid kilometrage.");
        }
    }

    public function getId(): ?int{
        return $this->id;
    }
    public function getImmatriculation(): string{
        return $this->immatriculation;
    }
    public function getMarque(): string{
        return $this->marque;
    }
    public function getModele(): string{
        return $this->modele;
    }
    public function getAnnee(): int{
        return $this->annee;
    }
    public function getCarburant(): string{
        return $this->carburant;
    }
    public function getCouleur(): string{
        return $this->couleur;
    }
    public function getPrixJourCentimes(): int{
        return $this->prixJourCentimes;
    }
    public function getKilometrage(): int{
        return $this->kilometrage;
    }
    public function prixPour(int $jours) : int {
        return $this->prixJourCentimes * $jours;
    }
}
