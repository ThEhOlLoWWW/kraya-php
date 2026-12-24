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
  <title>Clients | Kraya</title>
  <link rel="stylesheet" href="../assets/css/style.css">
<script defer src="../assets/js/preview.js"></script>
</head>
<body>
<nav aria-label="Navigation principale">
<a class="brand" href="/Kraya-php/index.php">Kraya</a>
<a href="/Kraya-php/index.php">Accueil</a>
<a href="/Kraya-php/clients/index.php" aria-current="page">Clients</a>
<a href="/Kraya-php/vehicules/index.php">Véhicules</a>
<a href="/Kraya-php/reservations/index.php">Réservations</a>
<a href="/Kraya-php/paiements/index.php">Paiements</a>
<a href="/Kraya-php/entretiens/index.php">Entretiens</a>
</nav>
<main>
<div class="heading">
<h1>Liste des clients</h1>
<button class="primary" id="add">+ Ajouter un client</button>
</div>
<section class="panel" aria-label="Liste des clients">
<form class="search"><input type="search" aria-label="Nom" placeholder="Rechercher par nom"><button>Rechercher</button></form>
<div class="scroll">
<table>
<thead><tr><th scope="col">Nom</th><th scope="col">Prénom</th><th scope="col">Téléphone</th><th scope="col">Ville</th><th scope="col">Actions</th></tr></thead>
<tbody>
<tr><td>El Amrani</td><td>Karim</td><td>0612345601</td><td>Nador</td><td><button class="edit" data-record="{&quot;id&quot;: 1, &quot;nom&quot;: &quot;El Amrani&quot;, &quot;prenom&quot;: &quot;Karim&quot;, &quot;telephone&quot;: &quot;0612345601&quot;, &quot;email&quot;: &quot;karim.elamrani@exemple.ma&quot;, &quot;ville&quot;: &quot;Nador&quot;, &quot;date_permis&quot;: &quot;2015-06-12&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>Benali</td><td>Sara</td><td>0623456702</td><td>Nador</td><td><button class="edit" data-record="{&quot;id&quot;: 2, &quot;nom&quot;: &quot;Benali&quot;, &quot;prenom&quot;: &quot;Sara&quot;, &quot;telephone&quot;: &quot;0623456702&quot;, &quot;email&quot;: &quot;sara.benali@exemple.ma&quot;, &quot;ville&quot;: &quot;Nador&quot;, &quot;date_permis&quot;: &quot;2019-03-04&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>Ouazzani</td><td>Mehdi</td><td>0634567803</td><td>Selouane</td><td><button class="edit" data-record="{&quot;id&quot;: 3, &quot;nom&quot;: &quot;Ouazzani&quot;, &quot;prenom&quot;: &quot;Mehdi&quot;, &quot;telephone&quot;: &quot;0634567803&quot;, &quot;email&quot;: &quot;mehdi.ouazzani@exemple.ma&quot;, &quot;ville&quot;: &quot;Selouane&quot;, &quot;date_permis&quot;: &quot;2012-11-20&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>Haddou</td><td>Nadia</td><td>0645678904</td><td>Nador</td><td><button class="edit" data-record="{&quot;id&quot;: 4, &quot;nom&quot;: &quot;Haddou&quot;, &quot;prenom&quot;: &quot;Nadia&quot;, &quot;telephone&quot;: &quot;0645678904&quot;, &quot;email&quot;: &quot;nadia.haddou@exemple.ma&quot;, &quot;ville&quot;: &quot;Nador&quot;, &quot;date_permis&quot;: &quot;2020-09-15&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>Martin</td><td>Julien</td><td>0656789005</td><td>Lyon</td><td><button class="edit" data-record="{&quot;id&quot;: 5, &quot;nom&quot;: &quot;Martin&quot;, &quot;prenom&quot;: &quot;Julien&quot;, &quot;telephone&quot;: &quot;0656789005&quot;, &quot;email&quot;: &quot;julien.martin@exemple.fr&quot;, &quot;ville&quot;: &quot;Lyon&quot;, &quot;date_permis&quot;: &quot;2010-01-08&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>Ait Brahim</td><td>Youssra</td><td>0667890106</td><td>Zaio</td><td><button class="edit" data-record="{&quot;id&quot;: 6, &quot;nom&quot;: &quot;Ait Brahim&quot;, &quot;prenom&quot;: &quot;Youssra&quot;, &quot;telephone&quot;: &quot;0667890106&quot;, &quot;email&quot;: &quot;youssra.aitbrahim@exemple.ma&quot;, &quot;ville&quot;: &quot;Zaio&quot;, &quot;date_permis&quot;: &quot;2018-07-30&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>Tahiri</td><td>Omar</td><td>0678901207</td><td>Nador</td><td><button class="edit" data-record="{&quot;id&quot;: 7, &quot;nom&quot;: &quot;Tahiri&quot;, &quot;prenom&quot;: &quot;Omar&quot;, &quot;telephone&quot;: &quot;0678901207&quot;, &quot;email&quot;: &quot;omar.tahiri@exemple.ma&quot;, &quot;ville&quot;: &quot;Nador&quot;, &quot;date_permis&quot;: &quot;2016-05-22&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>Rahmouni</td><td>Imane</td><td>0689012308</td><td>Al Hoceima</td><td><button class="edit" data-record="{&quot;id&quot;: 8, &quot;nom&quot;: &quot;Rahmouni&quot;, &quot;prenom&quot;: &quot;Imane&quot;, &quot;telephone&quot;: &quot;0689012308&quot;, &quot;email&quot;: &quot;imane.rahmouni@exemple.ma&quot;, &quot;ville&quot;: &quot;Al Hoceima&quot;, &quot;date_permis&quot;: &quot;2021-02-11&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>Garcia</td><td>Lucia</td><td>0690123409</td><td>Malaga</td><td><button class="edit" data-record="{&quot;id&quot;: 9, &quot;nom&quot;: &quot;Garcia&quot;, &quot;prenom&quot;: &quot;Lucia&quot;, &quot;telephone&quot;: &quot;0690123409&quot;, &quot;email&quot;: &quot;lucia.garcia@exemple.es&quot;, &quot;ville&quot;: &quot;Malaga&quot;, &quot;date_permis&quot;: &quot;2014-10-03&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>Bouzid</td><td>Anas</td><td>0601234510</td><td>Nador</td><td><button class="edit" data-record="{&quot;id&quot;: 10, &quot;nom&quot;: &quot;Bouzid&quot;, &quot;prenom&quot;: &quot;Anas&quot;, &quot;telephone&quot;: &quot;0601234510&quot;, &quot;email&quot;: &quot;anas.bouzid@exemple.ma&quot;, &quot;ville&quot;: &quot;Nador&quot;, &quot;date_permis&quot;: &quot;2022-12-01&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr></tbody>
</table>
</div>
<p id="empty" hidden>Aucun résultat.</p>
</section>
<dialog id="editor">
<h2>Ajouter un client</h2>
<form>
<div class="fields">
<label>Nom<input name="nom" type="text" minlength="2" maxlength="40" required></label>
<label>Prénom<input name="prenom" type="text"  required></label>
<label>Téléphone<input name="telephone" type="tel" pattern="06[0-9]{8}" placeholder="06XXXXXXXX" required></label>
<label>Email<input name="email" type="email"  ></label>
<label>Ville<input name="ville" type="text"  ></label>
<label>Date du permis<input name="date_permis" type="date"  ></label>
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
