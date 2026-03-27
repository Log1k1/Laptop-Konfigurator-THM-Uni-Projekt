<?php
require_once __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/api/db.php';

$csrfToken = app_csrf_token();
$flash = app_flash_get();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    app_require_valid_csrf('passwort_reset.php', 'Ungueltiges Formular.');

    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        app_flash_set('Bitte eine gueltige E-Mail eingeben.');
        app_redirect('passwort_reset.php');
    }

    // Prüfen ob Nutzer existiert
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Token erzeugen
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + 3600); // 1 Stunde gueltig

        // Token speichern
        $update = $pdo->prepare("
            UPDATE users 
            SET reset_token = ?, reset_expires = ?
            WHERE email = ?
        ");
        $update->execute([$token, $expires, $email]);

        // Reset-Link erzeugen
        $resetLink = "http://localhost:8080/passwort_neu.php?token=$token";

        // Für jetzt: Link in Session speichern (später per Mail senden)
        app_flash_set("Reset-Link: $resetLink");
    } else {
        // Sicherheit: gleiche Meldung, egal ob E-Mail existiert
        app_flash_set('Wenn die E-Mail existiert, wurde ein Reset-Link gesendet.');
    }

    app_redirect('passwort_reset.php');
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Passwort vergessen</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/passwort_reset.css">
</head>
<body>

<div class="card">

    <div class="logo">
        <img src="img/logo3.png" alt="Firmenlogo">
    </div>

    <h2>Passwort zuruecksetzen</h2>

    <?php if ($flash): ?>
        <p class="message"><?php echo htmlspecialchars($flash); ?></p>
    <?php endif; ?>

    <form action="passwort_reset.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">

        <input type="email" name="email" placeholder="E-Mail eingeben" required>
        <button type="submit">Reset-Link senden</button>
    </form>

    <div class="links">
        <p>Zurueck zur <a href="login.php">Anmeldung</a>.</p>
    </div>

</div>

</body>
</html>
