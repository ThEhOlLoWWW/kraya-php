<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = db();

$errors = [];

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

} catch (PDOException $error) {
    exit("Impossible de récupérer le client.");
}

$nom = $client['nom'];
$prenom = $client['prenom'];
$telephone = $client['telephone'];
$email = $client['email'] ?? '';
$ville = $client['ville'] ?? '';
$date_permis = $client['date_permis'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $ville = trim($_POST['ville'] ?? '');
    $date_permis = trim($_POST['date_permis'] ?? '');

    if (mb_strlen($nom) < 2 || mb_strlen($nom) > 40) {
    $errors[] = "Le nom doit contenir entre 2 et 40 caractères.";
}

if ($prenom === '') {
    $errors[] = "Le prénom est obligatoire.";
}

    if (!preg_match('/^06[0-9]{8}$/', $telephone)) {
        $errors[] = "Le numéro de téléphone est invalide.";
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email est invalide.";
    }

    if ($date_permis !== '') {
        $date = DateTime::createFromFormat('!Y-m-d', $date_permis);

        if (!$date || $date->format('Y-m-d') !== $date_permis) {
            $errors[] = "La date du permis est invalide.";
        }
    }

    if (empty($errors)) {

        try {
            $stmt = $pdo->prepare("
                UPDATE clients
                SET nom = :nom,
                    prenom = :prenom,
                    telephone = :telephone,
                    email = :email,
                    ville = :ville,
                    date_permis = :date_permis
                WHERE id = :id
            ");

            $stmt->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'telephone' => $telephone,
                'email' => $email === '' ? null : $email,
                'ville' => $ville === '' ? null : $ville,
                'date_permis' => $date_permis === '' ? null : $date_permis,
                'id' => $id
            ]);

            redirect('index.php');

        } catch (PDOException $error) {

            if (($error->errorInfo[1] ?? null) === 1062) {
                $errors[] = "Ce numéro de téléphone existe déjà.";
            } else {
                $errors[] = "Impossible de modifier le client.";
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
    <title>Modifier un client | Kraya</title>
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
        <h1>Modifier un client</h1>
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
                    Nom
                    <input type="text" name="nom" 
                    minlength="2"
           maxlength="40"
                           value="<?= e($nom) ?>" required>
                </label>

                <label>
                    Prénom
                    <input type="text" name="prenom"
                           value="<?= e($prenom) ?>" required>
                </label>

                <label>
                    Téléphone
                    <input type="tel" name="telephone"
                           pattern="06[0-9]{8}"
                           placeholder="06XXXXXXXX"
                           value="<?= e($telephone) ?>" required>
                </label>

                <label>
                    Email
                    <input type="email" name="email"
                           value="<?= e($email) ?>">
                </label>

                <label>
                    Ville
                    <input type="text" name="ville"
                           value="<?= e($ville) ?>">
                </label>

                <label>
                    Date du permis
                    <input type="date" name="date_permis"
                           value="<?= e($date_permis) ?>">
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