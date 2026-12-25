<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = db();

try {
$stmt = $pdo->prepare("SELECT * FROM clients ORDER BY ID");
$stmt->execute();
$clients = $stmt->fetchAll();
} catch (PDOException $error) {
exit("Impossible de récupérer les clients.");
}
?>

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Clients | Kraya</title>
  <link rel="stylesheet" href="../assets/css/style.css">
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
<a href="create.php" class="primary">+ Ajouter un client</a></div>
<section class="panel" aria-label="Liste des clients">
<form class="search"><input type="search" aria-label="Nom" placeholder="Rechercher par nom"><button>Rechercher</button></form>
<div class="scroll">
<table>
<thead><tr><th scope="col">Nom</th><th scope="col">Prénom</th><th scope="col">Téléphone</th><th scope="col">Ville</th><th scope="col">Actions</th></tr></thead>
<tbody>
    <?php foreach ($clients as $client): ?>
        <tr>
            <td><?= e($client['nom']) ?></td>
            <td><?= e($client['prenom']) ?></td>
            <td><?= e($client['telephone']) ?></td>
            <td><?= e($client['ville'] ?? '') ?></td>
            <td>
    <a href="edit.php?id=<?= (int) $client['id'] ?>" class="edit">
    Modifier
</a>
    <a href="delete.php?id=<?= (int) $client['id'] ?>" class="delete">
    Supprimer
</a>
</td>
        </tr>
    <?php endforeach; ?>
</tbody>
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
