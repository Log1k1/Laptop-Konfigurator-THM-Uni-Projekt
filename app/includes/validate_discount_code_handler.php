<?php
/*
 * API-Endpunkt: Prüft Rabattcodes für die Kaufseite.
 * Antwortet mit Gültigkeit und Prozentwert für den Rabatt.
 */
session_start();
require_once __DIR__ . "/../api/db.php";

header("Content-Type: application/json");

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Nicht eingeloggt"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Methode nicht erlaubt"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$code = trim($data['code'] ?? '');

if ($code === '') {
    http_response_code(400);
    echo json_encode(["error" => "Rabattcode fehlt"]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT code, discount_percent
        FROM discount_codes
        WHERE LOWER(code) = LOWER(?)
        LIMIT 1
    ");
    $stmt->execute([$code]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        http_response_code(404);
        echo json_encode(["valid" => false, "error" => "Rabattcode ungültig oder abgelaufen"]);
        exit;
    }

    echo json_encode([
        "valid" => true,
        "code" => $row['code'],
        "discount_percent" => (int) $row['discount_percent']
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Fehler bei der Rabattcode-Prüfung"]);
}
