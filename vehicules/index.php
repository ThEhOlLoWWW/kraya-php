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
  <title>Véhicules | Kraya</title>
  <link rel="stylesheet" href="../assets/css/style.css">
<script defer src="../assets/js/preview.js"></script>
</head>
<body>
<nav aria-label="Navigation principale">
<a class="brand" href="/Kraya-php/index.php">Kraya</a>
<a href="/Kraya-php/index.php">Accueil</a>
<a href="/Kraya-php/clients/index.php">Clients</a>
<a href="/Kraya-php/vehicules/index.php" aria-current="page">Véhicules</a>
<a href="/Kraya-php/reservations/index.php">Réservations</a>
<a href="/Kraya-php/paiements/index.php">Paiements</a>
<a href="/Kraya-php/entretiens/index.php">Entretiens</a>
</nav>
<main>
<div class="heading">
<h1>Véhicules</h1>
<button class="primary" id="add">+ Ajouter un véhicule</button>
</div>
<section class="panel" aria-label="Véhicules">

<div class="scroll">
<table>
<thead><tr><th scope="col">Véhicule</th><th scope="col">Immatriculation</th><th scope="col">Année</th><th scope="col">Carburant</th><th scope="col">Kilométrage</th><th scope="col">Prix / jour</th><th scope="col">Actions</th></tr></thead>
<tbody>
<tr><td>Dacia Logan</td><td>48213-A-6</td><td>2021</td><td>Diesel</td><td>45200</td><td>250 DH</td><td><button class="edit" data-record="{&quot;id&quot;: 1, &quot;immatriculation&quot;: &quot;48213-A-6&quot;, &quot;marque&quot;: &quot;Dacia&quot;, &quot;modele&quot;: &quot;Logan&quot;, &quot;annee&quot;: 2021, &quot;carburant&quot;: &quot;diesel&quot;, &quot;couleur&quot;: &quot;blanc&quot;, &quot;prix_jour_centimes&quot;: 25000, &quot;kilometrage&quot;: 45200}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>Renault Clio 5</td><td>51877-B-6</td><td>2022</td><td>Essence</td><td>31800</td><td>300 DH</td><td><button class="edit" data-record="{&quot;id&quot;: 2, &quot;immatriculation&quot;: &quot;51877-B-6&quot;, &quot;marque&quot;: &quot;Renault&quot;, &quot;modele&quot;: &quot;Clio 5&quot;, &quot;annee&quot;: 2022, &quot;carburant&quot;: &quot;essence&quot;, &quot;couleur&quot;: &quot;gris&quot;, &quot;prix_jour_centimes&quot;: 30000, &quot;kilometrage&quot;: 31800}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>Peugeot 208</td><td>60342-A-6</td><td>2023</td><td>Essence</td><td>18900</td><td>350 DH</td><td><button class="edit" data-record="{&quot;id&quot;: 3, &quot;immatriculation&quot;: &quot;60342-A-6&quot;, &quot;marque&quot;: &quot;Peugeot&quot;, &quot;modele&quot;: &quot;208&quot;, &quot;annee&quot;: 2023, &quot;carburant&quot;: &quot;essence&quot;, &quot;couleur&quot;: &quot;rouge&quot;, &quot;prix_jour_centimes&quot;: 35000, &quot;kilometrage&quot;: 18900}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>Hyundai Accent</td><td>37129-D-6</td><td>2020</td><td>Diesel</td><td>78400</td><td>280 DH</td><td><button class="edit" data-record="{&quot;id&quot;: 4, &quot;immatriculation&quot;: &quot;37129-D-6&quot;, &quot;marque&quot;: &quot;Hyundai&quot;, &quot;modele&quot;: &quot;Accent&quot;, &quot;annee&quot;: 2020, &quot;carburant&quot;: &quot;diesel&quot;, &quot;couleur&quot;: &quot;noir&quot;, &quot;prix_jour_centimes&quot;: 28000, &quot;kilometrage&quot;: 78400}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>Dacia Duster</td><td>55901-B-6</td><td>2022</td><td>Diesel</td><td>40150</td><td>450 DH</td><td><button class="edit" data-record="{&quot;id&quot;: 5, &quot;immatriculation&quot;: &quot;55901-B-6&quot;, &quot;marque&quot;: &quot;Dacia&quot;, &quot;modele&quot;: &quot;Duster&quot;, &quot;annee&quot;: 2022, &quot;carburant&quot;: &quot;diesel&quot;, &quot;couleur&quot;: &quot;bleu&quot;, &quot;prix_jour_centimes&quot;: 45000, &quot;kilometrage&quot;: 40150}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>Toyota Corolla Hybride</td><td>62458-A-6</td><td>2024</td><td>Hybride</td><td>9600</td><td>600 DH</td><td><button class="edit" data-record="{&quot;id&quot;: 6, &quot;immatriculation&quot;: &quot;62458-A-6&quot;, &quot;marque&quot;: &quot;Toyota&quot;, &quot;modele&quot;: &quot;Corolla Hybride&quot;, &quot;annee&quot;: 2024, &quot;carburant&quot;: &quot;hybride&quot;, &quot;couleur&quot;: &quot;blanc&quot;, &quot;prix_jour_centimes&quot;: 60000, &quot;kilometrage&quot;: 9600}">Modifier</button> <button class="delete">Supprimer</button></td></tr></tbody>
</table>
</div>
<p id="empty" hidden>Aucun résultat.</p>
</section>
<dialog id="editor">
<h2>Ajouter un véhicule</h2>
<form>
<div class="fields">
<label>Immatriculation<input name="immatriculation" type="text" pattern="[0-9]{5}-[A-Z]-[0-9]" placeholder="12345-A-6" required></label>
<label>Marque<input name="marque" type="text"  required></label>
<label>Modèle<input name="modele" type="text"  required></label>
<label>Année<input name="annee" type="number"  required></label>
<label>Carburant<input name="carburant" type="text"  required></label>
<label>Couleur<input name="couleur" type="text"  required></label>
<label>Prix par jour (centimes)<input name="prix_jour_centimes" type="number" min="20000" max="80000" required></label>
<label>Kilométrage<input name="kilometrage" type="number" min="0" required></label>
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
