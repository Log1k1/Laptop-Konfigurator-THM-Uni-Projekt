<?php

/*
 * Gemeinsame Basisfunktionen für das gesamte Projekt.
 * Enthalten sind Session-, Redirect-, Login-, Flash-, CSRF- und Preis-Helper.
 * Lesereihenfolge:
 * 1) app_redirect()/app_require_login() für Navigation und Schutz.
 * 2) app_flash_*()/app_csrf_*() für Formular- und Meldungsfluss.
 * 3) Preis-Helper am Ende für einheitliche Berechnungen/Formatierung.
 */

// Sicherstellen, dass Session-Daten verfügbar sind, egal von welcher Seite diese Datei geladen wird.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Einheitlicher Redirect-Helper: vermeidet duplizierte header()+exit()-Blöcke.
function app_redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}


// Schützt Seiten, die nur für eingeloggte Nutzer sichtbar sein sollen.
function app_require_login(string $redirectTo = 'login.php'): void
{
    if (empty($_SESSION['user_id'])) {
        app_redirect($redirectTo);
    }
}

// Schreibt eine einmalige Meldung in die Session (wird nach dem nächsten Request angezeigt).
function app_flash_set(string $message): void
{
    $_SESSION['flash'] = $message;
}

// Liest die Flash-Meldung und entfernt sie sofort wieder (one-time message pattern).
function app_flash_get(): string
{
    $flash = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return is_string($flash) ? $flash : '';
}

// Liefert den CSRF-Token für Formulare; erstellt ihn einmalig pro Session.
function app_csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Prueft den CSRF-Token aus POST gegen den Session-Token und bricht bei Fehler sofort ab.
function app_require_valid_csrf(
    string $redirectTo,
    string $errorMessage = 'Ungültiges Formular. Bitte Seite neu laden.'
): void {
    $providedToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    // hash_equals() schuetzt gegen Timing-Angriffe bei String-Vergleichen.
    if (
        !is_string($providedToken)
        || !is_string($sessionToken)
        || $providedToken === ''
        || $sessionToken === ''
        || !hash_equals($sessionToken, $providedToken)
    ) {
        app_flash_set($errorMessage);
        app_redirect($redirectTo);
    }
}

// Zentrale Stelle für den MwSt-Satz, damit er nicht in mehreren Dateien hart codiert ist.
function app_tax_rate(): float
{
    return 0.19;
}

// Rundet Geldbeträge einheitlich auf 2 Nachkommastellen.
function app_round_money(float $value): float
{
    return round($value, 2);
}

// Berechnet aus Netto + Rabatt eine konsistente Preisaufschlüsselung für Anzeige und Persistenz.
function app_calculate_price_breakdown(float $netPrice, int $discountPercent = 0): array
{
    // Guardrails: keine negativen Preise und Rabatt nur von 0 bis 100.
    $safeNetPrice = max(0.0, $netPrice);
    $safeDiscountPercent = max(0, min(100, $discountPercent));

    $tax = app_round_money($safeNetPrice * app_tax_rate());
    $gross = app_round_money($safeNetPrice + $tax);
    $discountAmount = app_round_money($gross * ($safeDiscountPercent / 100));
    $total = app_round_money(max(0.0, $gross - $discountAmount));

    return [
        'net' => app_round_money($safeNetPrice),
        'tax' => $tax,
        'gross' => $gross,
        'discount_percent' => $safeDiscountPercent,
        'discount_amount' => $discountAmount,
        'total' => $total,
    ];
}

// Einheitliche Euro-Formatierung für deutsche Ausgabe (z. B. 1.234,56 €).
function app_format_euro(float $price): string
{
    return number_format($price, 2, ',', '.') . ' €';
}
