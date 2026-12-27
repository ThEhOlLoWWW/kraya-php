# Kraya — Gestion de location de voitures

Application web réalisée par **Younes Safsafi** à YouCode Nador dans le cadre du brief PHP procédural et PDO.

Kraya permet à une agence de location de suivre ses clients, ses véhicules et ses réservations. L’équipe peut vérifier la disponibilité d’un véhicule, encaisser un paiement partiel et consulter l’historique des entretiens.

## Installation locale sous Windows

### 1. Préparer le projet

Utiliser Apache avec PHP 8.x, les extensions `pdo_mysql` et `mbstring`, et MySQL Server 8.0.16 ou plus récent dans la branche 8.0. La configuration utilisée pour ce projet associe Apache et PHP de XAMPP à un serveur MySQL 8 installé séparément.

Dans PowerShell, pour une nouvelle installation avec Git, exécuter les commandes suivantes.

```powershell
cd C:\xampp\htdocs
git clone https://github.com/ThEhOlLoWWW/kraya-php.git Kraya-php
cd Kraya-php
```

Avec une archive ZIP, extraire son contenu dans `C:\xampp\htdocs\Kraya-php`. Vérifier que `index.php` se trouve directement dans ce dossier. Les liens de navigation utilisent le chemin `/Kraya-php/`.

### 2. Initialiser MySQL

Démarrer MySQL Server. Dans MySQL Workbench, ouvrir la connexion au serveur puis exécuter les fichiers suivants dans l’ordre.

1. [sql/schema.sql](sql/schema.sql) crée la base `kraya`, les cinq tables et leurs contraintes.
2. [sql/seed.sql](sql/seed.sql) insère les données fictives de démonstration.

Si la base `kraya` existe déjà et contient vos données, conserver la base et passer à la configuration. Les scripts sont prévus pour une première installation. Le fichier [sql/queries.sql](sql/queries.sql) contient des requêtes métier à consulter séparément.

### 3. Configurer la connexion PDO

Créer le fichier `config/db.local.php` à côté de `config/db.php`. Adapter le port et remplacer les deux valeurs d’exemple par les identifiants d’un compte MySQL disposant des droits de lecture et d’écriture sur `kraya`.

```php
<?php

$dsn = 'mysql:host=127.0.0.1;port=3306;dbname=kraya;charset=utf8mb4';
$username = 'VOTRE_UTILISATEUR';
$password = 'VOTRE_MOT_DE_PASSE';
```

Ce fichier local est exclu de Git par `.gitignore`. Garder les identifiants sur la machine de développement.

### 4. Lancer l’application

Démarrer Apache dans le panneau XAMPP, puis ouvrir [Kraya](http://localhost/Kraya-php/). Si Apache utilise un autre port, l’ajouter après `localhost`.

Pour vérifier la connexion, ouvrir [Clients](http://localhost/Kraya-php/clients/index.php) et rechercher `Benali`. Avec les données initiales, Sara Benali apparaît dans la liste.

## Fonctionnalités

| Module | Opérations disponibles |
| --- | --- |
| Clients | Rechercher par nom, ajouter, modifier et supprimer un client. |
| Véhicules | Gérer les véhicules, leur immatriculation, leur kilométrage et le prix journalier. |
| Réservations | Choisir un client, un véhicule et une période, vérifier la disponibilité, gérer la caution et le statut, modifier ou supprimer une réservation. |
| Paiements | Enregistrer un règlement en espèces, par carte ou par virement et consulter le solde actuel. |
| Entretiens | Enregistrer une intervention prévue ou réalisée et filtrer l’historique par véhicule. |

L’accueil présente un aperçu statique. Les listes de chaque module affichent les données actuelles de MySQL. L’application est destinée à une démonstration locale sans authentification.

## Règles de gestion

- Le nom du client contient entre 2 et 40 caractères. Le téléphone respecte `^06[0-9]{8}$` et l’immatriculation respecte `^[0-9]{5}-[A-Z]-[0-9]$`.
- Le prix journalier est compris entre 200 et 800 DH. Les montants sont stockés en centimes. Pour les paiements et les entretiens, saisir par exemple `35000` pour 350 DH.
- La date de fin doit être postérieure à la date de début. Deux réservations actives du même véhicule ne peuvent pas se chevaucher. Une location peut commencer le jour où la précédente se termine.
- Le total correspond au nombre de jours multiplié par le tarif journalier enregistré sur la réservation. La caution est séparée du prix de location.
- Le solde correspond au total diminué de la somme des paiements. Une modification de réservation ne peut pas ramener le total sous le montant déjà payé.
- La suppression d’un client ou d’un véhicule lié à une réservation est refusée. La suppression d’une réservation avec paiements exige une confirmation supplémentaire et supprime aussi les paiements associés.

## Sécurité et gestion des erreurs

La fonction `db()` centralise la connexion PDO. Les requêtes préparées séparent les paramètres des instructions SQL. La recherche par nom traite aussi `%` et `_` comme des caractères littéraux.

Les formulaires sont validés côté serveur. La fonction `e()` utilise `htmlspecialchars()` pour afficher les textes dans le HTML. Les erreurs PDO sont interceptées avec `try/catch` et l’utilisateur reçoit un message générique. Les opérations de réservation et d’encaissement utilisent des transactions et des verrouillages pour vérifier les données avant l’écriture.

## Vérifications manuelles

Utiliser une base de démonstration fraîchement initialisée. Les résultats attendus ci-dessous dépendent des données de `seed.sql`.

| Vérification | Résultat attendu |
| --- | --- |
| Rechercher `Bena`, puis `O'Connor` dans Clients | Sara Benali apparaît pour la première recherche. La seconde ne renvoie aucun client et aucune erreur SQL. |
| Essayer de supprimer un véhicule déjà réservé | La suppression est refusée avec un message explicatif. |
| Choisir une fin de location antérieure au début | L’enregistrement est refusé. |
| Consulter les deux paiements de la réservation nº 12 | Les deux lignes affichent le même solde actuel de 0 DH. |
| Raccourcir la réservation nº 12 du 10 au 13 novembre 2026 | La modification est refusée car 840 DH seraient dus pour 1 400 DH déjà payés. |
| Saisir `100001` centimes pour la réservation nº 17 | Le règlement dépasse le solde de 1 000 DH d’un centime. Aucun paiement supplémentaire n’est enregistré. |
| Filtrer les entretiens sur la Dacia Logan | Deux vidanges apparaissent, dont une sans date de réalisation. |

## Dépannage

- **Page introuvable** — vérifier Apache et le chemin `C:\xampp\htdocs\Kraya-php\index.php`.
- **Erreur de connexion** — vérifier la présence de `config/db.local.php`, le port, les identifiants et le nom de la base `kraya`.
- **Erreur sur REGEXP_LIKE** — vérifier que Workbench est connecté au serveur MySQL 8 prévu pour ce projet.
