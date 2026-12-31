<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../classes/Reservation.php';

function vehiculeDejaReserve(
    PDO $pdo,
    int $vehicule_id,
    string $date_debut,
    string $date_fin,
    int $id
): bool {
    // Exclure la réservation en cours de modification.
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM reservations
        WHERE vehicule_id = :vehicule_id
        AND id <> :id
        AND statut IN ('en_attente', 'confirmee', 'en_cours')
        AND date_debut < :date_fin
        AND date_fin > :date_debut
    ");
    $stmt->execute([
        'vehicule_id' => $vehicule_id,
        'id' => $id,
        'date_debut' => $date_debut,
        'date_fin' => $date_fin
    ]);

    return (int) $stmt->fetchColumn() > 0;
}

function totalDejaPaye(PDO $pdo, int $id): int
{
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(montant_centimes), 0)
        FROM paiements
        WHERE reservation_id = :id
    ");
    $stmt->execute(['id' => $id]);

    return (int) $stmt->fetchColumn();
}

$pdo = db();

$errors = [];

// Validation de l'identifiant
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("Identifiant invalide.");
}

// Liste des statuts autorisés
$statuts = [
    'en_attente' => 'En attente',
    'confirmee' => 'Confirmée',
    'en_cours' => 'En cours',
    'terminee' => 'Terminée',
    'annulee' => 'Annulée'
];

