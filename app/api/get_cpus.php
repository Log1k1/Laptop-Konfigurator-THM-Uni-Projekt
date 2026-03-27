<?php
/*
 * API-Endpunkt: Liefert CPU-Daten für die Auswahl im Konfigurator.
 */
require_once "db.php";

try {
    $stmt = $pdo->query("
        SELECT 
            id,
            kategorie,
            hersteller,
            name,
            basis_takt_ghz,
            max_takt_ghz,
            kerne,
            threads,
            tdp_watt,
            max_temp_c,
            igpu,
            memory_typ,
            max_memory,
            preis_euro AS price
        FROM cpus
    ");

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
