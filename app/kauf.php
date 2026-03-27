<?php
require_once __DIR__ . '/includes/offers.php';

app_require_login();

$selectedOffer = $_GET['angebot'] ?? '';
$offer = $selectedOffer !== '' ? app_offer_checkout_by_offer_key($selectedOffer) : null;
// Quelle unterscheiden: Angebot oder Konfigurator.
$isConfiguratorCheckout = ($_GET['quelle'] ?? '') === 'konfigurator';
$canPurchase = ($offer !== null || $isConfiguratorCheckout);

$configuratorReturnHref = 'konfigurator.php';
if ($offer !== null && is_array($offer['selected_ids'] ?? null) && $offer['selected_ids'] !== []) {
    $query = http_build_query(array_merge(
        ['from_offer' => '1'],
        $offer['selected_ids']
    ));
    $configuratorReturnHref = 'konfigurator.php?' . $query;
}

// Preisaufschluesselung vorbereiten.
$taxRatePercent = (int) round(app_tax_rate() * 100);
$offerNetPrice = $offer !== null
    ? (float) array_sum(array_column($offer['components'], 'price'))
    : 0.0;
$priceBreakdown = app_calculate_price_breakdown($offerNetPrice);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Kaufseite</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/colors.css">
    <link rel="stylesheet" href="css/kauf.css">
    <link rel="stylesheet" href="css/navbar.css">
</head>
<body>

<?php require __DIR__ . '/navbar.php'; ?>

<main class="purchase-page">
    <section class="purchase-card">
        <p class="eyebrow">Kaufseite</p>

        <?php if ($offer !== null): ?>
            <h1><?php echo htmlspecialchars($offer['title']); ?></h1>
            <p class="subtitle"><?php echo htmlspecialchars($offer['subtitle']); ?></p>
        <?php else: ?>
            <h1 id="purchase-title">Konfigurierte Bestellung</h1>
            <p class="subtitle" id="purchase-subtitle">
                <?php if ($isConfiguratorCheckout): ?>
                    Deine Auswahl aus dem Konfigurator wird geladen.
                <?php else: ?>
                    Es wurden keine Bestelldaten übergeben.
                <?php endif; ?>
            </p>
        <?php endif; ?>

        <div class="price-grid">
            <div class="price-box">
                <span>Netto</span>
                <strong id="price-netto"><?php echo htmlspecialchars(app_format_euro($priceBreakdown['net'])); ?></strong>
            </div>
            <div class="price-box">
                <span>Mehrwertsteuer (<?php echo $taxRatePercent; ?>%)</span>
                <strong id="price-tax"><?php echo htmlspecialchars(app_format_euro($priceBreakdown['tax'])); ?></strong>
            </div>
            <div class="price-box">
                <span id="price-discount-label">Rabatt (0%)</span>
                <strong id="price-discount">-0,00 &euro;</strong>
            </div>
            <div class="price-box price-box-total">
                <span>Gesamtpreis</span>
                <strong id="price-total"><?php echo htmlspecialchars(app_format_euro($priceBreakdown['total'])); ?></strong>
            </div>
        </div>

        <h2 class="section-title">Inhalte</h2>
        <?php if ($offer !== null): ?>
            <ul class="component-list">
                <?php foreach ($offer['components'] as $component): ?>
                    <li>
                        <span class="component-label"><?php echo htmlspecialchars($component['label']); ?></span>
                        <span class="component-value"><?php echo htmlspecialchars($component['value']); ?></span>
                        <span class="component-price"><?php echo htmlspecialchars(app_format_euro((float) $component['price'])); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <ul class="component-list" id="cfg-components"></ul>
            <p class="info-text<?php echo $isConfiguratorCheckout ? ' hidden' : ''; ?>" id="cfg-empty-state">
                Keine Konfigurationsdaten gefunden. Bitte gehe zum Konfigurator zurueck und starte die Bestellung erneut.
            </p>
        <?php endif; ?>

        <?php if ($canPurchase): ?>
            <div class="discount-box">
                <label for="discount-code">Rabattcode (optional)</label>
                <div class="discount-row">
                    <input type="text" id="discount-code" autocomplete="off">
                    <button type="button" id="apply-discount" class="secondary-button discount-btn">Code anwenden</button>
                </div>
                <p class="hint" id="discount-feedback">Kein Rabattcode eingegeben.</p>
            </div>

            <div class="order-row">
                <button type="button" id="place-order" class="primary-button">Bestellen</button>
                <p class="hint" id="order-feedback"></p>
            </div>
        <?php endif; ?>

        <div class="action-row">
            <a href="angebote.php" class="primary-button">Zurueck zu den Angeboten</a>
            <a href="<?php echo htmlspecialchars($configuratorReturnHref); ?>" class="secondary-button" id="to-configurator-link">Zum Konfigurator</a>
        </div>

        <?php if ($canPurchase): ?>
            <script type="module">
                import { initPurchasePage } from "./js/purchase.js";

                initPurchasePage({
                    isConfiguratorCheckout: <?php echo $isConfiguratorCheckout ? 'true' : 'false'; ?>,
                    baseNetto: <?php echo $offer !== null ? json_encode((float) $priceBreakdown['net']) : '0'; ?>,
                    taxRate: <?php echo json_encode(app_tax_rate()); ?>,
                });
            </script>
        <?php endif; ?>
    </section>
</main>

</body>
</html>
