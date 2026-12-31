<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../classes/Vehicule.php';


$pdo = db();

try {
    $stmt = $pdo->prepare("SELECT * FROM vehicules ORDER BY id");
    $stmt->execute();
    $rows = $stmt->fetchAll();

    $vehicules = [];

    foreach ($rows as $row){
        $vehicule = new Vehicule(
            $row['immatriculation'],
            $row['marque'],
            $row['modele'],
            $row['annee'],
            $row['carburant'],
            $row['couleur'],
            $row['prix_jour_centimes'],
            $row['kilometrage'],
            $row['id'],
        );
        $vehicules[] = $vehicule;
    }

} catch (PDOException $error) {
    exit("Impossible de récupérer les véhicules.");
} catch (Exception $e){
    exit($e->getMessage());
}
?>

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Véhicules | Kraya</title>
  <link rel="stylesheet" href="../assets/css/style.css">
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
<a href="create.php" class="primary">+ Ajouter un véhicule</a>
</div>
<section class="panel" aria-label="Véhicules">

<div class="scroll">
<table>
<thead><tr><th scope="col">Véhicule</th><th scope="col">Immatriculation</th><th scope="col">Année</th><th scope="col">Carburant</th><th scope="col">Kilométrage</th><th scope="col">Prix / jour</th><th scope="col">Actions</th></tr></thead>
<tbody>
    <?php foreach ($vehicules as $vehicule): ?>
        <tr>
            <td><?= e($vehicule->getMarque()) ?> <?= e($vehicule->getModele()) ?></td>
            <td><?= e($vehicule->getImmatriculation()) ?></td>
            <td><?= e($vehicule->getAnnee()) ?></td>
            <td><?= e($vehicule->getCarburant()) ?></td>
            <td><?= e($vehicule->getKilometrage()) ?> km</td>
            <td><?= $vehicule->getPrixJourCentimes() / 100 ?> DH</td>
            <td>
                <a href="edit.php?id=<?= (int) $vehicule->getId() ?>" class="edit">
                    Modifier
                </a>

                <a href="delete.php?id=<?= (int) $vehicule->getId() ?>" class="delete">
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
</main>
</body>
</html>
