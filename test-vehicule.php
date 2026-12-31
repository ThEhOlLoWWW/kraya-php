<?php

require_once __DIR__ . '/classes/Vehicule.php';

// Test 1 : Véhicule valide
try {
    $vehicule = new Vehicule(
        "12345-A-6",
        "Dacia",
        "Logan",
        2022,
        "Diesel",
        "Blanc",
        25000,
        45000
    );

    echo $vehicule->getMarque() . " " . $vehicule->getModele() . "<br>";
    echo "Immatriculation : " . $vehicule->getImmatriculation() . "<br>";
    echo "Prix par jour : " . $vehicule->getPrixJourCentimes() . "<br>";
    echo "Prix pour 3 jours : " . $vehicule->prixPour(3) . "<br>";

} catch (Exception $e) {
    echo $e->getMessage();
}

echo "<hr>";

// Test 2 : Prix invalide
try {
    $vehicule2 = new Vehicule(
        "54321-B-7",
        "Renault",
        "Clio",
        2023,
        "Essence",
        "Noir",
        500,
        20000
    );

    echo "Véhicule créé.";

} catch (Exception $e) {
    echo $e->getMessage();
}

echo "<hr>";

// Test 3 : Immatriculation invalide
try {
    $vehicule3 = new Vehicule(
        "ABC",
        "Toyota",
        "Corolla",
        2024,
        "Hybride",
        "Gris",
        35000,
        10000
    );

    echo "Véhicule créé.";

} catch (Exception $e) {
    echo $e->getMessage();
}