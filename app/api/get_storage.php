<?php
/*
 * API-Endpunkt: Liefert Speicheroptionen inkl. technischer Details.
 */
require_once "db.php";

try {
    $stmt = $pdo->query("
        SELECT 
            id,
            size,
            price,
            modell,
            typ,
            lesen,
            schreiben,
            formfaktor,
            tbw
        FROM storage_options
    ");

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
