<?php
/*
 * API-Endpunkt: Liefert Displaygrößen und Preise als JSON.
 */
require_once "db.php";

try {
    $stmt = $pdo->query("
        SELECT 
            id,
            size,
            price
        FROM display_sizes
    ");

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
