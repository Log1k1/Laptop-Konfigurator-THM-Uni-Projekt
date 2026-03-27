<?php
require_once __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/api/db.php';

$token = $_GET['token'] ?? null;
$flash = app_flash_get();

if (!$token) {
    app_flash_set('Ungueltiger oder fehlender Token.');
    app_redirect('login.php');
}

// Token prüfen
$stmt = $pdo->prepare("
    SELECT id, reset_expires 
    FROM users 
    WHERE reset_token = ?
");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    app_flash_set('Ungueltiger Reset-Link.');
    app_redirect('login.php');
}

// Ablaufzeit prüfen
if (strtotime($user['reset_expires']) < time()) {
    app_flash_set('Der Reset-Link ist abgelaufen.');
    app_redirect('passwort_reset.php');
}

// Formular abgeschickt?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($password !== $password_confirm) {
        app_flash_set('Passwörter stimmen nicht überein.');
        app_redirect('passwort_neu.php?token=' . urlencode($token));
    }

    if (strlen($password) < 8) {
        app_flash_set('Passwort muss mindestens 8 Zeichen haben.');
        app_redirect('passwort_neu.php?token=' . urlencode($token));
    }

    // Neues Passwort speichern
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $update = $pdo->prepare("
        UPDATE users
        SET password_hash = ?, reset_token = NULL, reset_expires = NULL
        WHERE id = ?
    ");
    $update->execute([$hash, $user['id']]);

    app_flash_set('Passwort erfolgreich geaendert. Bitte anmelden.');
    app_redirect('login.php');
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Neues Passwort</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/passwort_reset.css">
</head>
<body>

<div class="card">

    <div class="logo">
        <img src="img/logo3.png" alt="Firmenlogo">
    </div>

    <h2>Neues Passwort setzen</h2>

    <?php if ($flash): ?>
        <p class="message"><?php echo htmlspecialchars($flash); ?></p>
    <?php endif; ?>

    <form action="passwort_neu.php?token=<?php echo htmlspecialchars($token); ?>" method="POST">
        <input type="password" name="password" placeholder="Neues Passwort" required>
        <input type="password" name="password_confirm" placeholder="Passwort bestaetigen" required>

        <button type="submit">Passwort speichern</button>
    </form>

    <div class="links">
        <p>Zurueck zur <a href="login.php">Anmeldung</a>.</p>
    </div>

</div>

</body>
</html>
