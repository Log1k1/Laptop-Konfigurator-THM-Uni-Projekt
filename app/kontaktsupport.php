<?php
require_once __DIR__ . '/includes/bootstrap.php';

app_require_login();
$csrfToken = app_csrf_token();
$flash = app_flash_get();

// Formular-Verarbeitung
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    app_require_valid_csrf('kontaktsupport.php');

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        app_flash_set('Bitte alle Felder ausfuellen.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        app_flash_set('Bitte eine gueltige E-Mail eingeben.');
    } else {
        // Hier wuerde normalerweise eine E-Mail versendet oder in DB gespeichert
        app_flash_set('Nachricht erfolgreich gesendet! Wir melden uns in Kuerze.');
    }

    app_redirect('kontaktsupport.php');
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Kontakt & Support</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/colors.css">
    <link rel="stylesheet" href="css/kontaktsupport.css">
    <link rel="stylesheet" href="css/navbar.css">
</head>
<body>

<?php require __DIR__ . '/navbar.php'; ?>

<main class="content">
    <section class="header-section">
        <h1>Kontakt & Support</h1>
        <p class="subtitle">Wir helfen dir gerne weiter!</p>
    </section>

    <?php if ($flash): ?>
        <div class="flash-message">
            <?php echo htmlspecialchars($flash); ?>
        </div>
    <?php endif; ?>

    <div class="contact-container">
        <section class="contact-form-section">
            <h2>Schreib uns eine Nachricht</h2>
            <form action="kontaktsupport.php" method="POST" class="contact-form">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" required placeholder="Dein Name">
                </div>

                <div class="form-group">
                    <label for="email">E-Mail</label>
                    <input type="email" id="email" name="email" required placeholder="deine@email.de">
                </div>

                <div class="form-group">
                    <label for="subject">Betreff</label>
                    <select id="subject" name="subject" required>
                        <option value="">Bitte wählen...</option>
                        <option value="frage">Allgemeine Frage</option>
                        <option value="technisch">Technisches Problem</option>
                        <option value="konfigurator">Problem mit Konfigurator</option>
                        <option value="account">Account-Verwaltung</option>
                        <option value="feedback">Feedback</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="message">Nachricht</label>
                    <textarea id="message" name="message" rows="6" required placeholder="Beschreibe dein Anliegen..."></textarea>
                </div>

                <button type="submit" class="submit-button">Nachricht senden</button>
            </form>
        </section>

        <aside class="info-section">
            <div class="info-card">
                <h3>&#128231; E-Mail Support</h3>
                <p>support@laptop-konfigurator.de</p>
                <p class="small">Antwortzeit: ca. 24 Stunden</p>
            </div>

            <div class="info-card">
                <h3>&#128172; Live Chat</h3>
                <p>Mo-Fr: 9:00 - 17:00 Uhr</p>
            </div>
        </aside>
    </div>

</main>

</body>
</html>
