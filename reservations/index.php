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
  <title>Réservations | Kraya</title>
  <link rel="stylesheet" href="../assets/css/style.css">
<script defer src="../assets/js/preview.js"></script>
</head>
<body>
<nav aria-label="Navigation principale">
<a class="brand" href="/Kraya-php/index.php">Kraya</a>
<a href="/Kraya-php/index.php">Accueil</a>
<a href="/Kraya-php/clients/index.php">Clients</a>
<a href="/Kraya-php/vehicules/index.php">Véhicules</a>
<a href="/Kraya-php/reservations/index.php" aria-current="page">Réservations</a>
<a href="/Kraya-php/paiements/index.php">Paiements</a>
<a href="/Kraya-php/entretiens/index.php">Entretiens</a>
</nav>
<main>
<div class="heading">
<h1>Réservations</h1>
<button class="primary" id="add">+ Ajouter une réservation</button>
</div>
<section class="panel" aria-label="Réservations">

<div class="scroll">
<table>
<thead><tr><th scope="col">N°</th><th scope="col">Client</th><th scope="col">Véhicule</th><th scope="col">Période</th><th scope="col">Total</th><th scope="col">Statut</th><th scope="col">Actions</th></tr></thead>
<tbody>
<tr><td>22</td><td>Sara Benali</td><td>Dacia Logan<small>48213-A-6</small></td><td>15/01/2027<small>au 17/01/2027</small></td><td>500 DH</td><td><span class="badge confirmee">Confirmée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 22, &quot;client_id&quot;: 2, &quot;vehicule_id&quot;: 1, &quot;date_debut&quot;: &quot;2027-01-15&quot;, &quot;date_fin&quot;: &quot;2027-01-17&quot;, &quot;prix_jour_centimes&quot;: 25000, &quot;caution_centimes&quot;: 200000, &quot;statut&quot;: &quot;confirmee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>21</td><td>Omar Tahiri</td><td>Dacia Duster<small>55901-B-6</small></td><td>05/01/2027<small>au 09/01/2027</small></td><td>1 800 DH</td><td><span class="badge en_attente">En attente</span></td><td><button class="edit" data-record="{&quot;id&quot;: 21, &quot;client_id&quot;: 7, &quot;vehicule_id&quot;: 5, &quot;date_debut&quot;: &quot;2027-01-05&quot;, &quot;date_fin&quot;: &quot;2027-01-09&quot;, &quot;prix_jour_centimes&quot;: 45000, &quot;caution_centimes&quot;: 300000, &quot;statut&quot;: &quot;en_attente&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>20</td><td>Imane Rahmouni</td><td>Hyundai Accent<small>37129-D-6</small></td><td>26/12/2026<small>au 28/12/2026</small></td><td>560 DH</td><td><span class="badge en_attente">En attente</span></td><td><button class="edit" data-record="{&quot;id&quot;: 20, &quot;client_id&quot;: 8, &quot;vehicule_id&quot;: 4, &quot;date_debut&quot;: &quot;2026-12-26&quot;, &quot;date_fin&quot;: &quot;2026-12-28&quot;, &quot;prix_jour_centimes&quot;: 28000, &quot;caution_centimes&quot;: 150000, &quot;statut&quot;: &quot;en_attente&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>19</td><td>Lucia Garcia</td><td>Toyota Corolla Hybride<small>62458-A-6</small></td><td>23/12/2026<small>au 03/01/2027</small></td><td>6 600 DH</td><td><span class="badge confirmee">Confirmée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 19, &quot;client_id&quot;: 9, &quot;vehicule_id&quot;: 6, &quot;date_debut&quot;: &quot;2026-12-23&quot;, &quot;date_fin&quot;: &quot;2027-01-03&quot;, &quot;prix_jour_centimes&quot;: 60000, &quot;caution_centimes&quot;: 500000, &quot;statut&quot;: &quot;confirmee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>18</td><td>Youssra Ait Brahim</td><td>Renault Clio 5<small>51877-B-6</small></td><td>19/12/2026<small>au 22/12/2026</small></td><td>900 DH</td><td><span class="badge confirmee">Confirmée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 18, &quot;client_id&quot;: 6, &quot;vehicule_id&quot;: 2, &quot;date_debut&quot;: &quot;2026-12-19&quot;, &quot;date_fin&quot;: &quot;2026-12-22&quot;, &quot;prix_jour_centimes&quot;: 30000, &quot;caution_centimes&quot;: 150000, &quot;statut&quot;: &quot;confirmee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>17</td><td>Nadia Haddou</td><td>Dacia Logan<small>48213-A-6</small></td><td>12/12/2026<small>au 20/12/2026</small></td><td>2 000 DH</td><td><span class="badge en_cours">En cours</span></td><td><button class="edit" data-record="{&quot;id&quot;: 17, &quot;client_id&quot;: 4, &quot;vehicule_id&quot;: 1, &quot;date_debut&quot;: &quot;2026-12-12&quot;, &quot;date_fin&quot;: &quot;2026-12-20&quot;, &quot;prix_jour_centimes&quot;: 25000, &quot;caution_centimes&quot;: 200000, &quot;statut&quot;: &quot;en_cours&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>16</td><td>Mehdi Ouazzani</td><td>Peugeot 208<small>60342-A-6</small></td><td>10/12/2026<small>au 18/12/2026</small></td><td>2 800 DH</td><td><span class="badge en_cours">En cours</span></td><td><button class="edit" data-record="{&quot;id&quot;: 16, &quot;client_id&quot;: 3, &quot;vehicule_id&quot;: 3, &quot;date_debut&quot;: &quot;2026-12-10&quot;, &quot;date_fin&quot;: &quot;2026-12-18&quot;, &quot;prix_jour_centimes&quot;: 35000, &quot;caution_centimes&quot;: 200000, &quot;statut&quot;: &quot;en_cours&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>15</td><td>Julien Martin</td><td>Dacia Duster<small>55901-B-6</small></td><td>01/12/2026<small>au 05/12/2026</small></td><td>1 800 DH</td><td><span class="badge annulee">Annulée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 15, &quot;client_id&quot;: 5, &quot;vehicule_id&quot;: 5, &quot;date_debut&quot;: &quot;2026-12-01&quot;, &quot;date_fin&quot;: &quot;2026-12-05&quot;, &quot;prix_jour_centimes&quot;: 45000, &quot;caution_centimes&quot;: 300000, &quot;statut&quot;: &quot;annulee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>14</td><td>Karim El Amrani</td><td>Toyota Corolla Hybride<small>62458-A-6</small></td><td>20/11/2026<small>au 24/11/2026</small></td><td>2 400 DH</td><td><span class="badge terminee">Terminée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 14, &quot;client_id&quot;: 1, &quot;vehicule_id&quot;: 6, &quot;date_debut&quot;: &quot;2026-11-20&quot;, &quot;date_fin&quot;: &quot;2026-11-24&quot;, &quot;prix_jour_centimes&quot;: 60000, &quot;caution_centimes&quot;: 400000, &quot;statut&quot;: &quot;terminee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>13</td><td>Omar Tahiri</td><td>Dacia Logan<small>48213-A-6</small></td><td>14/11/2026<small>au 16/11/2026</small></td><td>500 DH</td><td><span class="badge terminee">Terminée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 13, &quot;client_id&quot;: 7, &quot;vehicule_id&quot;: 1, &quot;date_debut&quot;: &quot;2026-11-14&quot;, &quot;date_fin&quot;: &quot;2026-11-16&quot;, &quot;prix_jour_centimes&quot;: 25000, &quot;caution_centimes&quot;: 200000, &quot;statut&quot;: &quot;terminee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>12</td><td>Sara Benali</td><td>Hyundai Accent<small>37129-D-6</small></td><td>10/11/2026<small>au 15/11/2026</small></td><td>1 400 DH</td><td><span class="badge terminee">Terminée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 12, &quot;client_id&quot;: 2, &quot;vehicule_id&quot;: 4, &quot;date_debut&quot;: &quot;2026-11-10&quot;, &quot;date_fin&quot;: &quot;2026-11-15&quot;, &quot;prix_jour_centimes&quot;: 28000, &quot;caution_centimes&quot;: 150000, &quot;statut&quot;: &quot;terminee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>11</td><td>Imane Rahmouni</td><td>Peugeot 208<small>60342-A-6</small></td><td>05/11/2026<small>au 07/11/2026</small></td><td>700 DH</td><td><span class="badge terminee">Terminée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 11, &quot;client_id&quot;: 8, &quot;vehicule_id&quot;: 3, &quot;date_debut&quot;: &quot;2026-11-05&quot;, &quot;date_fin&quot;: &quot;2026-11-07&quot;, &quot;prix_jour_centimes&quot;: 35000, &quot;caution_centimes&quot;: 200000, &quot;statut&quot;: &quot;terminee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>10</td><td>Youssra Ait Brahim</td><td>Dacia Duster<small>55901-B-6</small></td><td>28/10/2026<small>au 02/11/2026</small></td><td>2 250 DH</td><td><span class="badge terminee">Terminée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 10, &quot;client_id&quot;: 6, &quot;vehicule_id&quot;: 5, &quot;date_debut&quot;: &quot;2026-10-28&quot;, &quot;date_fin&quot;: &quot;2026-11-02&quot;, &quot;prix_jour_centimes&quot;: 45000, &quot;caution_centimes&quot;: 300000, &quot;statut&quot;: &quot;terminee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>9</td><td>Omar Tahiri</td><td>Toyota Corolla Hybride<small>62458-A-6</small></td><td>20/10/2026<small>au 23/10/2026</small></td><td>1 800 DH</td><td><span class="badge terminee">Terminée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 9, &quot;client_id&quot;: 7, &quot;vehicule_id&quot;: 6, &quot;date_debut&quot;: &quot;2026-10-20&quot;, &quot;date_fin&quot;: &quot;2026-10-23&quot;, &quot;prix_jour_centimes&quot;: 60000, &quot;caution_centimes&quot;: 400000, &quot;statut&quot;: &quot;terminee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>8</td><td>Nadia Haddou</td><td>Dacia Logan<small>48213-A-6</small></td><td>15/10/2026<small>au 18/10/2026</small></td><td>750 DH</td><td><span class="badge annulee">Annulée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 8, &quot;client_id&quot;: 4, &quot;vehicule_id&quot;: 1, &quot;date_debut&quot;: &quot;2026-10-15&quot;, &quot;date_fin&quot;: &quot;2026-10-18&quot;, &quot;prix_jour_centimes&quot;: 25000, &quot;caution_centimes&quot;: 200000, &quot;statut&quot;: &quot;annulee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>7</td><td>Karim El Amrani</td><td>Renault Clio 5<small>51877-B-6</small></td><td>10/10/2026<small>au 12/10/2026</small></td><td>600 DH</td><td><span class="badge terminee">Terminée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 7, &quot;client_id&quot;: 1, &quot;vehicule_id&quot;: 2, &quot;date_debut&quot;: &quot;2026-10-10&quot;, &quot;date_fin&quot;: &quot;2026-10-12&quot;, &quot;prix_jour_centimes&quot;: 30000, &quot;caution_centimes&quot;: 150000, &quot;statut&quot;: &quot;terminee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>6</td><td>Lucia Garcia</td><td>Peugeot 208<small>60342-A-6</small></td><td>02/10/2026<small>au 12/10/2026</small></td><td>3 500 DH</td><td><span class="badge terminee">Terminée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 6, &quot;client_id&quot;: 9, &quot;vehicule_id&quot;: 3, &quot;date_debut&quot;: &quot;2026-10-02&quot;, &quot;date_fin&quot;: &quot;2026-10-12&quot;, &quot;prix_jour_centimes&quot;: 35000, &quot;caution_centimes&quot;: 250000, &quot;statut&quot;: &quot;terminee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>5</td><td>Mehdi Ouazzani</td><td>Hyundai Accent<small>37129-D-6</small></td><td>28/09/2026<small>au 01/10/2026</small></td><td>840 DH</td><td><span class="badge terminee">Terminée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 5, &quot;client_id&quot;: 3, &quot;vehicule_id&quot;: 4, &quot;date_debut&quot;: &quot;2026-09-28&quot;, &quot;date_fin&quot;: &quot;2026-10-01&quot;, &quot;prix_jour_centimes&quot;: 28000, &quot;caution_centimes&quot;: 0, &quot;statut&quot;: &quot;terminee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>4</td><td>Omar Tahiri</td><td>Dacia Duster<small>55901-B-6</small></td><td>18/09/2026<small>au 25/09/2026</small></td><td>3 150 DH</td><td><span class="badge terminee">Terminée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 4, &quot;client_id&quot;: 7, &quot;vehicule_id&quot;: 5, &quot;date_debut&quot;: &quot;2026-09-18&quot;, &quot;date_fin&quot;: &quot;2026-09-25&quot;, &quot;prix_jour_centimes&quot;: 45000, &quot;caution_centimes&quot;: 300000, &quot;statut&quot;: &quot;terminee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>3</td><td>Sara Benali</td><td>Renault Clio 5<small>51877-B-6</small></td><td>12/09/2026<small>au 14/09/2026</small></td><td>600 DH</td><td><span class="badge terminee">Terminée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 3, &quot;client_id&quot;: 2, &quot;vehicule_id&quot;: 2, &quot;date_debut&quot;: &quot;2026-09-12&quot;, &quot;date_fin&quot;: &quot;2026-09-14&quot;, &quot;prix_jour_centimes&quot;: 30000, &quot;caution_centimes&quot;: 150000, &quot;statut&quot;: &quot;terminee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>2</td><td>Julien Martin</td><td>Toyota Corolla Hybride<small>62458-A-6</small></td><td>10/09/2026<small>au 20/09/2026</small></td><td>6 000 DH</td><td><span class="badge terminee">Terminée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 2, &quot;client_id&quot;: 5, &quot;vehicule_id&quot;: 6, &quot;date_debut&quot;: &quot;2026-09-10&quot;, &quot;date_fin&quot;: &quot;2026-09-20&quot;, &quot;prix_jour_centimes&quot;: 60000, &quot;caution_centimes&quot;: 500000, &quot;statut&quot;: &quot;terminee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr>
<tr><td>1</td><td>Karim El Amrani</td><td>Dacia Logan<small>48213-A-6</small></td><td>05/09/2026<small>au 08/09/2026</small></td><td>750 DH</td><td><span class="badge terminee">Terminée</span></td><td><button class="edit" data-record="{&quot;id&quot;: 1, &quot;client_id&quot;: 1, &quot;vehicule_id&quot;: 1, &quot;date_debut&quot;: &quot;2026-09-05&quot;, &quot;date_fin&quot;: &quot;2026-09-08&quot;, &quot;prix_jour_centimes&quot;: 25000, &quot;caution_centimes&quot;: 200000, &quot;statut&quot;: &quot;terminee&quot;}">Modifier</button> <button class="delete">Supprimer</button></td></tr></tbody>
</table>
</div>
<p id="empty" hidden>Aucun résultat.</p>
</section>
<dialog id="editor">
<h2>Ajouter une réservation</h2>
<form>
<div class="fields">
<label>Client<select name="client_id" required><option value="">Choisir…</option><option value="1">Karim El Amrani</option><option value="2">Sara Benali</option><option value="3">Mehdi Ouazzani</option><option value="4">Nadia Haddou</option><option value="5">Julien Martin</option><option value="6">Youssra Ait Brahim</option><option value="7">Omar Tahiri</option><option value="8">Imane Rahmouni</option><option value="9">Lucia Garcia</option><option value="10">Anas Bouzid</option></select></label>
<label>Véhicule<select name="vehicule_id" required><option value="">Choisir…</option><option value="1">Dacia Logan · 48213-A-6</option><option value="2">Renault Clio 5 · 51877-B-6</option><option value="3">Peugeot 208 · 60342-A-6</option><option value="4">Hyundai Accent · 37129-D-6</option><option value="5">Dacia Duster · 55901-B-6</option><option value="6">Toyota Corolla Hybride · 62458-A-6</option></select></label>
<label>Début<input name="date_debut" type="date"  required></label>
<label>Fin<input name="date_fin" type="date"  required></label>
<label>Prix par jour (centimes)<input name="prix_jour_centimes" type="number" min="20000" max="80000" required></label>
<label>Caution (centimes)<input name="caution_centimes" type="number" min="0" max="500000" required></label>
<label>Statut<select name="statut" required><option value="">Choisir…</option><option value="en_attente">En attente</option><option value="confirmee">Confirmée</option><option value="en_cours">En cours</option><option value="terminee">Terminée</option><option value="annulee">Annulée</option></select></label>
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
