<?php
/*
 * API-Endpunkt: Liefert RAM-Optionen fÃ¼r den Konfigurator.
 */
require_once "db.php";

try {
    $stmt = $pdo->query("
        SELECT 
            id,
            kapazitaet,
            modell,
            preis AS price
        FROM ram_options
    ");

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}


