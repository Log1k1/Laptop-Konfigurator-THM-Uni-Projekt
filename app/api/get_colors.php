<?php
/*
 * API-Endpunkt: Liefert alle verfügbaren Farboptionen als JSON.
 */
require_once "db.php";

try {
    $stmt = $pdo->query("SELECT id, name, hex, price FROM colors");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
