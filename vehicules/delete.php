<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = db();

$error = '';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("Identifiant invalide.");
}

try {
    $stmt = $pdo->prepare("
        SELECT * FROM vehicules WHERE id = :id
    ");

    $stmt->execute(['id' => $id]);

    $vehicule = $stmt->fetch();

    if (!$vehicule) {
        exit("Véhicule introuvable.");
    }

} catch (PDOException $e) {
    exit("Impossible de récupérer le véhicule.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        // Vérifier si le véhicule possède des réservations
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM reservations
            WHERE vehicule_id = :id
        ");

        $stmt->execute(['id' => $id]);

        $nombreReservations = (int) $stmt->fetchColumn();

        if ($nombreReservations > 0) {

            $error = "Impossible de supprimer ce véhicule car il possède des réservations.";

        } else {

            // Supprimer le véhicule
            $stmt = $pdo->prepare("
                DELETE FROM vehicules WHERE id = :id
            ");

            $stmt->execute(['id' => $id]);

            redirect('index.php');
        }

    } catch (PDOException $e) {

        if (($e->errorInfo[1] ?? null) === 1451) {
            $error = "Impossible de supprimer ce véhicule car il possède des réservations ou des entretiens.";
        } else {
            $error = "Impossible de supprimer le véhicule.";
        }
    }
}
?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Supprimer un véhicule | Kraya</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<nav aria-label="Navigation principale">
    <a class="brand" href="/Kraya-php/index.php">Kraya</a>
    <a href="/Kraya-php/index.php">Accueil</a>
    <a href="/Kraya-php/clients/index.php">Clients</a>
    <a href="/Kraya-php/vehicules/index.php"
       aria-current="page">Véhicules</a>
    <a href="/Kraya-php/reservations/index.php">Réservations</a>
    <a href="/Kraya-php/paiements/index.php">Paiements</a>
    <a href="/Kraya-php/entretiens/index.php">Entretiens</a>
</nav>

<main>

    <div class="heading">
        <h1>Supprimer un véhicule</h1>
    </div>

    <section class="panel">

        <?php if ($error !== ''): ?>
            <p role="alert" style="color: red;">
                <?= e($error) ?>
            </p>
        <?php endif; ?>

        <p>Voulez-vous vraiment supprimer ce véhicule ?</p>

        <p>
            <strong>Véhicule :</strong>
            <?= e($vehicule['marque']) ?>
            <?= e($vehicule['modele']) ?>
        </p>

        <p>
            <strong>Immatriculation :</strong>
            <?= e($vehicule['immatriculation']) ?>
        </p>

        <p>
            <strong>Année :</strong>
            <?= e($vehicule['annee']) ?>
        </p>

        <p>Cette action est irréversible.</p>

        <form method="POST">

            <div class="actions">

                <button type="submit" class="delete">
                    Supprimer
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