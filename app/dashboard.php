<?php
/*
 * Startseite des Projekts.
 * Bietet den Einstieg in Angebotsseiten und den individuellen Konfigurator.
 */
require_once __DIR__ . '/includes/bootstrap.php';

$isLoggedIn = !empty($_SESSION['user_id']);
$officeHref = $isLoggedIn ? 'officelaptop.php' : 'login.php';
$gamingHref = $isLoggedIn ? 'gaminglaptop.php' : 'login.php';
$configuratorHref = $isLoggedIn ? 'konfigurator.php' : 'login.php';
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/colors.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/navbar.css">
</head>
<body>

<?php require __DIR__ . '/navbar.php'; ?>

<main class="content">
<section class="info-section">
    <div class="info-text">
        <h2>Was ist der LapForge?</h2>
        <p>
            Mit unserem Konfigurator kannst du deinen Laptop Schritt für Schritt individuell zusammenstellen.
            Wähle Komponenten wie Prozessor, Grafikkarte, Speicher und Design - und sieh sofort, wie dein Gerät entsteht.
        </p>
        <?php if (!$isLoggedIn): ?>
            <p>Bitte melde dich an, um Angebote und Konfigurator zu nutzen.</p>
            <a href="login.php" class="primary-button">Login</a>
        <?php endif; ?>
    </div>
</section>

    <div class="top-boxes">
        <a href="<?php echo htmlspecialchars($officeHref); ?>" class="box small-box">
            <h3>Office Laptop</h3>
            <img src="img/icon_worklaptop.png" alt="Office Icon" class="icon-office">
            <p>Vorkonfigurierte Office Laptop</p>
        </a>

        <a href="<?php echo htmlspecialchars($gamingHref); ?>" class="box small-box">
            <h3>Gaming Laptop</h3>
            <img src="img/icon_gaminglaptop.png" alt="Gaming Icon" class="icon-gaming">
            <p>Vorkonfigurierte Gaming Laptop</p>
        </a>
    </div>

<a href="<?php echo htmlspecialchars($configuratorHref); ?>" class="box big-box">
    <h3>Individueller Konfigurator</h3>
    <img src="img/icon_konfig.png" alt="Config Icon" class="icon-config">
    <p>Stelle deinen eigenen Laptop zusammen</p>
</a>

</main>

</body>
</html>
