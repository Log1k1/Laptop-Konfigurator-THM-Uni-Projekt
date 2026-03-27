<?php
require_once __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/api/db.php';

$csrfToken = app_csrf_token();
$flash = app_flash_get();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    app_require_valid_csrf('login.php');

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // KORREKT: password_hash statt password
    $stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Passwort prüfen
    if ($user && password_verify($password, $user['password_hash'])) {

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        app_redirect('dashboard.php');

    } else {
        app_flash_set('Ungueltige Anmeldedaten.');
        app_redirect('login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
<div class="login-container">
    <div class="logo"><img src="img/logo3.png" alt="Firmenlogo"></div>
    <div class="welcome-text">Willkommen zurück!</div>
    <div class="sub-text-welcome">Bitte melden Sie sich an, um fortzufahren.</div>

    <?php if ($flash): ?>
        <p class="message"><?php echo htmlspecialchars($flash); ?></p>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">

        <input type="email" name="email" placeholder="E-Mail" required>
        <input type="password" name="password" placeholder="Passwort" required>

        <button type="submit">Anmelden</button>
    </form>

    <div class="links">
        <a href="passwort_reset.php">Passwort vergessen?</a>
        <a href="registrierung.php">Noch kein Konto? Registrieren</a>
    </div>
</div>
</body>
</html>


