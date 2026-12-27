<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = db();

try {
    $stmt = $pdo->prepare("
        SELECT
            r.id,
            c.nom,
            c.prenom,
            v.marque,
            v.modele,
            v.immatriculation,
            r.date_debut,
            r.date_fin,
            r.statut,
            DATEDIFF(r.date_fin, r.date_debut)
                * r.prix_jour_centimes AS total_centimes
        FROM reservations r
        JOIN clients c ON r.client_id = c.id
        JOIN vehicules v ON r.vehicule_id = v.id
        ORDER BY r.id DESC
    ");

    $stmt->execute();

    $reservations = $stmt->fetchAll();

} catch (PDOException $error) {
    exit("Impossible de récupérer les réservations.");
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
                <?= (int) $reservation['id'] ?>
            </td>

            <td>
                <?= e($reservation['prenom']) ?>
                <?= e($reservation['nom']) ?>
            </td>

            <td>
                <?= e($reservation['marque']) ?>
                <?= e($reservation['modele']) ?>

                <small>
                    <?= e($reservation['immatriculation']) ?>
                </small>
            </td>

            <td>
                <?= date('d/m/Y', strtotime($reservation['date_debut'])) ?>

                <small>
                    au <?= date('d/m/Y', strtotime($reservation['date_fin'])) ?>
                </small>
            </td>

            <td>
                <?= number_format(
                    $reservation['total_centimes'] / 100,
                    2, ',', ' '
                ) ?> DH
            </td>

            <td>
                <span class="badge <?= e($reservation['statut']) ?>">
                    <?= e($statuts[$reservation['statut']]) ?>
                </span>
            </td>

            <td>
                <a href="edit.php?id=<?= (int) $reservation['id'] ?>"
                   class="edit">
                    Modifier
                </a>

                <a href="delete.php?id=<?= (int) $reservation['id'] ?>"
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
