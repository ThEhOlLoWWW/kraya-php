<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../classes/Paiement.php';

function chargerReservation(PDO $pdo, int $id): Reservation
{
    // Verrouiller la réservation jusqu'à la fin de la transaction.
    $stmt = $pdo->prepare("
        SELECT r.*, c.nom, c.prenom, c.telephone, c.email, c.ville, c.date_permis,
               v.immatriculation, v.marque, v.modele, v.annee, v.carburant,
               v.couleur, v.prix_jour_centimes AS prix_vehicule, v.kilometrage
        FROM reservations r
        JOIN clients c ON c.id = r.client_id
        JOIN vehicules v ON v.id = r.vehicule_id
        WHERE r.id = :id AND r.statut != 'annulee'
        FOR UPDATE
    ");
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        throw new Exception("Réservation introuvable ou annulée.");
    }

    $client = new Client(
        $row['nom'], $row['prenom'], $row['telephone'], $row['email'],
        $row['ville'], $row['date_permis'], $row['client_id']
    );

    $vehicule = new Vehicule(
        $row['immatriculation'], $row['marque'], $row['modele'], $row['annee'],
        $row['carburant'], $row['couleur'], $row['prix_vehicule'],
        $row['kilometrage'], $row['vehicule_id']
    );

    return new Reservation(
        $client, $vehicule, $row['date_debut'], $row['date_fin'],
        $row['prix_jour_centimes'], $row['caution_centimes'],
        $row['statut'], $row['date_creation'], $row['id']
    );
}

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

    try {
        if ($reservation_id <= 0) {
            throw new Exception("Veuillez sélectionner une réservation valide.");
        }

        if (!is_int($montant_centimes) || $montant_centimes > 2147483647) {
            throw new Exception("Le montant doit être un entier valide en centimes.");
        }

        $pdo->beginTransaction();
        $reservation = chargerReservation($pdo, $reservation_id);

        // Relire le total au moment de l'enregistrement.
        $stmt = $pdo->prepare("
            SELECT COALESCE(SUM(montant_centimes), 0)
            FROM paiements
            WHERE reservation_id = :id
        ");
        $stmt->execute(['id' => $reservation_id]);
        $dejaPaye = (int) $stmt->fetchColumn();

        $paiement = new Paiement(
            $reservation, $date_paiement, $montant_centimes, $mode, $dejaPaye
        );

        $stmt = $pdo->prepare("
            INSERT INTO paiements (reservation_id, date_paiement, montant_centimes, mode)
            VALUES (:reservation_id, :date_paiement, :montant_centimes, :mode)
        ");
        $stmt->execute([
            'reservation_id' => $reservation->getId(),
            'date_paiement' => $paiement->getDatePaiement(),
            'montant_centimes' => $paiement->getMontantCentimes(),
            'mode' => $paiement->getMode()
        ]);

        $pdo->commit();
        redirect('index.php');
    } catch (Exception $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $errors[] = $error instanceof PDOException
            ? "Impossible d'ajouter le paiement."
            : $error->getMessage();
    }
}

// Afficher uniquement les réservations avec un solde positif.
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