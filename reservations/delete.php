<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../classes/Reservation.php';

function recupererPaiements(PDO $pdo, int $id): array
{
    $stmt = $pdo->prepare("
        SELECT COUNT(*) AS nombre_paiements,
               COALESCE(SUM(montant_centimes), 0) AS total_paye
        FROM paiements
        WHERE reservation_id = :id
    ");
    $stmt->execute(['id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function recupererReservation(PDO $pdo, int $id): Reservation
{
    $stmt = $pdo->prepare("
        SELECT r.id, r.client_id, r.vehicule_id, r.date_debut, r.date_fin,
               r.prix_jour_centimes, r.caution_centimes, r.statut, r.date_creation,
               c.nom, c.prenom, c.telephone, c.email, c.ville, c.date_permis,
               v.immatriculation, v.marque, v.modele, v.annee, v.carburant,
               v.couleur, v.prix_jour_centimes AS prix_vehicule, v.kilometrage
        FROM reservations r
        JOIN clients c ON c.id = r.client_id
        JOIN vehicules v ON v.id = r.vehicule_id
        WHERE r.id = :id
    ");
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        throw new Exception("Réservation introuvable.");
    }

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

    return new Reservation(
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
}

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

$pdo = db();
$error = '';

try {
    $reservation = recupererReservation($pdo, $id);
    $paiements = recupererPaiements($pdo, $id);
} catch (PDOException $exception) {
    exit("Impossible de récupérer la réservation.");
} catch (Exception $exception) {
    exit(e($exception->getMessage()));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("SELECT id FROM reservations WHERE id = :id FOR UPDATE");
        $stmt->execute(['id' => $id]);

        if ($stmt->fetchColumn() === false) {
            throw new Exception("Cette réservation n'existe plus.");
        }

        // Un paiement a pu être ajouté depuis l'affichage du formulaire.
        $paiements = recupererPaiements($pdo, $id);
        $confirmation = ($_POST['confirmation_paiements'] ?? '') === '1';

        if ($paiements['nombre_paiements'] > 0 && !$confirmation) {
            throw new Exception("Veuillez confirmer la suppression des paiements associés.");
        }

        $stmt = $pdo->prepare("DELETE FROM reservations WHERE id = :id");
        $stmt->execute(['id' => $id]);

        $pdo->commit();
        redirect('index.php');
    } catch (PDOException $exception) {
        $error = "Impossible de supprimer la réservation.";
    } catch (Exception $exception) {
        $error = $exception->getMessage();
    } finally {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }
}

$vehicule = $reservation->getVehicule();
$statut = $reservation->getStatut();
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
        <h1>Supprimer la réservation n° <?= (int) $reservation->getId() ?></h1>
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
            <?= e($reservation->getClient()->nomComplet()) ?>
        </p>

        <p>
            <strong>Véhicule :</strong>
            <?= e($vehicule->getMarque()) ?>
            <?= e($vehicule->getModele()) ?>
        </p>

        <p>
            <strong>Immatriculation :</strong>
            <?= e($vehicule->getImmatriculation()) ?>
        </p>

        <p>
            <strong>Date de début :</strong>
            <?= date('d/m/Y', strtotime($reservation->getDateDebut())) ?>
        </p>

        <p>
            <strong>Date de fin :</strong>
            <?= date('d/m/Y', strtotime($reservation->getDateFin())) ?>
        </p>

        <p>
            <strong>Montant total :</strong>
            <?= number_format(
                $reservation->prixTotal() / 100,
                2, ',', ' '
            ) ?> DH
        </p>

        <p>
            <strong>Statut :</strong>
            <span class="badge <?= e($statut) ?>">
                <?= e($statuts[$statut]) ?>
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