<?php

require_once __DIR__ . "/Client.php";
require_once __DIR__ . "/Vehicule.php";

class Reservation {
    private ?int $id;
    private Client $client;
    private Vehicule $vehicule;
    private string $dateDebut;
    private string $dateFin;
    private int $prixJourCentimes;
    private int $cautionCentimes;
    private string $statut;
    private ?string $dateCreation;

    public function __construct(Client $client, Vehicule $vehicule, string $dateDebut, string $dateFin, int $prixJourCentimes, int $cautionCentimes, string $statut = 'en_attente', ?string $dateCreation = null, ?int $id = null ){
        $this->validerDates($dateDebut, $dateFin);
        $this->validerPrixJourCentimes($prixJourCentimes);
        $this->validerCautionCentimes($cautionCentimes);
        $this->validerStatut($statut);

        $this->client = $client;
        $this->vehicule = $vehicule;
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
        $this->prixJourCentimes = $prixJourCentimes;
        $this->cautionCentimes = $cautionCentimes;
        $this->statut = $statut;
        $this->dateCreation = $dateCreation;
        $this->id = $id;
    }

    private function validerDates(string $dateDebut, string $dateFin) : void {
        $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
        $fin = DateTime::createFromFormat('!Y-m-d', $dateFin);  

        if (!$debut || $debut->format('Y-m-d') !== $dateDebut) {
            throw new Exception("La date de début est invalide.");
        }
        if (!$fin || $fin->format('Y-m-d') !== $dateFin) {
            throw new Exception("La date de fin est invalide.");
        }
        if ($fin <= $debut){
            throw new Exception("La date de fin doit être après la date de début.");
        }
    }

    private function validerPrixJourCentimes(int $prixJourCentimes) :void{
        if ($prixJourCentimes < 20000 || $prixJourCentimes > 80000){
            throw new Exception("Le prix journalier doit être compris entre 200 et 800 DH.");
        }
    }

    private function validerCautionCentimes(int $cautionCentimes) :void{
        if ($cautionCentimes < 0 || $cautionCentimes > 500000){
            throw new Exception("La caution doit être comprise entre 0 et 5 000 DH.");
        }
    }

    private function validerStatut(string $statut) :void{
        $statuts = [
            'en_attente',
            'confirmee',
            'en_cours',
            'terminee',
            'annulee'
        ];
        if (!in_array($statut, $statuts, true)){
            throw new Exception("La réservation doit avoir un statut valide.");
        }
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getClient(): Client {
        return $this->client;
    }

    public function getVehicule(): Vehicule {
        return $this->vehicule;
    }

    public function getDateDebut(): string {
        return $this->dateDebut;
    }

    public function getDateFin(): string {
        return $this->dateFin;
    }

    public function getPrixJourCentimes(): int {
        return $this->prixJourCentimes;
    }

    public function getCautionCentimes(): int {
        return $this->cautionCentimes;
    }

    public function getStatut(): string {
        return $this->statut;
    }

    public function getDateCreation(): ?string {
        return $this->dateCreation;
    }

    public function nbJours() :int {
        $debut = DateTime::createFromFormat('!Y-m-d', $this->dateDebut);
        $fin = DateTime::createFromFormat('!Y-m-d', $this->dateFin);

        return $debut->diff($fin)->days;
    }

    public function prixTotal() :int {
        return $this->nbJours() * $this->prixJourCentimes;
    }

    public function resteAPayer(int $dejaPaye): int {
        if ($dejaPaye < 0) {
            throw new Exception("Le montant déjà payé ne peut pas être négatif.");
        }

        return $this->prixTotal() - $dejaPaye;
    }
}
