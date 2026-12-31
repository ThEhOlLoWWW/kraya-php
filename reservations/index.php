<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../classes/Reservation.php';

$pdo = db();

try {
    $stmt = $pdo->prepare("
        SELECT
            r.id,
            r.date_debut,
            r.date_fin,
            r.prix_jour_centimes,
            r.caution_centimes,
            r.statut,
            r.date_creation,

            c.id AS client_id,
            c.nom,
            c.prenom,
            c.telephone,
            c.email,
            c.ville,
            c.date_permis,

            v.id AS vehicule_id,
            v.immatriculation,
            v.marque,
            v.modele,
            v.annee,
            v.carburant,
            v.couleur,
            v.prix_jour_centimes AS prix_vehicule,
            v.kilometrage

        FROM reservations r
        JOIN clients c ON r.client_id = c.id
        JOIN vehicules v ON r.vehicule_id = v.id
        ORDER BY r.id DESC
    ");

    $stmt->execute();

    $rows = $stmt->fetchAll();

    $reservations = [];

    foreach ($rows as $row){

        $client = new Client(
            $row['nom'],
            $row['prenom'],
            $row['telephone'],
            $row['email'],
            $row['ville'],
            $row['date_permis'],
            $row['client_id']
        );

        $vehicule = new Vehicule(
            $row['immatriculation'],
            $row['marque'],
            $row['modele'],
            $row['annee'],
            $row['carburant'],
            $row['couleur'],
            $row['prix_vehicule'],
            $row['kilometrage'],
            $row['vehicule_id']
        );

        $reservation = new Reservation(
            $client,
            $vehicule,
            $row['date_debut'],
            $row['date_fin'],
            $row['prix_jour_centimes'],
            $row['caution_centimes'],
            $row['statut'],
            $row['date_creation'],
            $row['id']
        );

        $reservations[] = $reservation;
    }

} catch (PDOException $error) {
    exit("Impossible de récupérer les réservations.");
} catch (Exception $e){
    exit(e($e->getMessage()));
}

$statuts = [
    'en_attente' => 'En attente',
    'confirmee' => 'Confirmée',
    'en_cours' => 'En cours',
    'terminee' => 'Terminée',
    'annulee' => 'Annulée'
];

?>

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Réservations | Kraya</title>
  <link rel="stylesheet" href="../assets/css/style.css">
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
<a href="create.php" class="primary">
    + Ajouter une réservation
</a>
</div>
<section class="panel" aria-label="Réservations">

<div class="scroll">
<table>
<thead><tr><th scope="col">N°</th><th scope="col">Client</th><th scope="col">Véhicule</th><th scope="col">Période</th><th scope="col">Total</th><th scope="col">Statut</th><th scope="col">Actions</th></tr></thead>
<tbody>
    <?php foreach ($reservations as $reservation): ?>
    <tr>
        <td>
            <?= (int) $reservation->getId() ?>
        </td>

        <td>
            <?= e($reservation->getClient()->nomComplet()) ?>
        </td>

        <td>
            <?= e($reservation->getVehicule()->getMarque()) ?>
            <?= e($reservation->getVehicule()->getModele()) ?>

            <small>
                <?= e($reservation->getVehicule()->getImmatriculation()) ?>
            </small>
        </td>

        <td>
            <?= date('d/m/Y', strtotime($reservation->getDateDebut())) ?>

            <small>
                au <?= date('d/m/Y', strtotime($reservation->getDateFin())) ?>
            </small>

            <small>
                <?= $reservation->nbJours() ?> jour(s)
            </small>
        </td>
        <td>
            <?= number_format(
                $reservation->prixTotal() / 100,
                2, ',', ' '
            ) ?> DH
        </td>

        <td>
            <span class="badge <?= e($reservation->getStatut()) ?>">
                <?= e($statuts[$reservation->getStatut()]) ?>
            </span>
        </td>
        <td>
            <a href="edit.php?id=<?= (int) $reservation->getId() ?>"
               class="edit">
                Modifier
            </a>
            <a href="delete.php?id=<?= (int) $reservation->getId() ?>"
               class="delete">
                Supprimer
            </a>
        </td>
    </tr>
<?php endforeach; ?>

</tbody>
</table>
</div>
<?php if (empty($reservations)): ?>
    <p>Aucune réservation trouvée.</p>
<?php endif; ?>
</section>
</main>
</body>
</html>
