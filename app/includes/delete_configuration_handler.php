<?php
/*
 * API-Endpunkt: delete_configuration.php
 * 
 * Löscht eine Konfiguration des aktuellen Benutzers.
 * 
 * Lesereihenfolge:
 * 1) Login-Check (Benutzer muss eingeloggt sein)
 * 2) POST-Payload parsen + Validierung der Config-ID
 * 3) Ownership-Check (nur Eigentümer darf löschen)
 * 4) DELETE ausführen
 */

session_start();
require_once __DIR__ . "/../api/db.php";

header("Content-Type: application/json");

// ─── LOGIN CHECK ──────────────────────────────────────────────────────────

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Nicht eingeloggt"]);
    exit;
}

// ─── REQUEST METHOD CHECK ─────────────────────────────────────────────────

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Methode nicht erlaubt"]);
    exit;
}

// ─── PAYLOAD PARSING ──────────────────────────────────────────────────────

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data) || !isset($data['id'])) {
    http_response_code(400);
    echo json_encode(["error" => "Konfiguration-ID fehlt"]);
    exit;
}

$configId = (int) $data['id'];
if ($configId <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Ungültige Konfiguration-ID"]);
    exit;
}

// ─── OWNERSHIP CHECK ──────────────────────────────────────────────────────

try {
    $stmt = $pdo->prepare("
        SELECT user_id FROM configurations
        WHERE id = ?
        LIMIT 1
    ");
    $stmt->execute([$configId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        http_response_code(404);
        echo json_encode(["error" => "Konfiguration nicht gefunden"]);
        exit;
    }

    if ($row['user_id'] !== (int) $_SESSION['user_id']) {
        http_response_code(403);
        echo json_encode(["error" => "Zugriff verweigert"]);
        exit;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
    exit;
}

// ─── DELETE ───────────────────────────────────────────────────────────────

try {
    $stmt = $pdo->prepare("DELETE FROM configurations WHERE id = ?");
    $stmt->execute([$configId]);

    http_response_code(200);
    echo json_encode(["success" => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
