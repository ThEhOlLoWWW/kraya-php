<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../classes/Reservation.php';

function vehiculeDejaReserve(PDO $pdo, int $vehicule_id, string $date_debut, string $date_fin): bool
{
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM reservations
        WHERE vehicule_id = :vehicule_id
        AND statut IN ('en_attente', 'confirmee', 'en_cours')
        AND date_debut < :date_fin
        AND date_fin > :date_debut
    ");

    $stmt->execute([
        'vehicule_id' => $vehicule_id,
        'date_debut' => $date_debut,
        'date_fin' => $date_fin
    ]);

    return (int) $stmt->fetchColumn() > 0;
}

$pdo = db();

$errors = [];

$client_id = '';
$vehicule_id = '';
$date_debut = '';
$date_fin = '';
$caution = '';
$caution_centimes = 0;

// Récupérer les clients et les véhicules
try {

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

        // La clé correspond à l'identifiant envoyé par le formulaire.
        $clients[$client->getId()] = $client;
    }

    $stmt = $pdo->prepare("
        SELECT id, immatriculation, marque, modele, annee, carburant,
               couleur, prix_jour_centimes, kilometrage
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
} catch (PDOException $error) {
    exit("Impossible de récupérer les clients et les véhicules.");
} catch (Exception $e) {
    exit(e($e->getMessage()));
}

$formulaireEnvoye = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($formulaireEnvoye) {
    $client_id = filter_input(INPUT_POST, 'client_id', FILTER_VALIDATE_INT);
    $vehicule_id = filter_input(INPUT_POST, 'vehicule_id', FILTER_VALIDATE_INT);

    $date_debut = trim($_POST['date_debut'] ?? '');
    $date_fin = trim($_POST['date_fin'] ?? '');
    $caution = trim($_POST['caution'] ?? '');

    if (!$client_id || !isset($clients[$client_id])) {
        $errors[] = "Veuillez sélectionner un client valide.";
    }

    if (!$vehicule_id || !isset($vehicules[$vehicule_id])) {
        $errors[] = "Veuillez sélectionner un véhicule valide.";
    }

    // Validation de la caution
    if (!preg_match('/^[0-9]{1,4}(\.[0-9]{1,2})?$/', $caution)) {

        $errors[] = "Le format de la caution est invalide.";

    } else {

        $caution_centimes = (int) round($caution * 100);
    }
}

if ($formulaireEnvoye && empty($errors)) {
    $clientChoisi = $clients[$client_id];
    $vehiculeChoisi = $vehicules[$vehicule_id];

    try {
        $pdo->beginTransaction();

        // Verrouiller le véhicule et relire son tarif actuel.
        $stmt = $pdo->prepare("
            SELECT prix_jour_centimes
            FROM vehicules
            WHERE id = :id
            FOR UPDATE
        ");
        $stmt->execute(['id' => $vehiculeChoisi->getId()]);
        $prix_jour_centimes = $stmt->fetchColumn();

        if ($prix_jour_centimes === false) {
            throw new Exception("Véhicule introuvable.");
        }

        $reservation = new Reservation(
            $clientChoisi,
            $vehiculeChoisi,
            $date_debut,
            $date_fin,
            (int) $prix_jour_centimes,
            $caution_centimes
        );

        if (vehiculeDejaReserve($pdo, $vehicule_id, $date_debut, $date_fin)) {
            throw new Exception("Ce véhicule est déjà réservé sur cette période.");
        }

        $stmt = $pdo->prepare("
            INSERT INTO reservations
            (client_id, vehicule_id, date_debut, date_fin,
             prix_jour_centimes, caution_centimes, date_creation)
            VALUES
            (:client_id, :vehicule_id, :date_debut, :date_fin,
             :prix_jour_centimes, :caution_centimes, CURDATE())
        ");

        $stmt->execute([
            'client_id' => $reservation->getClient()->getId(),
            'vehicule_id' => $reservation->getVehicule()->getId(),
            'date_debut' => $reservation->getDateDebut(),
            'date_fin' => $reservation->getDateFin(),
            'prix_jour_centimes' => $reservation->getPrixJourCentimes(),
            'caution_centimes' => $reservation->getCautionCentimes()
        ]);

        $pdo->commit();
        redirect('index.php');
    } catch (PDOException $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        if (($error->errorInfo[1] ?? null) === 1062) {
            $errors[] = "Cette réservation existe déjà.";
        } else {
            $errors[] = "Impossible d'ajouter la réservation.";
        }
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $errors[] = $e->getMessage();
    }
}
?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter une réservation | Kraya</title>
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
        <h1>Ajouter une réservation</h1>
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

                                <?= e($client->nomComplet()) ?>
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

                            <option
                                value="<?= (int) $vehicule->getId() ?>"
                                <?= $vehicule_id == $vehicule->getId() ? 'selected' : '' ?>>

                                <?= e($vehicule->getMarque()) ?>
                                <?= e($vehicule->getModele()) ?>
                                - <?= e($vehicule->getImmatriculation()) ?>
                                - <?= $vehicule->getPrixJourCentimes() / 100 ?> DH/jour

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

            </div>

            <div class="actions">

                <button type="submit" class="primary">
                    Ajouter la réservation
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