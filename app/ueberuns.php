<?php
/*
 * Geschuetzte Informationsseite zum Projekt und Team.
 */
require_once __DIR__ . '/includes/bootstrap.php';
app_require_login();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Über uns</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/colors.css">
    <link rel="stylesheet" href="css/ueberuns.css">
    <link rel="stylesheet" href="css/navbar.css">
</head>
<body>

<?php require __DIR__ . '/navbar.php'; ?>

<main class="content">
    <section class="hero-section">
        <h1>&Uuml;ber diesen Laptop-Konfigurator</h1>
        <p class="subtitle">Ein Uni-Projekt f&uuml;r das Modul: WK_1611 Web-Technologie </p>
    </section>

    <section class="info-section">
        <div class="info-card">
            <h2>&#128218; Das Projekt</h2>
            <p>Dieser Laptop-Konfigurator ist ein Semesterprojekt des Studiengangs Wirtschaftsinformatik, im Modul: WK_1611 Web-Technologie. 
            Das Ziel war es, eine Konfigurator-Web-Anwendung zu bauen. In unserem Fall einen Laptop-Konfigurator.</p>
        </div>

        <div class="info-card">
            <h2>&#128736;&#65039; Technologie</h2>
            <ul class="tech-list">
                <li>Backend: PHP </li>
                <li>Datenbank: MariaDB </li>
                <li>Frontend: HTML, CSS, JavaScript</li>
                <li>Containerisierung: Docker & Docker Compose</li>
            </ul>
        </div>

        <div class="info-card">
            <h2>&#128101; Das Team</h2>
            <p>Das Projekt wurde von von zwei Studierenden entwickelt, 
            um praktische Erfahrung in der Web-Entwicklung zu sammeln.</p>
        </div>  
    </section>

    <section class="features-section">
        <h2>Was kann man damit machen?</h2>
        <div class="feature-grid">
            <div class="feature">
                <div class="feature-icon">&#9881;&#65039;</div>
                <h3>Laptops konfigurieren</h3>
                <p>W&auml;hle verschiedene Komponenten und Farben, um deinen eigenen Laptop zusammenzustellen.</p>
            </div>
            <div class="feature">
                <div class="feature-icon">&#128176;</div>
                <h3>Live Preisberechnung</h3>
                <p>Der Preis wird in Echtzeit berechnet, w&auml;hrend du deine Komponenten ausw&auml;hlst.</p>
            </div>
            <div class="feature">
                <div class="feature-icon">&#128100;</div>
                <h3>Benutzer-Accounts</h3>
                <p>Registriere dich und speichere deine Konfigurationen.</p>
            </div>
        </div>
    </section>

</main>

</body>
</html>
