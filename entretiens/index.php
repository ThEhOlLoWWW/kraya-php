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
  <title>Entretiens | Kraya</title>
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
<a href="/Kraya-php/paiements/index.php">Paiements</a>
<a href="/Kraya-php/entretiens/index.php" aria-current="page">Entretiens</a>
</nav>
<main>
<div class="heading">
<h1>Entretiens</h1>
<button class="primary" id="add">+ Ajouter un entretien</button>
</div>
<section class="panel" aria-label="Entretiens">
<div class="search"><select aria-label="Filtrer par véhicule"><option value="">Tous les véhicules</option><option value="1">Dacia Logan · 48213-A-6</option><option value="2">Renault Clio 5 · 51877-B-6</option><option value="3">Peugeot 208 · 60342-A-6</option><option value="4">Hyundai Accent · 37129-D-6</option><option value="5">Dacia Duster · 55901-B-6</option><option value="6">Toyota Corolla Hybride · 62458-A-6</option></select></div>
<div class="scroll">
<table>
<thead><tr><th scope="col">Véhicule</th><th scope="col">Intervention</th><th scope="col">Date prévue</th><th scope="col">Date de réalisation</th><th scope="col">Coût</th></tr></thead>
<tbody>
<tr><td>Toyota Corolla Hybride · 62458-A-6</td><td>Révision</td><td>15/03/2027</td><td><span class="badge en_cours">À venir</span></td><td>1 200 DH</td></tr>
<tr><td>Hyundai Accent · 37129-D-6</td><td>Courroie distribution</td><td>08/01/2027</td><td><span class="badge en_cours">À venir</span></td><td>2 500 DH</td></tr>
<tr><td>Dacia Logan · 48213-A-6</td><td>Vidange</td><td>02/01/2027</td><td><span class="badge en_cours">À venir</span></td><td>450 DH</td></tr>
<tr><td>Peugeot 208 · 60342-A-6</td><td>Contrôle technique</td><td>28/12/2026</td><td><span class="badge en_cours">À venir</span></td><td>300 DH</td></tr>
<tr><td>Renault Clio 5 · 51877-B-6</td><td>Vidange</td><td>18/11/2026</td><td>18/11/2026</td><td>400 DH</td></tr>
<tr><td>Dacia Duster · 55901-B-6</td><td>Freins</td><td>05/11/2026</td><td>05/11/2026</td><td>650 DH</td></tr>
<tr><td>Toyota Corolla Hybride · 62458-A-6</td><td>Révision</td><td>28/10/2026</td><td>29/10/2026</td><td>1 200 DH</td></tr>
<tr><td>Hyundai Accent · 37129-D-6</td><td>Pneus</td><td>05/10/2026</td><td>06/10/2026</td><td>1 800 DH</td></tr>
<tr><td>Dacia Logan · 48213-A-6</td><td>Vidange</td><td>20/09/2026</td><td>20/09/2026</td><td>450 DH</td></tr></tbody>
</table>
</div>
<p id="empty" hidden>Aucun résultat.</p>
</section>
<dialog id="editor">
<h2>Ajouter un entretien</h2>
<form>
<div class="fields">
<label>Véhicule<select name="vehicule_id" required><option value="">Choisir…</option><option value="1">Dacia Logan · 48213-A-6</option><option value="2">Renault Clio 5 · 51877-B-6</option><option value="3">Peugeot 208 · 60342-A-6</option><option value="4">Hyundai Accent · 37129-D-6</option><option value="5">Dacia Duster · 55901-B-6</option><option value="6">Toyota Corolla Hybride · 62458-A-6</option></select></label>
<label>Intervention<input name="type" type="text"  required></label>
<label>Date prévue<input name="date_prevue" type="date"  required></label>
<label>Date de réalisation<input name="date_realisee" type="date"  ></label>
<label>Coût (centimes)<input name="cout_centimes" type="number" min="0" required></label>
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
