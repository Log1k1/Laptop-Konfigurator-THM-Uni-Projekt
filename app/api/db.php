<?php
/*
 * Zentrale Datenbankverbindung für die API-Endpunkte.
 * Stellt ein PDO-Objekt bereit und bricht den Request bei Verbindungsfehlern ab.
 */
$host = "db";
$dbname = "laptop_konfigurator";
$user = "benutzer";
$pass = "benutzerpasswort";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
    exit;
}
?>
