<?php
// api/get_configurations.php
session_start();
require_once __DIR__ . "/../api/db.php";

header("Content-Type: application/json");

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Nicht eingeloggt"]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            c.id, c.name, c.total_price, c.created_at,
            lt.name AS laptop_type,
            d.size  AS display_size,
            cpu.name AS cpu_name, cpu.hersteller AS cpu_hersteller,
            r.kapazitaet AS ram,
            s.size AS storage_size, s.modell AS storage_modell,
            g.name AS gpu,
            o.name AS os,
            col.name AS color, col.hex AS color_hex,
            c.laptop_type_id, c.display_id, c.cpu_id, c.color_id,
            c.ram_id, c.storage_id, c.gpu_id, c.os_id
        FROM configurations c
        LEFT JOIN laptop_types lt  ON c.laptop_type_id = lt.id
        LEFT JOIN display_sizes d  ON c.display_id     = d.id
        LEFT JOIN cpus cpu         ON c.cpu_id         = cpu.id
        LEFT JOIN ram_options r    ON c.ram_id         = r.id
        LEFT JOIN storage_options s ON c.storage_id    = s.id
        LEFT JOIN gpus g           ON c.gpu_id         = g.id
        LEFT JOIN operating_systems o ON c.os_id       = o.id
        LEFT JOIN colors col       ON c.color_id       = col.id
        WHERE c.user_id = ?
        ORDER BY c.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}