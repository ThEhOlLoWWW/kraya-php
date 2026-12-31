<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../classes/Paiement.php';

$pdo = db();

try {
    $stmt = $pdo->prepare("
        SELECT
            p.id,
            p.date_paiement,
            p.montant_centimes,
            p.mode,

            r.id AS reservation_id,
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
            v.kilometrage,

            (
                SELECT SUM(p2.montant_centimes)
                FROM paiements p2
                WHERE p2.reservation_id = r.id
            ) AS total_paye

        FROM paiements p
        JOIN reservations r ON p.reservation_id = r.id
        JOIN clients c ON r.client_id = c.id
        JOIN vehicules v ON r.vehicule_id = v.id
        ORDER BY p.date_paiement DESC, p.id DESC
    ");

    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $paiements = [];
    $soldes = [];

    foreach ($rows as $row) {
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
            $row['reservation_id']
        );

        // Le total inclut déjà le paiement de cette ligne.
        $totalPaye = (int) $row['total_paye'];
        $dejaPaye = $totalPaye - $row['montant_centimes'];

        $paiements[] = new Paiement(
            $reservation,
            $row['date_paiement'],
            $row['montant_centimes'],
            $row['mode'],
            $dejaPaye,
            $row['id']
        );

        $soldes[$reservation->getId()] = $reservation->resteAPayer($totalPaye);
    }
} catch (PDOException $error) {
    exit("Impossible de récupérer les paiements.");
} catch (Exception $error) {
    exit(e($error->getMessage()));
}

$modes = [
    'especes' => 'Espèces',
    'carte' => 'Carte',
    'virement' => 'Virement'
];

?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Paiements | Kraya</title>
    <link rel="stylesheet" href="../assets/css/style.css">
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

        <a href="create.php" class="primary">
            + Ajouter un paiement
        </a>
    </div>

    <section class="panel" aria-label="Paiements">

        <div class="scroll">

            <table>

                <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Réservation</th>
                        <th scope="col">Client</th>
                        <th scope="col">Mode</th>
                        <th scope="col">Montant</th>
                        <th scope="col">Solde actuel</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($paiements as $paiement): ?>

                        <?php $reservation = $paiement->getReservation(); ?>

                        <tr>
                            <td>
                                <?= date('d/m/Y', strtotime($paiement->getDatePaiement())) ?>
                            </td>

                            <td>
                                <?= (int) $reservation->getId() ?>
                            </td>

                            <td>
                                <?= e($reservation->getClient()->nomComplet()) ?>
                            </td>

                            <td>
                                <?= e($modes[$paiement->getMode()]) ?>
                            </td>

                            <td>
                                <?= number_format(
                                    $paiement->getMontantCentimes() / 100,
                                    2, ',', ' '
                                ) ?> DH
                            </td>

                            <td>
                                <?= number_format(
                                    $soldes[$reservation->getId()] / 100,
                                    2, ',', ' '
                                ) ?> DH
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($paiements)): ?>

                        <tr>
                            <td colspan="6">
                                Aucun paiement enregistré.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>
