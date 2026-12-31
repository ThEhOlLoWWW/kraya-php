<?php

require_once __DIR__ . '/classes/Reservation.php';

// Création du client
$client = new Client(
    "Amrani",
    "Sara",
    "0612345678"
);

// Création du véhicule
$vehicule = new Vehicule(
    "12345-A-6",
    "Dacia",
    "Logan",
    2022,
    "Diesel",
    "Blanc",
    30000,
    45000
);

// Test 1 : Réservation valide
try {
    $reservation = new Reservation(
        $client,
        $vehicule,
        "2027-01-10",
        "2027-01-13",
        30000,
        100000
    );

    echo "Client : " . $reservation->getClient()->nomComplet() . "<br>";
    echo "Véhicule : " . $reservation->getVehicule()->getMarque() . " ";
    echo $reservation->getVehicule()->getModele() . "<br>";
    echo "Statut : " . $reservation->getStatut() . "<br>";
    echo "Nombre de jours : " . $reservation->nbJours() . "<br>";
    echo "Prix total : " . $reservation->prixTotal() . " centimes<br>";
    echo "Prix total : " . $reservation->prixTotal() / 100 . " DH<br>";

} catch (Exception $e) {
    echo $e->getMessage();
}

echo "<hr>";

// Test 2 : Date de fin avant la date de début
try {
    $reservation2 = new Reservation(
        $client,
        $vehicule,
        "2027-01-13",
        "2027-01-10",
        30000,
        100000
    );

    echo "Réservation créée.";

} catch (Exception $e) {
    echo $e->getMessage();
}

echo "<hr>";

// Test 3 : Dates identiques
try {
    $reservation3 = new Reservation(
        $client,
        $vehicule,
        "2027-01-10",
        "2027-01-10",
        30000,
        100000
    );

    echo "Réservation créée.";

} catch (Exception $e) {
    echo $e->getMessage();
}

echo "<hr>";

// Test 4 : Statut invalide
try {
    $reservation4 = new Reservation(
        $client,
        $vehicule,
        "2027-01-10",
        "2027-01-13",
        30000,
        100000,
        "invalide"
    );

    echo "Réservation créée.";

} catch (Exception $e) {
    echo $e->getMessage();
}