try {
    // Récupérer la réservation
    $stmt = $pdo->prepare("
        SELECT * FROM reservations
        WHERE id = :id
    ");
    $stmt->execute(['id' => $id]);

    $rowReservation = $stmt->fetch();

    if (!$rowReservation) {
        exit("Réservation introuvable.");
    }

    // Récupérer les clients
    $stmt = $pdo->prepare("
        SELECT id, nom, prenom, telephone, email, ville, date_permis
        FROM clients
        ORDER BY nom, prenom
    ");

    $stmt->execute();
    $rows = $stmt->fetchAll();

    $clients = [];

    foreach ($rows as $row) {
        $client = new Client(
            $row['nom'],
            $row['prenom'],
            $row['telephone'],
            $row['email'],
            $row['ville'],
            $row['date_permis'],
            $row['id']
        );

        $clients[$client->getId()] = $client;
    }

    // Récupérer les véhicules
    $stmt = $pdo->prepare("
        SELECT id, immatriculation, marque, modele, annee,
            carburant, couleur, prix_jour_centimes, kilometrage
        FROM vehicules
        ORDER BY marque, modele
    ");

    $stmt->execute();
    $rows = $stmt->fetchAll();

    $vehicules = [];

    foreach ($rows as $row) {
        $vehicule = new Vehicule(
            $row['immatriculation'],
            $row['marque'],
            $row['modele'],
            $row['annee'],
            $row['carburant'],
            $row['couleur'],
            $row['prix_jour_centimes'],
            $row['kilometrage'],
            $row['id']
        );

        $vehicules[$vehicule->getId()] = $vehicule;
    }

    $clientChoisi = $clients[$rowReservation['client_id']];
    $vehiculeChoisi = $vehicules[$rowReservation['vehicule_id']];

    $reservation = new Reservation(
        $clientChoisi,
        $vehiculeChoisi,
        $rowReservation['date_debut'],
        $rowReservation['date_fin'],
        $rowReservation['prix_jour_centimes'],
        $rowReservation['caution_centimes'],
        $rowReservation['statut'],
        $rowReservation['date_creation'],
        $rowReservation['id']
    );

} catch (PDOException $error) {
    exit("Impossible de récupérer les données.");
} catch (Exception $e){
    exit(e($e->getMessage()));
}

// Pré-remplissage du formulaire
$client_id = $reservation->getClient()->getId();
$vehicule_id = $reservation->getVehicule()->getId();
$date_debut = $reservation->getDateDebut();
$date_fin = $reservation->getDateFin();
$caution_centimes = $reservation->getCautionCentimes();
$caution = $caution_centimes / 100;
$statut = $reservation->getStatut();

// Vérifier les données du formulaire avant de verrouiller les lignes.
$formulaireEnvoye = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($formulaireEnvoye) {
    $client_id = filter_input(INPUT_POST, 'client_id', FILTER_VALIDATE_INT);
    $vehicule_id = filter_input(INPUT_POST, 'vehicule_id', FILTER_VALIDATE_INT);

    $date_debut = trim($_POST['date_debut'] ?? '');
    $date_fin = trim($_POST['date_fin'] ?? '');
    $caution = trim($_POST['caution'] ?? '');
    $statut = trim($_POST['statut'] ?? '');

    if (!$client_id || !isset($clients[$client_id])) {
        $errors[] = "Veuillez sélectionner un client valide.";
    }

    if (!$vehicule_id || !isset($vehicules[$vehicule_id])) {
        $errors[] = "Veuillez sélectionner un véhicule valide.";
    }

    if (!preg_match('/^[0-9]{1,4}(\.[0-9]{1,2})?$/', $caution)) {
        $errors[] = "Le format de la caution est invalide.";
    } else {
        $caution_centimes = (int) round($caution * 100);
    }
}

// Modifier la réservation uniquement si le formulaire est valide.
if ($formulaireEnvoye && empty($errors)) {
    $clientChoisi = $clients[$client_id];
    $vehiculeChoisi = $vehicules[$vehicule_id];

    try {
        $pdo->beginTransaction();

        // Verrouiller le véhicule choisi et lire son tarif actuel.
        $stmt = $pdo->prepare("
            SELECT prix_jour_centimes
            FROM vehicules
            WHERE id = :id
            FOR UPDATE
        ");
        $stmt->execute(['id' => $vehicule_id]);
        $prix_jour_centimes = $stmt->fetchColumn();

        if ($prix_jour_centimes === false) {
            throw new Exception("Véhicule introuvable.");
        }

        // Relire la réservation sous verrou avant de choisir le tarif.
        $stmt = $pdo->prepare("
            SELECT vehicule_id, prix_jour_centimes
            FROM reservations
            WHERE id = :id
            FOR UPDATE
        ");
        $stmt->execute(['id' => $id]);
        $reservation_actuelle = $stmt->fetch();

        if (!$reservation_actuelle) {
            throw new Exception("Réservation introuvable.");
        }

        // Même véhicule : conserver le tarif convenu à la réservation.
        if ($vehicule_id == $reservation_actuelle['vehicule_id']) {
            $prix_jour_centimes = $reservation_actuelle['prix_jour_centimes'];
        }

        $reservationModifiee = new Reservation(
            $clientChoisi,
            $vehiculeChoisi,
            $date_debut,
            $date_fin,
            $prix_jour_centimes,
            $caution_centimes,
            $statut,
            $reservation->getDateCreation(),
            $id
        );

        $statutActif = in_array($statut, ['en_attente', 'confirmee', 'en_cours'], true);

        if ($statutActif && vehiculeDejaReserve($pdo, $vehicule_id, $date_debut, $date_fin, $id)) {
            throw new Exception("Ce véhicule est déjà réservé sur cette période.");
        }

        $total_paye = totalDejaPaye($pdo, $id);
        $nouveau_total = $reservationModifiee->prixTotal();

        if ($nouveau_total < $total_paye) {
            $montant = number_format($total_paye / 100, 2, ',', ' ');
            throw new Exception("Le nouveau total est inférieur au montant déjà payé de $montant DH.");
        }

        $stmt = $pdo->prepare("
            UPDATE reservations
            SET client_id = :client_id,
                vehicule_id = :vehicule_id,
                date_debut = :date_debut,
                date_fin = :date_fin,
                prix_jour_centimes = :prix_jour_centimes,
                caution_centimes = :caution_centimes,
                statut = :statut
            WHERE id = :id
        ");
        $stmt->execute([
            'client_id' => $reservationModifiee->getClient()->getId(),
            'vehicule_id' => $reservationModifiee->getVehicule()->getId(),
            'date_debut' => $reservationModifiee->getDateDebut(),
            'date_fin' => $reservationModifiee->getDateFin(),
            'prix_jour_centimes' => $reservationModifiee->getPrixJourCentimes(),
            'caution_centimes' => $reservationModifiee->getCautionCentimes(),
            'statut' => $reservationModifiee->getStatut(),
            'id' => $reservationModifiee->getId()
        ]);

        $pdo->commit();
        redirect('index.php');
    } catch (PDOException $error) {
        if (($error->errorInfo[1] ?? null) === 1062) {
            $errors[] = "Ce client possède déjà une réservation à cette date.";
        } else {
            $errors[] = "Impossible de modifier la réservation.";
        }
    } catch (Exception $error) {
        $errors[] = $error->getMessage();
    } finally {
        // Après un commit réussi, il ne reste aucune transaction à annuler.
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }
}
?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier une réservation | Kraya</title>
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
        <h1>Modifier la réservation n° <?= $id ?></h1>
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
                    Client

                    <select name="client_id" required>

                        <option value="">Choisir un client</option>

                        <?php foreach ($clients as $client): ?>

                            <option
                                value="<?= (int) $client->getId() ?>"
                                <?= $client_id == $client->getId() ? 'selected' : '' ?>>

                                <?= e($client->getPrenom()) ?>
                                <?= e($client->getNom()) ?>
                                - <?= e($client->getTelephone()) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </label>

                <label>
                    Véhicule

                    <select name="vehicule_id" required>

                        <option value="">Choisir un véhicule</option>

                        <?php foreach ($vehicules as $vehicule): ?>
                            <?php
                            if ($vehicule->getId() == $reservation->getVehicule()->getId()) {
                                $prix = $reservation->getPrixJourCentimes();
                            } else {
                                $prix = $vehicule->getPrixJourCentimes();
                            }
                            ?>

                            <option
                                value="<?= (int) $vehicule->getId() ?>"
                                <?= $vehicule_id == $vehicule->getId() ? 'selected' : '' ?>>

                                <?= e($vehicule->getMarque()) ?>
                                <?= e($vehicule->getModele()) ?>
                                - <?= e($vehicule->getImmatriculation()) ?>
                                - <?= $prix / 100 ?> DH/jour

                            </option>

                        <?php endforeach; ?>

                    </select>
                </label>

                <label>
                    Date de début

                    <input type="date"
                           name="date_debut"
                           value="<?= e($date_debut) ?>"
                           required>
                </label>

                <label>
                    Date de fin

                    <input type="date"
                           name="date_fin"
                           value="<?= e($date_fin) ?>"
                           required>
                </label>

                <label>
                    Caution (DH)

                    <input type="number"
                           name="caution"
                           min="0"
                           max="5000"
                           step="0.01"
                           value="<?= e($caution) ?>"
                           required>
                </label>

                <label>
                    Statut

                    <select name="statut" required>

                        <?php foreach ($statuts as $valeur => $libelle): ?>

                            <option
                                value="<?= e($valeur) ?>"
                                <?= $statut === $valeur ? 'selected' : '' ?>>

                                <?= e($libelle) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </label>

            </div>

            <div class="actions">

                <button type="submit" class="primary">
                    Enregistrer les modifications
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