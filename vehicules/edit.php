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

// Récupération du véhicule
try {
    $stmt = $pdo->prepare("
        SELECT * FROM vehicules WHERE id = :id
    ");

    $stmt->execute(['id' => $id]);

    $vehicule = $stmt->fetch();

    if (!$vehicule) {
        exit("Véhicule introuvable.");
    }

} catch (PDOException $error) {
    exit("Impossible de récupérer le véhicule.");
}

// Pré-remplissage du formulaire
$immatriculation = $vehicule['immatriculation'];
$marque = $vehicule['marque'];
$modele = $vehicule['modele'];
$annee = $vehicule['annee'];
$carburant = $vehicule['carburant'];
$couleur = $vehicule['couleur'];
$prix_jour = $vehicule['prix_jour_centimes'] / 100;
$kilometrage = $vehicule['kilometrage'];

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $immatriculation = strtoupper(trim($_POST['immatriculation'] ?? ''));
    $marque = trim($_POST['marque'] ?? '');
    $modele = trim($_POST['modele'] ?? '');
    $annee = trim($_POST['annee'] ?? '');
    $carburant = trim($_POST['carburant'] ?? '');
    $couleur = trim($_POST['couleur'] ?? '');
    $prix_jour = trim($_POST['prix_jour'] ?? '');
    $kilometrage = trim($_POST['kilometrage'] ?? '');

    // Validation de l'immatriculation
    if (!preg_match('/^[0-9]{5}-[A-Z]-[0-9]$/', $immatriculation)) {
        $errors[] = "L'immatriculation est invalide. Exemple : 12345-A-6.";
    }

    // Validation de la marque
    if ($marque === '' || mb_strlen($marque) > 50) {
        $errors[] = "La marque est obligatoire (50 caractères maximum).";
    }

    // Validation du modèle
    if ($modele === '' || mb_strlen($modele) > 100) {
        $errors[] = "Le modèle est obligatoire (100 caractères maximum).";
    }

    // Validation de l'année
    if (
        filter_var($annee, FILTER_VALIDATE_INT) === false
        || $annee < 1901
        || $annee > 2155
    ) {
        $errors[] = "L'année est invalide.";
    }

    // Validation du carburant
    if ($carburant === '' || mb_strlen($carburant) > 30) {
        $errors[] = "Le carburant est obligatoire (30 caractères maximum).";
    }

    // Validation de la couleur
    if ($couleur === '' || mb_strlen($couleur) > 30) {
        $errors[] = "La couleur est obligatoire (30 caractères maximum).";
    }

    // Validation du prix
    if (!preg_match('/^[0-9]{1,3}(\.[0-9]{1,2})?$/', $prix_jour)) {
        $errors[] = "Le format du prix est invalide.";
    } else {

        $prix_jour_centimes = (int) round($prix_jour * 100);

        if (filter_var($prix_jour_centimes, FILTER_VALIDATE_INT, [
            'options' => [
                'min_range' => 20000,
                'max_range' => 80000
            ]
        ]) === false) {
            $errors[] = "Le prix doit être compris entre 200 et 800 DH.";
        }
    }

    // Validation du kilométrage
    if (
        filter_var($kilometrage, FILTER_VALIDATE_INT) === false
        || $kilometrage < 0
        || $kilometrage > 2147483647
    ) {
        $errors[] = "Le kilométrage doit être un entier positif ou nul valide.";
    }

    // Modification du véhicule
    if (empty($errors)) {

        try {
            $stmt = $pdo->prepare("
                UPDATE vehicules
                SET immatriculation = :immatriculation,
                    marque = :marque,
                    modele = :modele,
                    annee = :annee,
                    carburant = :carburant,
                    couleur = :couleur,
                    prix_jour_centimes = :prix_jour_centimes,
                    kilometrage = :kilometrage
                WHERE id = :id
            ");

            $stmt->execute([
                'immatriculation' => $immatriculation,
                'marque' => $marque,
                'modele' => $modele,
                'annee' => $annee,
                'carburant' => $carburant,
                'couleur' => $couleur,
                'prix_jour_centimes' => $prix_jour_centimes,
                'kilometrage' => $kilometrage,
                'id' => $id
            ]);

            redirect('index.php');

        } catch (PDOException $error) {

            if (($error->errorInfo[1] ?? null) === 1062) {
                $errors[] = "Cette immatriculation existe déjà.";
            } else {
                $errors[] = "Impossible de modifier le véhicule.";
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
    <title>Modifier un véhicule | Kraya</title>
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
        <h1>Modifier un véhicule</h1>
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
                    Immatriculation
                    <input type="text"
                           name="immatriculation"
                           pattern="[0-9]{5}-[A-Za-z]-[0-9]"
                           placeholder="12345-A-6"
                           maxlength="9"
                           value="<?= e($immatriculation) ?>"
                           required>
                </label>

                <label>
                    Marque
                    <input type="text"
                           name="marque"
                           maxlength="50"
                           value="<?= e($marque) ?>"
                           required>
                </label>

                <label>
                    Modèle
                    <input type="text"
                           name="modele"
                           maxlength="100"
                           value="<?= e($modele) ?>"
                           required>
                </label>

                <label>
                    Année
                    <input type="number"
                           name="annee"
                           min="1901"
                           max="2155"
                           value="<?= e($annee) ?>"
                           required>
                </label>

                <label>
                    Carburant
                    <input type="text"
                           name="carburant"
                           maxlength="30"
                           value="<?= e($carburant) ?>"
                           required>
                </label>

                <label>
                    Couleur
                    <input type="text"
                           name="couleur"
                           maxlength="30"
                           value="<?= e($couleur) ?>"
                           required>
                </label>

                <label>
                    Prix par jour (DH)
                    <input type="number"
                           name="prix_jour"
                           min="200"
                           max="800"
                           step="0.01"
                           value="<?= e($prix_jour) ?>"
                           required>
                </label>

                <label>
                    Kilométrage (km)
                    <input type="number"
                           name="kilometrage"
                           min="0"
                           max="2147483647"
                           value="<?= e($kilometrage) ?>"
                           required>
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