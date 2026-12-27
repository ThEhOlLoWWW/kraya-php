<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = db();

$errors = [];

$vehicule_id = '';
$type = '';
$date_prevue = '';
$date_realisee = '';
$cout_centimes = '';

try {

    $stmt = $pdo->prepare("
        SELECT id, marque, modele, immatriculation
        FROM vehicules
        ORDER BY marque, modele
    ");

    $stmt->execute();

    $vehicules = $stmt->fetchAll();

} catch (PDOException $error) {

    exit("Impossible de récupérer les véhicules.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $vehicule_id = filter_input(
        INPUT_POST,
        'vehicule_id',
        FILTER_VALIDATE_INT
    );

    $type = trim(filter_input(INPUT_POST, 'type') ?? '');

    $date_prevue = trim(filter_input(INPUT_POST, 'date_prevue') ?? '');

    $date_realisee = trim(filter_input(INPUT_POST, 'date_realisee') ?? '');

    $cout_centimes = filter_input(
        INPUT_POST,
        'cout_centimes',
        FILTER_VALIDATE_INT
    );

    if (!$vehicule_id || $vehicule_id <= 0) {

        $errors[] = "Veuillez sélectionner un véhicule valide.";

    } elseif (!in_array($vehicule_id, array_column($vehicules, 'id'))) {

        $errors[] = "Ce véhicule n'existe pas.";
    }

    if ($type === '' || mb_strlen($type) > 100) {

        $errors[] = "Le type d'intervention doit contenir entre 1 et 100 caractères.";
    }

    $date = DateTime::createFromFormat('Y-m-d', $date_prevue);

    if (!$date || $date->format('Y-m-d') !== $date_prevue
        || $date_prevue < '1000-01-01') {

        $errors[] = "La date prévue est invalide.";
    }

    if ($date_realisee !== '') {

        $date = DateTime::createFromFormat('Y-m-d', $date_realisee);

        if (!$date || $date->format('Y-m-d') !== $date_realisee
            || $date_realisee < '1000-01-01') {

            $errors[] = "La date de réalisation est invalide.";
        }
    }

    if ($cout_centimes === false || $cout_centimes === null
        || $cout_centimes < 0 || $cout_centimes > 2147483647) {

        $errors[] = "Le coût doit être un entier positif ou nul valide.";
    }

    if (empty($errors)) {

        try {

            $stmt = $pdo->prepare("
                INSERT INTO entretiens
                (
                    vehicule_id,
                    type,
                    date_prevue,
                    date_realisee,
                    cout_centimes
                )
                VALUES
                (
                    :vehicule_id,
                    :type,
                    :date_prevue,
                    :date_realisee,
                    :cout_centimes
                )
            ");

            $stmt->execute([
                'vehicule_id' => $vehicule_id,
                'type' => $type,
                'date_prevue' => $date_prevue,
                'date_realisee' => $date_realisee !== ''
                    ? $date_realisee : null,
                'cout_centimes' => $cout_centimes
            ]);

            redirect('index.php');

        } catch (PDOException $error) {

            $errors[] = "Impossible d'ajouter l'entretien.";
        }
    }
}

?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter un entretien | Kraya</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<nav aria-label="Navigation principale">
    <a class="brand" href="/Kraya-php/index.php">Kraya</a>
    <a href="/Kraya-php/index.php">Accueil</a>
    <a href="/Kraya-php/clients/index.php">Clients</a>
    <a href="/Kraya-php/vehicules/index.php">Véhicules</a>
    <a href="/Kraya-php/reservations/index.php">Réservations</a>
    <a href="/Kraya-php/paiements/index.php">Paiements</a>
    <a href="/Kraya-php/entretiens/index.php" aria-current="page">
        Entretiens
    </a>
</nav>

<main>

    <div class="heading">
        <h1>Ajouter un entretien</h1>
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
                    Véhicule

                    <select name="vehicule_id" required>

                        <option value="">Choisir…</option>

                        <?php foreach ($vehicules as $vehicule): ?>

                            <option
                                value="<?= (int) $vehicule['id'] ?>"
                                <?= $vehicule_id == $vehicule['id']
                                    ? 'selected' : '' ?>
                            >
                                <?= e($vehicule['marque']) ?>
                                <?= e($vehicule['modele']) ?>
                                ·
                                <?= e($vehicule['immatriculation']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </label>

                <label>
                    Intervention

                    <input
                        type="text"
                        name="type"
                        maxlength="100"
                        value="<?= e($type) ?>"
                        required
                    >
                </label>

                <label>
                    Date prévue

                    <input
                        type="date"
                        name="date_prevue"
                        value="<?= e($date_prevue) ?>"
                        required
                    >
                </label>

                <label>
                    Date de réalisation (facultative)

                    <input
                        type="date"
                        name="date_realisee"
                        value="<?= e($date_realisee) ?>"
                    >
                </label>

                <label>
                    Coût (centimes)

                    <input
                        type="number"
                        name="cout_centimes"
                        min="0"
                        step="1"
                        value="<?= e((string) $cout_centimes) ?>"
                        required
                    >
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