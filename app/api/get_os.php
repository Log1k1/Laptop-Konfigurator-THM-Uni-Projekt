<?php
/*
 * API-Endpunkt: Liefert verfügbare Betriebssysteme und Preise.
 */
require_once "db.php";

try {
    $stmt = $pdo->query("SELECT id, name, price FROM operating_systems");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
