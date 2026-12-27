<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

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

    $reservation = $stmt->fetch();

    if (!$reservation) {
        exit("Réservation introuvable.");
    }

    // Récupérer les clients
    $stmt = $pdo->prepare("
        SELECT id, nom, prenom, telephone
        FROM clients
        ORDER BY nom, prenom
    ");

    $stmt->execute();
    $clients = $stmt->fetchAll();

    // Récupérer les véhicules
    $stmt = $pdo->prepare("
        SELECT id, marque, modele, immatriculation, prix_jour_centimes
        FROM vehicules
        ORDER BY marque, modele
    ");

    $stmt->execute();
    $vehicules = $stmt->fetchAll();

} catch (PDOException $error) {
    exit("Impossible de récupérer les données.");
}

// Pré-remplissage du formulaire
$client_id = $reservation['client_id'];
$vehicule_id = $reservation['vehicule_id'];
$date_debut = $reservation['date_debut'];
$date_fin = $reservation['date_fin'];
$caution_centimes = $reservation['caution_centimes'];
$caution = $caution_centimes / 100;
$statut = $reservation['statut'];

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $client_id = filter_input(INPUT_POST, 'client_id', FILTER_VALIDATE_INT);
    $vehicule_id = filter_input(INPUT_POST, 'vehicule_id', FILTER_VALIDATE_INT);

    $date_debut = trim($_POST['date_debut'] ?? '');
    $date_fin = trim($_POST['date_fin'] ?? '');
    $caution = trim($_POST['caution'] ?? '');
    $statut = trim($_POST['statut'] ?? '');

    // Validation du client
    if (!$client_id || !in_array($client_id, array_column($clients, 'id'))) {
        $errors[] = "Veuillez sélectionner un client valide.";
    }

    // Validation du véhicule
    if (!$vehicule_id || !in_array($vehicule_id, array_column($vehicules, 'id'))) {
        $errors[] = "Veuillez sélectionner un véhicule valide.";
    }

    // Validation des dates
    $debut = DateTime::createFromFormat('!Y-m-d', $date_debut);
    $fin = DateTime::createFromFormat('!Y-m-d', $date_fin);

    if (!$debut || $debut->format('Y-m-d') !== $date_debut) {
        $errors[] = "La date de début est invalide.";
    }

    if (!$fin || $fin->format('Y-m-d') !== $date_fin) {
        $errors[] = "La date de fin est invalide.";
    }

    if ($debut && $fin && $fin <= $debut) {
        $errors[] = "La date de fin doit être après la date de début.";
    }

    // Validation de la caution
    if (!preg_match('/^[0-9]{1,4}(\.[0-9]{1,2})?$/', $caution)) {

        $errors[] = "Le format de la caution est invalide.";

    } else {

        $caution_centimes = (int) round($caution * 100);

        if ($caution_centimes < 0 || $caution_centimes > 500000) {
            $errors[] = "La caution doit être comprise entre 0 et 5000 DH.";
        }
    }

    // Validation du statut
    if (!isset($statuts[$statut])) {
        $errors[] = "Le statut est invalide.";
    }

    if (empty($errors)) {

        try {

            $pdo->beginTransaction();

            // Récupérer et verrouiller le véhicule
            $stmt = $pdo->prepare("
                SELECT prix_jour_centimes
                FROM vehicules
                WHERE id = :id
                FOR UPDATE
            ");

            $stmt->execute([
                'id' => $vehicule_id
            ]);

            $prix_jour_centimes = $stmt->fetchColumn();

            if ($prix_jour_centimes === false) {
                $errors[] = "Véhicule introuvable.";
            }

            // Vérifier que la réservation existe toujours
            $stmt = $pdo->prepare("
                SELECT vehicule_id, prix_jour_centimes
                FROM reservations
                WHERE id = :id
                FOR UPDATE
            ");

            $stmt->execute(['id' => $id]);

            $reservation_actuelle = $stmt->fetch();

            if (!$reservation_actuelle) {

                $errors[] = "Réservation introuvable.";

            } elseif ($vehicule_id == $reservation_actuelle['vehicule_id']) {

                // Conserver le prix initial si le véhicule reste identique
                $prix_jour_centimes = $reservation_actuelle['prix_jour_centimes'];

            }

            // Vérifier la disponibilité du véhicule
            if (in_array($statut, ['en_attente', 'confirmee', 'en_cours'])) {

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

                $nombreReservations = (int) $stmt->fetchColumn();

                if ($nombreReservations > 0) {
                    $errors[] = "Ce véhicule est déjà réservé sur cette période.";
                }
            }

            // Modifier la réservation
            if (empty($errors)) {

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
                    'client_id' => $client_id,
                    'vehicule_id' => $vehicule_id,
                    'date_debut' => $date_debut,
                    'date_fin' => $date_fin,
                    'prix_jour_centimes' => $prix_jour_centimes,
                    'caution_centimes' => $caution_centimes,
                    'statut' => $statut,
                    'id' => $id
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

            if (($error->errorInfo[1] ?? null) === 1062) {
                $errors[] = "Ce client possède déjà une réservation à cette date.";
            } else {
                $errors[] = "Impossible de modifier la réservation.";
            }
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
                                value="<?= (int) $client['id'] ?>"
                                <?= $client_id == $client['id'] ? 'selected' : '' ?>>

                                <?= e($client['prenom']) ?>
                                <?= e($client['nom']) ?>
                                - <?= e($client['telephone']) ?>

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
                            if ($vehicule['id'] == $reservation['vehicule_id']) {
                                $prix = $reservation['prix_jour_centimes'];
                            } else {
                                $prix = $vehicule['prix_jour_centimes'];
                            }
                            ?>

                            <option
                                value="<?= (int) $vehicule['id'] ?>"
                                <?= $vehicule_id == $vehicule['id'] ? 'selected' : '' ?>>

                                <?= e($vehicule['marque']) ?>
                                <?= e($vehicule['modele']) ?>
                                - <?= e($vehicule['immatriculation']) ?>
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
</html><!doctype html>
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
                                value="<?= (int) $client['id'] ?>"
                                <?= $client_id == $client['id'] ? 'selected' : '' ?>>

                                <?= e($client['prenom']) ?>
                                <?= e($client['nom']) ?>
                                - <?= e($client['telephone']) ?>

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
                            if ($vehicule['id'] == $reservation['vehicule_id']) {
                                $prix = $reservation['prix_jour_centimes'];
                            } else {
                                $prix = $vehicule['prix_jour_centimes'];
                            }
                            ?>

                            <option
                                value="<?= (int) $vehicule['id'] ?>"
                                <?= $vehicule_id == $vehicule['id'] ? 'selected' : '' ?>>

                                <?= e($vehicule['marque']) ?>
                                <?= e($vehicule['modele']) ?>
                                - <?= e($vehicule['immatriculation']) ?>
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