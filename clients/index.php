<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = db();

$recherche = trim(filter_input(INPUT_GET, 'recherche') ?? '');

try {

    $sql = "
        SELECT id, nom, prenom, telephone, ville
        FROM clients
    ";

    $params = [];

    if ($recherche !== '') {

        $sql .= " WHERE nom LIKE :recherche ESCAPE '!'";

        $terme = str_replace(
            ['!', '%', '_'],
            ['!!', '!%', '!_'],
            $recherche
        );

        $params['recherche'] = '%' . $terme . '%';
    }

    $sql .= " ORDER BY id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    $clients = $stmt->fetchAll();

} catch (PDOException $error) {

    exit("Impossible de récupérer les clients.");
}

?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clients | Kraya</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<nav aria-label="Navigation principale">
    <a class="brand" href="/Kraya-php/index.php">Kraya</a>
    <a href="/Kraya-php/index.php">Accueil</a>
    <a href="/Kraya-php/clients/index.php" aria-current="page">
        Clients
    </a>
    <a href="/Kraya-php/vehicules/index.php">Véhicules</a>
    <a href="/Kraya-php/reservations/index.php">Réservations</a>
    <a href="/Kraya-php/paiements/index.php">Paiements</a>
    <a href="/Kraya-php/entretiens/index.php">Entretiens</a>
</nav>

<main>

    <div class="heading">

        <h1>Liste des clients</h1>

        <a href="create.php" class="primary">
            + Ajouter un client
        </a>

    </div>

    <section class="panel" aria-label="Liste des clients">

        <form method="GET" class="search">

            <input
                type="search"
                name="recherche"
                aria-label="Nom"
                placeholder="Rechercher par nom"
                value="<?= e($recherche) ?>"
            >

            <button type="submit" class="primary">
                Rechercher
            </button>

            <a href="index.php" class="cancel">
                Réinitialiser
            </a>

        </form>

        <div class="scroll">

            <table>

                <thead>
                    <tr>
                        <th scope="col">Nom</th>
                        <th scope="col">Prénom</th>
                        <th scope="col">Téléphone</th>
                        <th scope="col">Ville</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($clients as $client): ?>

                        <tr>

                            <td>
                                <?= e($client['nom']) ?>
                            </td>

                            <td>
                                <?= e($client['prenom']) ?>
                            </td>

                            <td>
                                <?= e($client['telephone']) ?>
                            </td>

                            <td>
                                <?= e($client['ville'] ?? '') ?>
                            </td>

                            <td>

                                <a
                                    href="edit.php?id=<?= (int) $client['id'] ?>"
                                    class="edit"
                                >
                                    Modifier
                                </a>

                                <a
                                    href="delete.php?id=<?= (int) $client['id'] ?>"
                                    class="delete"
                                >
                                    Supprimer
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($clients)): ?>

                        <tr>
                            <td colspan="5">
                                Aucun client trouvé.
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