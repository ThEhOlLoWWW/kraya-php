<?php

require_once __DIR__ . "/Reservation.php";

class Paiement {
    private ?int $id;
    private Reservation $reservation;
    private string $datePaiement;
    private int $montantCentimes;
    private string $mode;

    public function __construct(Reservation $reservation, string $datePaiement, int $montantCentimes, string $mode, int $dejaPaye, ?int $id = null) {
        $this->validerDatePaiement($datePaiement);
        $this->validerMontantCentimes($montantCentimes, $reservation->resteAPayer($dejaPaye));
        $this->validerMode($mode);

        $this->reservation = $reservation;
        $this->datePaiement = $datePaiement;
        $this->montantCentimes = $montantCentimes;
        $this->mode = $mode;
        $this->id = $id;
    }

    private function validerDatePaiement(string $datePaiement): void {
        $date = DateTime::createFromFormat('!Y-m-d', $datePaiement);

        if (!$date || $date->format('Y-m-d') !== $datePaiement || $datePaiement < '1000-01-01') {
            throw new Exception("La date de paiement est invalide.");
        }
    }

    private function validerMontantCentimes(int $montantCentimes, int $resteAPayer): void {
        if ($montantCentimes <= 0) {
            throw new Exception("Le montant du paiement doit être supérieur à zéro.");
        }

        if ($montantCentimes > $resteAPayer) {
            throw new Exception("Le montant du paiement dépasse le reste à payer.");
        }
    }

    private function validerMode(string $mode): void {
        $modes = ['especes', 'carte', 'virement'];

        if (!in_array($mode, $modes, true)) {
            throw new Exception("Le mode de paiement est invalide.");
        }
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getReservation(): Reservation {
        return $this->reservation;
    }

    public function getDatePaiement(): string {
        return $this->datePaiement;
    }

    public function getMontantCentimes(): int {
        return $this->montantCentimes;
    }

    public function getMode(): string {
        return $this->mode;
    }
}
