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
        SELECT * FROM clients WHERE id = :id
    ");

    $stmt->execute(['id' => $id]);

    $client = $stmt->fetch();

    if (!$client) {
        exit("Client introuvable.");
    }

} catch (PDOException $e) {
    exit("Impossible de récupérer le client.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        // Vérifier si le client possède des réservations
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM reservations
            WHERE client_id = :id
        ");

        $stmt->execute(['id' => $id]);

        $nombreReservations = (int) $stmt->fetchColumn();

        if ($nombreReservations > 0) {

            $error = "Impossible de supprimer ce client car il possède des réservations.";

        } else {

            // Supprimer le client
            $stmt = $pdo->prepare("
                DELETE FROM clients WHERE id = :id
            ");

            $stmt->execute(['id' => $id]);

            redirect('index.php');
        }

    } catch (PDOException $e) {

        if (($e->errorInfo[1] ?? null) === 1451) {
            $error = "Impossible de supprimer ce client car il possède des réservations.";
        } else {
            $error = "Impossible de supprimer le client.";
        }
    }
}
?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Supprimer un client | Kraya</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<nav aria-label="Navigation principale">
    <a class="brand" href="/Kraya-php/index.php">Kraya</a>
    <a href="/Kraya-php/index.php">Accueil</a>
    <a href="/Kraya-php/clients/index.php" aria-current="page">Clients</a>
    <a href="/Kraya-php/vehicules/index.php">Véhicules</a>
    <a href="/Kraya-php/reservations/index.php">Réservations</a>
    <a href="/Kraya-php/paiements/index.php">Paiements</a>
    <a href="/Kraya-php/entretiens/index.php">Entretiens</a>
</nav>

<main>

    <div class="heading">
        <h1>Supprimer un client</h1>
    </div>

    <section class="panel">

        <?php if ($error !== ''): ?>
            <p role="alert" style="color: red;">
                <?= e($error) ?>
            </p>
        <?php endif; ?>

        <h2>Confirmer la suppression</h2>

        <p>
            Voulez-vous vraiment supprimer ce client ?
        </p>

        <p>
            <strong>Nom :</strong>
            <?= e($client['nom']) ?>
        </p>

        <p>
            <strong>Prénom :</strong>
            <?= e($client['prenom']) ?>
        </p>

        <p>
            <strong>Téléphone :</strong>
            <?= e($client['telephone']) ?>
        </p>

        <p>Cette action est irréversible.</p>

        <form method="POST">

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