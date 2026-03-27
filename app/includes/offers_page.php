<?php

/*
 * Wiederverwendbares Seitentemplate für Angebotsseiten.
 * Liest Konfig-Variablen aus der aufrufenden Seite und rendert das Angebots-Grid.
 * Lesereihenfolge:
 * 1) Seitenparameter einlesen (Titel, Kategorie, Optionen).
 * 2) app_offers_by_category() zur Datenauswahl aufrufen.
 * 3) Angebotskarten im HTML-Grid rendern.
 */

// Daten- und Preis-Helfer für Angebotsseiten laden.
require_once __DIR__ . '/offers.php';

// Alle Angebotsseiten sind geschuetzt und nur nach Login erreichbar.
app_require_login();

// Seitenspezifische Konfiguration aus der aufrufenden Datei mit sicheren Defaults.
$pageTitle = isset($offersPageTitle) && is_string($offersPageTitle) ? $offersPageTitle : 'Angebote';
$pageHeading = isset($offersHeading) && is_string($offersHeading) ? $offersHeading : 'Laptop-Angebote';
$pageSubtitle = isset($offersSubtitle) && is_string($offersSubtitle) ? $offersSubtitle : '';
$pageStylesheet = isset($offersStylesheet) && is_string($offersStylesheet) ? $offersStylesheet : 'css/offers-common.css';
$pageCategory = isset($offersCategory) && is_string($offersCategory) ? $offersCategory : 'angebote';
$showTargetGroup = !empty($offersShowTargetGroup);
$fixedSpecsHeight = !empty($offersFixedSpecsHeight);

// Konkrete Angebotsliste für die gewählte Kategorie laden.
$offers = app_offers_by_category($pageCategory);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/colors.css">
    <link rel="stylesheet" href="css/offers-common.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars($pageStylesheet); ?>">
    <link rel="stylesheet" href="css/navbar.css">
</head>
<body>

<?php // Gemeinsame Navigation für alle geschuetzten Seiten. ?>
<?php require __DIR__ . '/../navbar.php'; ?>

<main class="content">
    <section class="header-section">
        <h1><?php echo htmlspecialchars($pageHeading); ?></h1>
        <p class="subtitle"><?php echo htmlspecialchars($pageSubtitle); ?></p>
    </section>

    <section class="offers-grid">
        <?php foreach ($offers as $offer): ?>
            <article class="offer-card">
                <div class="offer-header <?php echo htmlspecialchars($offer['header_class']); ?>">
                    <h2><?php echo htmlspecialchars($offer['title']); ?></h2>
                    <p class="tagline"><?php echo htmlspecialchars($offer['tagline']); ?></p>
                </div>

                <div class="offer-price">
                    <span class="price"><?php echo htmlspecialchars(app_format_euro((float) $offer['total_gross_price'])); ?></span>
                </div>

                <div class="offer-specs<?php echo $fixedSpecsHeight ? ' offer-specs--fixed' : ''; ?>">
                    <ul>
                        <?php if ($showTargetGroup && ($offer['target_group'] ?? '') !== ''): ?>
                            <li><?php echo htmlspecialchars(($offer['icon'] ?? '') . ' Perfekt für: ' . $offer['target_group']); ?></li>
                        <?php endif; ?>

                        <?php $components = is_array($offer['components'] ?? null) ? $offer['components'] : []; ?>
                        <?php foreach ($components as $component): ?>
                            <li>&#10003; <?php echo htmlspecialchars($component['label'] . ': ' . $component['value']); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <a href="kauf.php?angebot=<?php echo urlencode($offer['offer_key']); ?>" class="offer-button">Zur Kaufseite</a>
            </article>
        <?php endforeach; ?>
    </section>
</main>

</body>
</html>
