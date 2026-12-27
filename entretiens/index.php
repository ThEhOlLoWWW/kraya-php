<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = db();

$vehicule_id = $_GET['vehicule_id'] ?? '';

try {

    $stmt = $pdo->prepare("
        SELECT id, marque, modele, immatriculation
        FROM vehicules
        ORDER BY marque, modele
    ");

    $stmt->execute();

    $vehicules = $stmt->fetchAll();

    $sql = "
        SELECT
            e.id,
            e.type,
            e.date_prevue,
            e.date_realisee,
            e.cout_centimes,
            v.marque,
            v.modele,
            v.immatriculation
        FROM entretiens e
        JOIN vehicules v ON e.vehicule_id = v.id
    ";

    $params = [];

    if ($vehicule_id !== '') {

        $vehicule_id = filter_var(
            $vehicule_id,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($vehicule_id === false) {
            exit("Identifiant du véhicule invalide.");
        }

        $sql .= " WHERE e.vehicule_id = :vehicule_id";

        $params['vehicule_id'] = $vehicule_id;
    }

    $sql .= " ORDER BY e.date_prevue DESC, e.id DESC";

    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    $entretiens = $stmt->fetchAll();

} catch (PDOException $error) {

    exit("Impossible de récupérer les entretiens.");
}

?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entretiens | Kraya</title>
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

        <h1>Entretiens</h1>

        <a href="create.php" class="primary">
            + Ajouter un entretien
        </a>

    </div>

    <section class="panel" aria-label="Entretiens">

        <form method="GET" class="search">

            <select name="vehicule_id" aria-label="Filtrer par véhicule">

                <option value="">Tous les véhicules</option>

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

            <button type="submit" class="primary">
                Filtrer
            </button>

            <a href="index.php" class="cancel">
                Réinitialiser
            </a>

        </form>

        <div class="scroll">

            <table>

                <thead>
                    <tr>
                        <th scope="col">Véhicule</th>
                        <th scope="col">Intervention</th>
                        <th scope="col">Date prévue</th>
                        <th scope="col">Date de réalisation</th>
                        <th scope="col">Coût</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($entretiens as $entretien): ?>

                        <tr>

                            <td>
                                <?= e($entretien['marque']) ?>
                                <?= e($entretien['modele']) ?>

                                <small>
                                    <?= e($entretien['immatriculation']) ?>
                                </small>
                            </td>

                            <td>
                                <?= e(ucfirst($entretien['type'])) ?>
                            </td>

                            <td>
                                <?= date(
                                    'd/m/Y',
                                    strtotime($entretien['date_prevue'])
                                ) ?>
                            </td>

                            <td>

                                <?php if ($entretien['date_realisee']): ?>

                                    <?= date(
                                        'd/m/Y',
                                        strtotime($entretien['date_realisee'])
                                    ) ?>

                                <?php else: ?>

                                    <span class="badge en_cours">
                                        Non réalisé
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>
                                <?= number_format(
                                    $entretien['cout_centimes'] / 100,
                                    2, ',', ' '
                                ) ?> DH
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($entretiens)): ?>

                        <tr>
                            <td colspan="5">
                                Aucun entretien trouvé.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>