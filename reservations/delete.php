<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = db();

$error = '';

// Validation de l'identifiant
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("Identifiant invalide.");
}

// Liste des statuts
$statuts = [
    'en_attente' => 'En attente',
    'confirmee' => 'Confirmée',
    'en_cours' => 'En cours',
    'terminee' => 'Terminée',
    'annulee' => 'Annulée'
];

try {

    // Récupérer les informations de la réservation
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
        WHERE r.id = :id
    ");

    $stmt->execute([
        'id' => $id
    ]);

    $reservation = $stmt->fetch();

    if (!$reservation) {
        exit("Réservation introuvable.");
    }

    // Récupérer les paiements associés
    $stmt = $pdo->prepare("
        SELECT
            COUNT(*) AS nombre_paiements,
            COALESCE(SUM(montant_centimes), 0) AS total_paye
        FROM paiements
        WHERE reservation_id = :id
    ");

    $stmt->execute([
        'id' => $id
    ]);

    $paiements = $stmt->fetch();

} catch (PDOException $error) {
    exit("Impossible de récupérer la réservation.");
}

// Traitement de la suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $pdo->beginTransaction();

        // Verrouiller la réservation
        $stmt = $pdo->prepare("
            SELECT id
            FROM reservations
            WHERE id = :id
            FOR UPDATE
        ");

        $stmt->execute([
            'id' => $id
        ]);

        $reservationExiste = $stmt->fetchColumn();

        if ($reservationExiste === false) {

            $error = "Cette réservation n'existe plus.";

        } else {

            // Vérifier les paiements avant la suppression
            $stmt = $pdo->prepare("
                SELECT
                    COUNT(*) AS nombre_paiements,
                    COALESCE(SUM(montant_centimes), 0) AS total_paye
                FROM paiements
                WHERE reservation_id = :id
            ");

            $stmt->execute([
                'id' => $id
            ]);

            $paiements = $stmt->fetch();

            // Exiger une confirmation supplémentaire
            if (
                $paiements['nombre_paiements'] > 0
                && ($_POST['confirmation_paiements'] ?? '') !== '1'
            ) {

                $error = "Veuillez confirmer la suppression des paiements associés.";

            }
        }

        // Supprimer la réservation
        if ($error === '') {

            $stmt = $pdo->prepare("
                DELETE FROM reservations
                WHERE id = :id
            ");

            $stmt->execute([
                'id' => $id
            ]);

            $pdo->commit();

            redirect('index.php');

        } else {

            $pdo->rollBack();

        }

    } catch (PDOException $exception) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $error = "Impossible de supprimer la réservation.";
    }
}
?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Supprimer une réservation | Kraya</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<nav aria-label="Navigation principale">
    <a class="brand" href="/Kraya-php/index.php">Kraya</a>
    <a href="/Kraya-php/index.php">Accueil</a>
    <a href="/Kraya-php/clients/index.php">Clients</a>
    <a href="/Kraya-php/vehicules/index.php">Véhicules</a>
    <a href="/Kraya-php/reservations/index.php"
       aria-current="page">Réservations</a>
    <a href="/Kraya-php/paiements/index.php">Paiements</a>
    <a href="/Kraya-php/entretiens/index.php">Entretiens</a>
</nav>

<main>

    <div class="heading">
        <h1>Supprimer la réservation n° <?= $id ?></h1>
    </div>

    <section class="panel">

        <?php if ($error !== ''): ?>

            <p role="alert" style="color: red;">
                <?= e($error) ?>
            </p>

        <?php endif; ?>

        <p>
            Voulez-vous vraiment supprimer cette réservation ?
        </p>

        <p>
            <strong>Client :</strong>

            <?= e($reservation['prenom']) ?>
            <?= e($reservation['nom']) ?>
        </p>

        <p>
            <strong>Véhicule :</strong>

            <?= e($reservation['marque']) ?>
            <?= e($reservation['modele']) ?>
        </p>

        <p>
            <strong>Immatriculation :</strong>

            <?= e($reservation['immatriculation']) ?>
        </p>

        <p>
            <strong>Date de début :</strong>

            <?= date('d/m/Y', strtotime($reservation['date_debut'])) ?>
        </p>

        <p>
            <strong>Date de fin :</strong>

            <?= date('d/m/Y', strtotime($reservation['date_fin'])) ?>
        </p>

        <p>
            <strong>Montant total :</strong>

            <?= number_format(
                $reservation['total_centimes'] / 100,
                2, ',', ' '
            ) ?> DH
        </p>

        <p>
            <strong>Statut :</strong>

            <span class="badge <?= e($reservation['statut']) ?>">
                <?= e($statuts[$reservation['statut']]) ?>
            </span>
        </p>

        <p style="color: red;">
            Cette action est irréversible.
        </p>

        <form method="POST">

            <?php if ($paiements['nombre_paiements'] > 0): ?>

                <p role="alert" style="color: red;">

                    Attention ! Cette réservation possède

                    <strong>
                        <?= (int) $paiements['nombre_paiements'] ?>
                        paiement(s)
                    </strong>

                    pour un montant de

                    <strong>
                        <?= number_format(
                            $paiements['total_paye'] / 100,
                            2, ',', ' '
                        ) ?> DH.
                    </strong>

                    Ces paiements seront également supprimés.

                </p>

                <label>

                    <input type="checkbox"
                           name="confirmation_paiements"
                           value="1"
                           style="width: auto;"
                           required>

                    Je confirme la suppression des paiements associés.

                </label>

            <?php endif; ?>

            <div class="actions">

                <button type="submit" class="delete">
                    Confirmer la suppression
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