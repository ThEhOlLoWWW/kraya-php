<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = db();
?>

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Paiements | Kraya</title>
  <link rel="stylesheet" href="../assets/css/style.css">
<script defer src="../assets/js/preview.js"></script>
</head>
<body>
<nav aria-label="Navigation principale">
<a class="brand" href="/Kraya-php/index.php">Kraya</a>
<a href="/Kraya-php/index.php">Accueil</a>
<a href="/Kraya-php/clients/index.php">Clients</a>
<a href="/Kraya-php/vehicules/index.php">Véhicules</a>
<a href="/Kraya-php/reservations/index.php">Réservations</a>
<a href="/Kraya-php/paiements/index.php" aria-current="page">Paiements</a>
<a href="/Kraya-php/entretiens/index.php">Entretiens</a>
</nav>
<main>
<div class="heading">
<h1>Paiements</h1>
<button class="primary" id="add">+ Ajouter un paiement</button>
</div>
<section class="panel" aria-label="Paiements">

<div class="scroll">
<table>
<thead><tr><th scope="col">Date</th><th scope="col">Réservation</th><th scope="col">Client</th><th scope="col">Mode</th><th scope="col">Montant</th><th scope="col">Solde actuel</th></tr></thead>
<tbody>
<tr><td>12/12/2026</td><td>17</td><td>Nadia Haddou</td><td>Espèces</td><td>1 000 DH</td><td>1 000 DH</td></tr>
<tr><td>10/12/2026</td><td>16</td><td>Mehdi Ouazzani</td><td>Espèces</td><td>1 400 DH</td><td>1 400 DH</td></tr>
<tr><td>01/12/2026</td><td>19</td><td>Lucia Garcia</td><td>Virement</td><td>2 000 DH</td><td>4 600 DH</td></tr>
<tr><td>30/11/2026</td><td>12</td><td>Sara Benali</td><td>Espèces</td><td>400 DH</td><td>0 DH</td></tr>
<tr><td>24/11/2026</td><td>14</td><td>Karim El Amrani</td><td>Carte</td><td>2 400 DH</td><td>0 DH</td></tr>
<tr><td>16/11/2026</td><td>13</td><td>Omar Tahiri</td><td>Espèces</td><td>500 DH</td><td>0 DH</td></tr>
<tr><td>15/11/2026</td><td>12</td><td>Sara Benali</td><td>Espèces</td><td>1 000 DH</td><td>0 DH</td></tr>
<tr><td>07/11/2026</td><td>11</td><td>Imane Rahmouni</td><td>Espèces</td><td>700 DH</td><td>0 DH</td></tr>
<tr><td>02/11/2026</td><td>10</td><td>Youssra Ait Brahim</td><td>Virement</td><td>2 250 DH</td><td>0 DH</td></tr>
<tr><td>23/10/2026</td><td>9</td><td>Omar Tahiri</td><td>Carte</td><td>1 800 DH</td><td>0 DH</td></tr>
<tr><td>12/10/2026</td><td>6</td><td>Lucia Garcia</td><td>Carte</td><td>3 500 DH</td><td>0 DH</td></tr>
<tr><td>12/10/2026</td><td>7</td><td>Karim El Amrani</td><td>Espèces</td><td>600 DH</td><td>0 DH</td></tr>
<tr><td>01/10/2026</td><td>5</td><td>Mehdi Ouazzani</td><td>Espèces</td><td>840 DH</td><td>0 DH</td></tr>
<tr><td>25/09/2026</td><td>4</td><td>Omar Tahiri</td><td>Virement</td><td>3 150 DH</td><td>0 DH</td></tr>
<tr><td>20/09/2026</td><td>2</td><td>Julien Martin</td><td>Carte</td><td>3 000 DH</td><td>0 DH</td></tr>
<tr><td>14/09/2026</td><td>3</td><td>Sara Benali</td><td>Espèces</td><td>600 DH</td><td>0 DH</td></tr>
<tr><td>10/09/2026</td><td>2</td><td>Julien Martin</td><td>Carte</td><td>3 000 DH</td><td>0 DH</td></tr>
<tr><td>08/09/2026</td><td>1</td><td>Karim El Amrani</td><td>Espèces</td><td>750 DH</td><td>0 DH</td></tr></tbody>
</table>
</div>
<p id="empty" hidden>Aucun résultat.</p>
</section>
<dialog id="editor">
<h2>Ajouter un paiement</h2>
<form>
<div class="fields">
<label>Réservation · reste dû<select name="reservation_id" required><option value="">Choisir…</option><option value="16">16 · Mehdi Ouazzani · 1 400 DH</option><option value="17">17 · Nadia Haddou · 1 000 DH</option><option value="18">18 · Youssra Ait Brahim · 900 DH</option><option value="19">19 · Lucia Garcia · 4 600 DH</option><option value="20">20 · Imane Rahmouni · 560 DH</option><option value="21">21 · Omar Tahiri · 1 800 DH</option><option value="22">22 · Sara Benali · 500 DH</option></select></label>
<label>Montant (centimes)<input name="montant_centimes" type="number" min="1" required></label>
<label>Date du paiement<input name="date_paiement" type="date"  required></label>
<label>Mode de paiement<select name="mode" required><option value="">Choisir…</option><option value="especes">Espèces</option><option value="carte">Carte</option><option value="virement">Virement</option></select></label>
</div>
<p>Mode aperçu · Les modifications ne seront pas enregistrées.</p>
<div class="actions">
<button class="primary">Enregistrer</button>
<button type="button" class="cancel">Annuler</button>
</div>
</form>
</dialog>
<dialog id="confirmation">
<h2>Confirmer la suppression</h2>
<p></p>
<div class="actions">
<button class="delete">Supprimer</button>
<button class="cancel">Annuler</button>
</div>
</dialog>
</main>
</body>
</html>
