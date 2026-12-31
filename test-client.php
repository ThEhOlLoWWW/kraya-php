<?php

require_once __DIR__ . "/classes/Client.php";

// Test 1 : Clients valides
try {
    $client1 = new Client("Amrani", "Sara", "0612345678");
    $client2 = new Client("Bennani", "Karim", "0698765432");

    echo $client1->nomComplet() . "<br>";
    echo $client2->nomComplet() . "<br>";
} catch (Exception $e) {
    echo $e->getMessage() . "<br>";
}

// Test 2 : Nom trop court
try {
    $client = new Client("A", "Sara", "0612345678");
} catch (Exception $e) {
    echo $e->getMessage() . "<br>";
}

// Test 3 : Nom trop long
try {
    $client = new Client(str_repeat("A", 41), "Sara", "0612345678");
} catch (Exception $e) {
    echo $e->getMessage() . "<br>";
}

// Test 4 : Téléphone trop court
try {
    $client = new Client("Amrani", "Sara", "1234");
} catch (Exception $e) {
    echo $e->getMessage() . "<br>";
}

// Test 5 : Téléphone invalide
try {
    $client = new Client("Amrani", "Sara", "0712345678");
} catch (Exception $e) {
    echo $e->getMessage() . "<br>";
}

// Test 6 : Accès à un attribut privé
try {
    $client = new Client("Amrani", "Sara", "0612345678");
    $client->telephone = "abc";
} catch (Error $e) {
    echo $e->getMessage() . "<br>";
}