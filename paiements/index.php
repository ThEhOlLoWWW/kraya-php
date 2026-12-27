<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = db();

try {
    $stmt = $pdo->prepare("
    SELECT
        p.id,
        p.date_paiement,
        p.montant_centimes,
        p.mode,
        r.id AS reservation_id,
        c.nom,
        c.prenom,

        DATEDIFF(r.date_fin, r.date_debut)
            * r.prix_jour_centimes
            - (
                SELECT SUM(p2.montant_centimes)
                FROM paiements p2
                WHERE p2.reservation_id = r.id
            ) AS solde_centimes

    FROM paiements p
    JOIN reservations r ON p.reservation_id = r.id
    JOIN clients c ON r.client_id = c.id
    ORDER BY p.date_paiement DESC, p.id DESC
");

    $stmt->execute();

    $paiements = $stmt->fetchAll();

} catch (PDOException $error) {
    exit("Impossible de récupérer les paiements.");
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

                        <tr>

                            <td>
                                <?= date('d/m/Y', strtotime($paiement['date_paiement'])) ?>
                            </td>

                            <td>
                                <?= (int) $paiement['reservation_id'] ?>
                            </td>

                            <td>
                                <?= e($paiement['prenom']) ?>
                                <?= e($paiement['nom']) ?>
                            </td>

                            <td>
                                <?= e($modes[$paiement['mode']]) ?>
                            </td>

                            <td>
                                <?= number_format(
                                    $paiement['montant_centimes'] / 100,
                                    2, ',', ' '
                                ) ?> DH
                            </td>

                            <td>
    <?= number_format(
        $paiement['solde_centimes'] / 100,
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