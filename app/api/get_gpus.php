<?php
/*
 * API-Endpunkt: Liefert GPU-Daten fÃ¼r die Auswahl im Konfigurator.
 */
require_once "db.php";

try {
    $stmt = $pdo->query("
        SELECT 
            id,
            name,
            price,
            manufacturing_process,
            grundfrequenz,
            speicher_typ,
            speicher_frequenz,
            kerne,
            leistungsaufnahme,
            speicherkapazitaet,
            speicherbus
        FROM gpus
    ");

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}


