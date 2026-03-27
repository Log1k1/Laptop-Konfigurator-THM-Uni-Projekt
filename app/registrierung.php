<?php
require_once __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/api/db.php';

$csrfToken = app_csrf_token();
$flash = app_flash_get();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    app_require_valid_csrf('registrierung.php');

    // Eingaben
    $nachname = trim($_POST['nachname'] ?? '');
    $vorname = trim($_POST['vorname'] ?? '');
    $strasse = trim($_POST['strasse'] ?? '');
    $plz = trim($_POST['plz'] ?? '');
    $ort = trim($_POST['ort'] ?? '');
    $land = trim($_POST['land'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password_raw = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Validierung
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        app_flash_set('Bitte eine gueltige E-Mail eingeben.');
        app_redirect('registrierung.php');
    }

    if ($password_raw !== $password_confirm) {
        app_flash_set('Passwörter stimmen nicht überein.');
        app_redirect('registrierung.php');
    }

    if (strlen($password_raw) < 8) {
        app_flash_set('Passwort muss mindestens 8 Zeichen haben.');
        app_redirect('registrierung.php');
    }

    if (empty($strasse) || empty($plz) || empty($ort) || empty($land)) {
        app_flash_set('Bitte alle Adressfelder ausfuellen.');
        app_redirect('registrierung.php');
    }

    // Prüfen ob E-Mail existiert
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        app_flash_set('Diese E-Mail ist bereits registriert.');
        app_redirect('registrierung.php');
    }

    // Passwort hashen
    $password_hash = password_hash($password_raw, PASSWORD_DEFAULT);

    // KORREKTES INSERT für deine neue Tabelle
    $insert = $pdo->prepare("
        INSERT INTO users 
            (vorname, nachname, strasse, plz, ort, land, email, password_hash)
        VALUES 
            (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    try {
        $insert->execute([
            $vorname,
            $nachname,
            $strasse,
            $plz,
            $ort,
            $land,
            $email,
            $password_hash
        ]);
    } catch (PDOException $e) {
        error_log("Registrierungsfehler: " . $e->getMessage());
        app_flash_set('Fehler bei der Registrierung.');
        app_redirect('registrierung.php');
    }

    app_flash_set('Registrierung erfolgreich. Bitte melde dich an.');
    app_redirect('login.php');
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Registrierung</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/registrierung.css">
</head>
<body>
<div class="card">
    <div class="logo"><img src="img/logo3.png" alt="Firmenlogo"></div>
    <h2>Registrierung</h2>

    <?php if ($flash): ?>
        <p class="message"><?php echo htmlspecialchars($flash); ?></p>
    <?php endif; ?>

    <form action="registrierung.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">

        <input type="text" name="nachname" placeholder="Nachname" required>
        <input type="text" name="vorname" placeholder="Vorname" required>

        <input type="text" name="strasse" placeholder="Strasse und Hausnummer" required>
        <input type="text" name="plz" placeholder="PLZ" required>
        <input type="text" name="ort" placeholder="Ort" required>
        <input type="text" name="land" placeholder="Land" required>

        <input type="email" name="email" placeholder="E-Mail" required>
        <input type="password" name="password" placeholder="Passwort" required>
        <input type="password" name="password_confirm" placeholder="Passwort bestaetigen" required>

        <button type="submit">Create Account</button>
    </form>

    <div class="links">
        <p>Sie haben bereits ein Konto? <a href="login.php">Anmelden</a></p>
    </div>
</div>
</body>
</html>

