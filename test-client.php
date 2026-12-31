<?php

require_once  __DIR__ . "/classes/Client.php";

$client1 = new Client("Amrani", "Sara" );
$client2 = new Client("Bennani", "Karim");

echo $client1->nomComplet() . "<br>";
echo $client2->nomComplet();