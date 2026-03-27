<?php
/*
 * API-Endpunkt: Liefert die verfügbaren Laptop-Typen (Office/Gaming).
 */
header("Content-Type: application/json");
require "db.php";

$stmt = $pdo->query("SELECT * FROM laptop_types");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
