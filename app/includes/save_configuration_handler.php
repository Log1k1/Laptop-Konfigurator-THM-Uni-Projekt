<?php
// api/save_configuration.php

/*
 * Lesereihenfolge:
 * 1) Login-/Payload-Guards und Pflichtfeldpruefung.
 * 2) componentMap + app_fetch_component_price() für Preisermittlung.
 * 3) Serverseitiger Preisabgleich gegen optionalen Client-Preis.
 * 4) INSERT der validierten Konfiguration in die Datenbank.
 */
session_start();
require_once __DIR__ . "/../api/db.php";

header("Content-Type: application/json");

// Normalisiert Nutzlast-Werte auf positive Ganzzahlen (für Fremdschlüssel-IDs).
function app_normalize_positive_int(mixed $value): ?int
{
    if (!is_numeric($value)) {
        return null;
    }

    $normalized = (int) $value;
    return $normalized > 0 ? $normalized : null;
}

// Holt den Preis einer ausgewaehlten Komponente aus der jeweiligen Tabelle.
function app_fetch_component_price(PDO $pdo, string $table, string $priceColumn, int $id): ?float
{
    $stmt = $pdo->prepare("SELECT {$priceColumn} AS price FROM {$table} WHERE id = ? LIMIT 1");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row || !isset($row['price'])) {
        return null;
    }

    return (float) $row['price'];
}

// Nicht eingeloggt
if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Nicht eingeloggt"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(["error" => "Ungueltige Nutzlast"]);
    exit;
}

$required = ["name", "laptop_type_id", "display_id", "cpu_id", "color_id", "ram_id", "storage_id", "gpu_id", "os_id"];
foreach ($required as $field) {
    if (!isset($data[$field])) {
        http_response_code(400);
        echo json_encode(["error" => "Feld fehlt: $field"]);
        exit;
    }
}

$name = trim((string) ($data['name'] ?? ''));
if ($name === '') {
    http_response_code(400);
    echo json_encode(["error" => "Name darf nicht leer sein"]);
    exit;
}

// Tabellen-/Spalten-Mapping ist noetig, weil Preis-Spalten im Schema nicht einheitlich benannt sind.
$componentMap = [
    'laptop_type_id' => ['table' => 'laptop_types', 'price_column' => 'price'],
    'display_id' => ['table' => 'display_sizes', 'price_column' => 'price'],
    'cpu_id' => ['table' => 'cpus', 'price_column' => 'preis_euro'],
    'color_id' => ['table' => 'colors', 'price_column' => 'price'],
    'ram_id' => ['table' => 'ram_options', 'price_column' => 'preis'],
    'storage_id' => ['table' => 'storage_options', 'price_column' => 'price'],
    'gpu_id' => ['table' => 'gpus', 'price_column' => 'price'],
    'os_id' => ['table' => 'operating_systems', 'price_column' => 'price'],
];

$validatedIds = [];
// Erst IDs validieren, dann erst in die Preisberechnung gehen.
foreach ($componentMap as $field => $_config) {
    $normalized = app_normalize_positive_int($data[$field] ?? null);
    if ($normalized === null) {
        http_response_code(400);
        echo json_encode(["error" => "Ungültige ID für Feld: $field"]);
        exit;
    }

    $validatedIds[$field] = $normalized;
}

try {
    $calculatedTotal = 0.0;
    // Serverseitige Preisberechnung verhindert manipulierte Client-Preise.
    foreach ($componentMap as $field => $config) {
        $price = app_fetch_component_price(
            $pdo,
            $config['table'],
            $config['price_column'],
            $validatedIds[$field]
        );

        if ($price === null) {
            http_response_code(400);
            echo json_encode(["error" => "Komponente nicht gefunden für Feld: $field"]);
            exit;
        }

        $calculatedTotal += $price;
    }

    $calculatedTotal = round($calculatedTotal, 2);

    // Optionaler Cross-Check: Wenn der Client eine Summe mitschickt, muss sie zur Server-Summe passen.
    if (isset($data['total_price']) && is_numeric($data['total_price'])) {
        $clientTotal = round((float) $data['total_price'], 2);
        if (abs($clientTotal - $calculatedTotal) > 0.01) {
            http_response_code(400);
            echo json_encode(["error" => "Preispruefung fehlgeschlagen"]);
            exit;
        }
    }

    // Persistiert nur validierte IDs und den serverseitig berechneten Gesamtpreis.
    $stmt = $pdo->prepare("
        INSERT INTO configurations (name, user_id, laptop_type_id, display_id, cpu_id, color_id, ram_id, storage_id, gpu_id, os_id, total_price, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([
        $name,
        $_SESSION['user_id'],
        $validatedIds['laptop_type_id'],
        $validatedIds['display_id'],
        $validatedIds['cpu_id'],
        $validatedIds['color_id'],
        $validatedIds['ram_id'],
        $validatedIds['storage_id'],
        $validatedIds['gpu_id'],
        $validatedIds['os_id'],
        $calculatedTotal,
    ]);

    echo json_encode([
        "success" => true,
        "id" => $pdo->lastInsertId(),
        "total_price" => $calculatedTotal,
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}