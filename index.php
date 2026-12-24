<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = db();
?>

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Accueil | Kraya</title>
  <link rel="stylesheet" href="assets/css/style.css">
<script defer src="assets/js/preview.js"></script>
</head>
<body>
<nav aria-label="Navigation principale">
<a class="brand" href="/Kraya-php/index.php">Kraya</a>
<a href="/Kraya-php/index.php" aria-current="page">Accueil</a>
<a href="/Kraya-php/clients/index.php">Clients</a>
<a href="/Kraya-php/vehicules/index.php">Véhicules</a>
<a href="/Kraya-php/reservations/index.php">Réservations</a>
<a href="/Kraya-php/paiements/index.php">Paiements</a>
<a href="/Kraya-php/entretiens/index.php">Entretiens</a>
</nav>
<main>
<h1>Accueil</h1>
<p>Bienvenue sur Kraya.</p>
<h2>Résumé de l’agence</h2>
<div class="stats"><a href="/Kraya-php/clients/index.php">Clients<strong>10</strong></a><a href="/Kraya-php/vehicules/index.php">Véhicules<strong>6</strong></a><a href="/Kraya-php/reservations/index.php">Réservations<strong>22</strong></a></div>
<section class="panel">
<h2>Réservations récentes</h2>
<div class="scroll">
<table>
<thead><tr><th scope="col">Client</th><th scope="col">Véhicule</th><th scope="col">Début</th><th scope="col">Fin</th><th scope="col">Statut</th></tr></thead>
<tbody>
<tr><td>Sara Benali</td><td>Dacia Logan</td><td>15/01/2027</td><td>17/01/2027</td><td><span class="badge confirmee">Confirmée</span></td></tr>
<tr><td>Omar Tahiri</td><td>Dacia Duster</td><td>05/01/2027</td><td>09/01/2027</td><td><span class="badge en_attente">En attente</span></td></tr>
<tr><td>Imane Rahmouni</td><td>Hyundai Accent</td><td>26/12/2026</td><td>28/12/2026</td><td><span class="badge en_attente">En attente</span></td></tr>
<tr><td>Lucia Garcia</td><td>Toyota Corolla Hybride</td><td>23/12/2026</td><td>03/01/2027</td><td><span class="badge confirmee">Confirmée</span></td></tr>
<tr><td>Youssra Ait Brahim</td><td>Renault Clio 5</td><td>19/12/2026</td><td>22/12/2026</td><td><span class="badge confirmee">Confirmée</span></td></tr></tbody>
</table>
</div>
<a class="more" href="/Kraya-php/reservations/index.php">Voir les réservations →</a>
</section>
</main>
</body>
</html>
