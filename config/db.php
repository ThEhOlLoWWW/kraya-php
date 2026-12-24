<?php
function db(){
    static $pdo = null;
    
    if ($pdo === null){
        require_once __DIR__ . '/db.local.php';
try {
$pdo = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
]);
} catch (PDOException $e) {
exit("Erreur de connexion à la base de données.");
}
}
return $pdo;
}
?> 