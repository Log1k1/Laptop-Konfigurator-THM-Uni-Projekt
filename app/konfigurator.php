<?php
/*
 * Geschuetzte Konfigurator-Seite mit Auswahl-UI und 3D-Preview.
 * Die eigentliche Interaktion wird durch js/konfigurator.js gesteuert.
 */
require_once __DIR__ . '/includes/bootstrap.php';
app_require_login();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Laptop Konfigurator</title>

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/colors.css">
    <link rel="stylesheet" href="css/konfigurator.css">
    <link rel="stylesheet" href="css/navbar.css">

    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.js"></script>
</head>

<body>

<?php require __DIR__ . '/navbar.php'; ?>

<div class="page">

    <div class="page-header">
        <h1>Laptop Konfigurator</h1>
        <div class="subtitle">
            Waehle deine Komponenten - Preis und Vorschau aktualisieren sich automatisch.
        </div>
    </div>

    <div class="panel">
        <h2>Konfiguration</h2>

        <div class="field">
            <label for="variantSelect">Laptop-Art</label>
            <select id="variantSelect"></select>
        </div>

        <div class="field">
            <label for="displaySelect">Displaygroesse</label>
            <select id="displaySelect"></select>
        </div>
        
        <div class="field">
            <label>Farbe</label>
            <div id="colorRow" class="color-row"></div>
            <div class="hint" id="colorNameHint"></div>
        </div>

        <div class="field">
            <label for="cpuSelect">Prozessor</label>
            <select id="cpuSelect"></select>
        </div>

        <div class="field">
            <label for="ramSelect">RAM</label>
            <select id="ramSelect"></select>
        </div>

        <div class="field">
            <label for="storageSelect">Speicher</label>
            <select id="storageSelect"></select>
        </div>

         <div class="field">
            <label for="gpuSelect">Grafikkarte</label>
            <select id="gpuSelect"></select>
        </div>

        <div class="field">
            <label for="osSelect">Betriebssystem</label>
            <select id="osSelect"></select>
        </div>
    </div>

    <div class="image-panel">

 <div class="preview-box">
    <div class="model-wrapper">
        <model-viewer
            id="viewer"
            camera-controls
            auto-rotate
            shadow-intensity="1"
            exposure="1"
        ></model-viewer>
    </div>
</div>

        <div class="component-preview-box">
            <div class="component-preview-inner">
                <h3>Komponenten-Vorschau</h3>
                <img id="componentPreviewImage" class="preview-image" alt="Komponente">
            </div>
        </div>

        <div class="component-details-box">
            <h3>Komponenten-Details</h3>
            <div id="componentDetails"></div>
        </div>

    </div>

    <div class="summary">
        <h3>Zusammenfassung</h3>

        <ul class="summary-list">
            <li><span class="label">Laptop-Art:</span><span class="value" id="sum-type-name">-</span><span class="price" id="sum-type-price">0 &euro;</span></li>
            <li><span class="label">Display:</span><span class="value" id="sum-display-name">-</span><span class="price" id="sum-display-price">0 &euro;</span></li>
            <li><span class="label">Farbe:</span><span class="value" id="sum-color-name">-</span><span class="price" id="sum-color-price">0 &euro;</span></li>
            <li><span class="label">CPU:</span><span class="value" id="sum-cpu-name">-</span><span class="price" id="sum-cpu-price">0 &euro;</span></li>
            <li><span class="label">RAM:</span><span class="value" id="sum-ram-name">-</span><span class="price" id="sum-ram-price">0 &euro;</span></li>
            <li><span class="label">Speicher:</span><span class="value" id="sum-storage-name">-</span><span class="price" id="sum-storage-price">0 &euro;</span></li>
            <li><span class="label">Grafikkarte:</span><span class="value" id="sum-gpu-name">-</span><span class="price" id="sum-gpu-price">0 &euro;</span></li>
            <li><span class="label">OS:</span><span class="value" id="sum-os-name">-</span><span class="price" id="sum-os-price">0 &euro;</span></li>
        </ul>

        <div class="price-line"><span>Netto</span><strong id="price-netto">0 &euro;</strong></div>
        <div class="price-line"><span>Mehrwertsteuer (19%)</span><strong id="price-mwst">0 &euro;</strong></div>
        <div class="price-line"><span>Gesamtpreis</span><strong id="price-brutto">0 &euro;</strong></div>

        <button class="btn-primary" id="save-config">Konfiguration speichern</button>
        <button class="btn-tertiary" id="load-config">Konfiguration laden</button>
        <button class="btn-secondary" id="order-btn">Jetzt bestellen</button>
        <div class="hint" id="save-hint"></div>
    </div>

</div>

<div id="load-config-modal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Konfiguration laden</h3>
            <button class="modal-close" id="close-load-config">&#10005;</button>
        </div>
        <div class="modal-body">
            <div id="load-config-list"></div>
        </div>
    </div>
</div>

<script type="module" src="/js/konfigurator.js"></script>
<script type="module" src="/js/ui/load-config-modal.js"></script>

</body>
</html>
