<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = db();

$errors = [];

$reservation_id = '';
$montant_centimes = '';
$date_paiement = date('Y-m-d');
$mode = '';

$modes = [
    'especes' => 'Espèces',
    'carte' => 'Carte',
    'virement' => 'Virement'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $reservation_id = filter_input(INPUT_POST, 'reservation_id', FILTER_VALIDATE_INT);
    $montant_centimes = filter_input(INPUT_POST, 'montant_centimes', FILTER_VALIDATE_INT);
    $date_paiement = trim(filter_input(INPUT_POST, 'date_paiement') ?: '');
    $mode = trim(filter_input(INPUT_POST, 'mode') ?: '');

    if (!$reservation_id || $reservation_id <= 0) {
        $errors[] = "Veuillez sélectionner une réservation valide.";
    }

    if (!$montant_centimes || $montant_centimes <= 0
        || $montant_centimes > 2147483647) {
        $errors[] = "Le montant doit être un entier positif valide.";
    }

    $date = DateTime::createFromFormat('Y-m-d', $date_paiement);

    if (!$date || $date->format('Y-m-d') !== $date_paiement
        || $date_paiement < '1000-01-01') {
        $errors[] = "La date du paiement est invalide.";
    }

    if (!isset($modes[$mode])) {
        $errors[] = "Veuillez sélectionner un mode de paiement valide.";
    }

    if (empty($errors)) {

        try {

            $pdo->beginTransaction();

            $stmt = $pdo->prepare("
                SELECT
                    id,
                    DATEDIFF(date_fin, date_debut)
                        * prix_jour_centimes AS total_centimes
                FROM reservations
                WHERE id = :id
                AND statut != 'annulee'
                FOR UPDATE
            ");

            $stmt->execute([
                'id' => $reservation_id
            ]);

            $reservation = $stmt->fetch();

            if (!$reservation) {

                $errors[] = "Réservation introuvable ou annulée.";

            } else {

                $stmt = $pdo->prepare("
                    SELECT COALESCE(SUM(montant_centimes), 0)
                    FROM paiements
                    WHERE reservation_id = :reservation_id
                ");

                $stmt->execute([
                    'reservation_id' => $reservation_id
                ]);

                $total_paye = $stmt->fetchColumn();

                $solde = $reservation['total_centimes'] - $total_paye;

                if ($solde <= 0) {

                    $errors[] = "Cette réservation est déjà réglée.";

                } elseif ($montant_centimes > $solde) {

                    $errors[] = "Le montant dépasse le solde restant de "
                        . number_format($solde / 100, 2, ',', ' ')
                        . " DH.";
                }
            }

            if (empty($errors)) {

                $stmt = $pdo->prepare("
                    INSERT INTO paiements
                    (
                        reservation_id,
                        date_paiement,
                        montant_centimes,
                        mode
                    )
                    VALUES
                    (
                        :reservation_id,
                        :date_paiement,
                        :montant_centimes,
                        :mode
                    )
                ");

                $stmt->execute([
                    'reservation_id' => $reservation_id,
                    'date_paiement' => $date_paiement,
                    'montant_centimes' => $montant_centimes,
                    'mode' => $mode
                ]);

                $pdo->commit();

                redirect('index.php');

            } else {

                $pdo->rollBack();
            }

        } catch (PDOException $error) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $errors[] = "Impossible d'ajouter le paiement.";
        }
    }
}

try {

    $stmt = $pdo->prepare("
        SELECT
            r.id,
            c.nom,
            c.prenom,

            DATEDIFF(r.date_fin, r.date_debut)
                * r.prix_jour_centimes
                - COALESCE((
                    SELECT SUM(p.montant_centimes)
                    FROM paiements p
                    WHERE p.reservation_id = r.id
                ), 0) AS solde_centimes

        FROM reservations r
        JOIN clients c ON r.client_id = c.id

        WHERE r.statut != 'annulee'

        HAVING solde_centimes > 0

        ORDER BY r.id
    ");

    $stmt->execute();

    $reservations = $stmt->fetchAll();

} catch (PDOException $error) {

    exit("Impossible de récupérer les réservations.");
}

?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter un paiement | Kraya</title>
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
        <h1>Ajouter un paiement</h1>
    </div>

    <section class="panel">

        <?php foreach ($errors as $error): ?>
            <p role="alert" style="color: red;">
                <?= e($error) ?>
            </p>
        <?php endforeach; ?>

        <form method="POST">

            <div class="fields">

                <label>
                    Réservation · reste dû

                    <select name="reservation_id" required>

                        <option value="">Choisir…</option>

                        <?php foreach ($reservations as $reservation): ?>

                            <option
                                value="<?= (int) $reservation['id'] ?>"
                                <?= $reservation_id == $reservation['id']
                                    ? 'selected' : '' ?>
                            >
                                <?= (int) $reservation['id'] ?> ·
                                <?= e($reservation['prenom']) ?>
                                <?= e($reservation['nom']) ?> ·
                                <?= number_format(
                                    $reservation['solde_centimes'] / 100,
                                    2, ',', ' '
                                ) ?> DH
                            </option>

                        <?php endforeach; ?>

                    </select>

                </label>

                <label>
                    Montant (centimes)

                    <input
                        type="number"
                        name="montant_centimes"
                        min="1"
                        step="1"
                        value="<?= e((string) $montant_centimes) ?>"
                        required
                    >
                </label>

                <label>
                    Date du paiement

                    <input
                        type="date"
                        name="date_paiement"
                        value="<?= e($date_paiement) ?>"
                        required
                    >
                </label>

                <label>
                    Mode de paiement

                    <select name="mode" required>

                        <option value="">Choisir…</option>

                        <?php foreach ($modes as $value => $label): ?>

                            <option
                                value="<?= e($value) ?>"
                                <?= $mode === $value ? 'selected' : '' ?>
                            >
                                <?= e($label) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </label>

            </div>

            <div class="actions">

                <button type="submit" class="primary">
                    Enregistrer
                </button>

                <a href="index.php" class="cancel">
                    Annuler
                </a>

            </div>

        </form>

    </section>

</main>

</body>
</html>