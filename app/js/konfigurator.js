// js/konfigurator.js

/*
 * Lesereihenfolge:
 * 1) init() startet Datenladen, Viewer-Init und Event-Binding.
 * 2) bindSelect()/renderColors steuern Schrittlogik, Summary und Preise.
 * 3) buildCheckoutPayload()/bindOrderButton übergeben Daten an kauf.php.
 * 4) getCurrentConfig() liefert die Nutzlast für save_configuration.php.
 */

import {
    loadLaptopTypes, loadDisplaySizes, loadCPUs,
    loadRAM, loadStorage, loadGPUs, loadColors, loadOS
} from "./api.js";

import { viewer }       from "./viewer/viewer-element.js";
import { initViewer }   from "./viewer/viewer-init.js";
import { applyScale }   from "./viewer/viewer-scale.js";
import { updateMaterial, setModelType, reapplyColor } from "./viewer/viewer-material.js";

import { renderColors }  from "./ui/color-ui.js";
import { fillDropdown }  from "./ui/dropdown-ui.js";
import { showComponentImage, showComponentDetails } from "./ui/component-ui.js";
import { initSaveModal } from "./ui/save-modal.js";

import { price, updateTotal, getCurrentNetPrice } from "./logic/price.js";

// DOM Elemente
const variantSelect  = document.getElementById("variantSelect");
const displaySelect  = document.getElementById("displaySelect");
const cpuSelect      = document.getElementById("cpuSelect");
const ramSelect      = document.getElementById("ramSelect");
const storageSelect  = document.getElementById("storageSelect");
const gpuSelect      = document.getElementById("gpuSelect");
const osSelect       = document.getElementById("osSelect");
const colorRow       = document.getElementById("colorRow");
const colorNameHint  = document.getElementById("colorNameHint");
// Checkout-UI-Elemente.
const orderBtn       = document.getElementById("order-btn");
const saveHint       = document.getElementById("save-hint");

// Gewählte IDs tracken
const selected = {
    laptop_type_id: null, display_id: null, cpu_id: null,
    color_id: null, ram_id: null, storage_id: null, gpu_id: null, os_id: null,
};

// ─── Sperren / Freischalten ──────────────────────────────────────────────────
function lockAll() {
    [displaySelect ,cpuSelect, ramSelect, storageSelect, gpuSelect, osSelect]
        .forEach(s => { s.disabled = true; });
    colorRow.classList.add("disabled");
}

function unlock(el) {
    if (el instanceof HTMLSelectElement) {
        el.disabled = false;
        // Kurze Animation damit der User merkt dass es freigeschaltet wurde
        el.style.transition = "opacity 0.3s";
        el.style.opacity = "0.4";
        setTimeout(() => el.style.opacity = "1", 50);
    } else {
        el.classList.remove("disabled");
    }
}

// ─── Zusammenfassung ─────────────────────────────────────────────────────────
function updateSummary(key, name, priceValue) {
    const nameEl  = document.getElementById(`sum-${key}-name`);
    const priceEl = document.getElementById(`sum-${key}-price`);
    if (nameEl)  nameEl.textContent  = name;
    if (priceEl) priceEl.textContent = (parseFloat(priceValue) || 0).toFixed(2) + " €";
}

// ─── change-Listener ─────────────────────────────────────────────────────────
function bindSelect(select, priceKey, summaryKey, type, itemsRef, selectedKey, unlockNext) {
    if (!select) return;

    // Einheitlicher Handler für alle Dropdowns: Preis, Summary, Details und Schritt-Freigabe.
    select.addEventListener("change", () => {
        const opt  = select.selectedOptions[0];
        const item = itemsRef.find(i => String(i.id) === String(opt?.value));

        price[priceKey] = parseFloat(opt?.dataset.price) || 0;
        updateSummary(summaryKey, opt?.textContent || "–", price[priceKey]);
        if (selectedKey) selected[selectedKey] = opt?.value || null;
        updateTotal();

        if (item) {
            showComponentImage(type, item);
            showComponentDetails(type, item);
        }

        // ✅ Nächsten Schritt freischalten
        if (unlockNext && opt?.value) unlock(unlockNext);
    });
}

function getModelType(modelFile) {
    if (!modelFile) return "office";
    return modelFile.toLowerCase().includes("gaming") ? "gaming" : "office";
}

function getCurrentConfig() {
    // Datenformat entspricht der erwarteten API-Nutzlast in save_configuration.php.
    return {
        laptop_type_id: selected.laptop_type_id,
        display_id:     selected.display_id,
        cpu_id:         selected.cpu_id,
        color_id:       selected.color_id,
        ram_id:         selected.ram_id,
        storage_id:     selected.storage_id,
        gpu_id:         selected.gpu_id,
        os_id:          selected.os_id,
        total_price:    getCurrentNetPrice().toFixed(2),
    };
}

// Textwert aus der Zusammenfassung lesen.
function readText(id, fallback = "-") {
    const el = document.getElementById(id);
    const text = el?.textContent?.trim();
    return text && text.length > 0 ? text : fallback;
}

function triggerSelectByValue(selectEl, value) {
    if (!selectEl || value == null || value === "") {
        return false;
    }

    const option = Array.from(selectEl.options).find((opt) => String(opt.value) === String(value));
    if (!option) {
        return false;
    }

    selectEl.value = option.value;
    selectEl.dispatchEvent(new Event("change"));
    return true;
}

function triggerColorSelection(colorId) {
    const swatches = Array.from(document.querySelectorAll(".color-swatch"));
    if (swatches.length === 0) {
        return false;
    }

    if (colorId == null || colorId === "") {
        return false;
    }

    const target = swatches.find((swatch) => String(swatch.dataset.colorId) === String(colorId));
    if (!target) {
        return false;
    }

    target.click();
    return true;
}

function clearDraftStorage() {
    sessionStorage.removeItem("konfigurator_draft");
    localStorage.removeItem("konfigurator_draft");
}

function hasRequiredSelectedIds(selectedIds) {
    const requiredKeys = [
        "laptop_type_id",
        "display_id",
        "color_id",
        "cpu_id",
        "ram_id",
        "storage_id",
        "gpu_id",
        "os_id",
    ];

    return requiredKeys.every((key) => selectedIds[key] != null && selectedIds[key] !== "");
}

function readSelectedIdsFromQuery() {
    const params = new URLSearchParams(window.location.search);
    const keys = [
        "laptop_type_id",
        "display_id",
        "color_id",
        "cpu_id",
        "ram_id",
        "storage_id",
        "gpu_id",
        "os_id",
    ];

    const selectedIds = {};
    for (const key of keys) {
        const rawValue = params.get(key);
        if (rawValue == null || rawValue === "") {
            continue;
        }

        const parsed = Number.parseInt(rawValue, 10);
        if (Number.isFinite(parsed) && parsed > 0) {
            selectedIds[key] = parsed;
        }
    }

    return hasRequiredSelectedIds(selectedIds) ? selectedIds : null;
}

function applySelectedIds(selectedIds) {
    if (!hasRequiredSelectedIds(selectedIds)) {
        return false;
    }

    const hasType = triggerSelectByValue(variantSelect, selectedIds.laptop_type_id);
    if (!hasType) {
        return false;
    }

    triggerSelectByValue(displaySelect, selectedIds.display_id);
    triggerColorSelection(selectedIds.color_id);
    triggerSelectByValue(cpuSelect, selectedIds.cpu_id);
    triggerSelectByValue(ramSelect, selectedIds.ram_id);
    triggerSelectByValue(storageSelect, selectedIds.storage_id);
    triggerSelectByValue(gpuSelect, selectedIds.gpu_id);
    triggerSelectByValue(osSelect, selectedIds.os_id);

    return true;
}

function restorePresetFromQuery() {
    const selectedIds = readSelectedIdsFromQuery();
    if (!selectedIds) {
        return false;
    }

    const restored = applySelectedIds(selectedIds);
    if (restored && saveHint) {
        saveHint.textContent = "Preset aus den Angeboten geladen.";
        saveHint.style.color = "#1f5f2c";
    }

    return restored;
}

function restoreDraftFromPurchase() {
    const rawDraft = sessionStorage.getItem("konfigurator_draft") || localStorage.getItem("konfigurator_draft");
    if (!rawDraft) {
        return;
    }

    let draft;
    try {
        draft = JSON.parse(rawDraft);
    } catch (error) {
        clearDraftStorage();
        return;
    }

    const selectedIds = (draft?.selected_ids && typeof draft.selected_ids === "object")
        ? draft.selected_ids
        : {};

    if (!applySelectedIds(selectedIds)) {
        clearDraftStorage();
        return;
    }

    clearDraftStorage();

    if (saveHint) {
        saveHint.textContent = "Konfiguration aus der Kaufseite geladen.";
        saveHint.style.color = "#1f5f2c";
    }
}

// Prueft, ob alle Pflichtkomponenten gesetzt sind.
function isConfigReadyForCheckout() {
    return [
        selected.laptop_type_id,
        selected.display_id,
        selected.color_id,
        selected.cpu_id,
        selected.ram_id,
        selected.storage_id,
        selected.gpu_id,
        selected.os_id,
    ].every(Boolean);
}

// Baut das Datenpaket für kauf.php.
function buildCheckoutPayload() {
    // Snapshot aus der UI-Zusammenfassung, damit kauf.php ohne globale App-State-Abhaengigkeit startet.
    const laptopType = readText("sum-type-name", "Individuell");

    return {
        product_name: `${laptopType} Laptop`,
        subtitle: "Konfiguration aus dem Laptop Konfigurator",
        components: [
            { label: "Laptop-Art", value: readText("sum-type-name"), price: readText("sum-type-price", "0 €") },
            { label: "Display", value: readText("sum-display-name"), price: readText("sum-display-price", "0 €") },
            { label: "Farbe", value: readText("sum-color-name"), price: readText("sum-color-price", "0 €") },
            { label: "CPU", value: readText("sum-cpu-name"), price: readText("sum-cpu-price", "0 €") },
            { label: "RAM", value: readText("sum-ram-name"), price: readText("sum-ram-price", "0 €") },
            { label: "Speicher", value: readText("sum-storage-name"), price: readText("sum-storage-price", "0 €") },
            { label: "Grafikkarte", value: readText("sum-gpu-name"), price: readText("sum-gpu-price", "0 €") },
            { label: "Betriebssystem", value: readText("sum-os-name"), price: readText("sum-os-price", "0 €") },
        ],
        prices: {
            netto: readText("price-netto", "0 €"),
            mwst: readText("price-mwst", "0 €"),
            brutto: readText("price-brutto", "0 €"),
        },
        selected_ids: {
            laptop_type_id: selected.laptop_type_id,
            display_id: selected.display_id,
            color_id: selected.color_id,
            cpu_id: selected.cpu_id,
            ram_id: selected.ram_id,
            storage_id: selected.storage_id,
            gpu_id: selected.gpu_id,
            os_id: selected.os_id,
        },
    };
}

// Bindet den Bestellbutton unabhaengig vom API-Init.
function bindOrderButton() {
    if (!orderBtn || orderBtn.dataset.checkoutBound === "1") return;

    orderBtn.dataset.checkoutBound = "1";
    orderBtn.addEventListener("click", () => {
        if (saveHint) {
            saveHint.textContent = "Weiterleitung zur Kaufseite...";
            saveHint.style.color = "#1f5f2c";
        }

        const payload = buildCheckoutPayload();
        // Die Kaufseite liest diesen Snapshot aus sessionStorage und rendert daraus Inhalte/Preise.
        sessionStorage.setItem("checkout_data", JSON.stringify(payload));
        window.location.href = "kauf.php?quelle=konfigurator";
    });
}

// ─── Init ─────────────────────────────────────────────────────────────────────
async function init() {
    initViewer(viewer);
    bindOrderButton();

    viewer.addEventListener("load", () => {
        updateMaterial(viewer);
        reapplyColor();
    });

    let types, displays, cpus, rams, storages, gpus, colors, oss;
    try {
        // Alle Referenzdaten parallel laden, damit der Konfigurator schneller startklar ist.
        [types, displays, cpus, rams, storages, gpus, colors, oss] = await Promise.all([
            loadLaptopTypes(), loadDisplaySizes(), loadCPUs(), loadRAM(),
            loadStorage(), loadGPUs(), loadColors(), loadOS()
        ]);
    } catch (error) {
        console.error("Konfigurator-Init fehlgeschlagen:", error);
        if (saveHint) {
            saveHint.textContent = "Konfigurator-Daten konnten nicht geladen werden.";
            saveHint.style.color = "#b00020";
        }
        return;
    }

    fillDropdown(variantSelect,  types,    t => t.name,
        { modelFile: t => t.model_file, placeholder: true });
    fillDropdown(displaySelect,  displays, d => `${d.size}"`,
        { priceFn: d => d.price, extraData: d => ({ size: d.size }), placeholder: true });
    fillDropdown(cpuSelect,      cpus,     c => `${c.hersteller} ${c.name}`,
        { priceFn: c => c.price, placeholder: true });
    fillDropdown(ramSelect,      rams,     r => `${r.kapazitaet} ${r.modell}`,
        { priceFn: r => r.price, placeholder: true });
    fillDropdown(storageSelect,  storages, s => `${s.size} GB ${s.modell}`,
        { priceFn: s => s.price, placeholder: true });
    fillDropdown(gpuSelect,      gpus,     g => g.name,
         { priceFn: g => g.price });
    fillDropdown(osSelect,       oss,      o => o.name,
        { priceFn: o => o.price });
    

    // ✅ Alles sperren beim Start
    lockAll();

    // Farben rendern
    renderColors(colors, colorRow, color => {
        price.color = parseFloat(color.price) || 0;
        selected.color_id = color.id;
        updateSummary("color", color.name, price.color);
        if (colorNameHint) colorNameHint.textContent = color.name;
        updateTotal();
        // ✅ Schritt 3 → CPU freischalten
        unlock(cpuSelect);
    });

    // Initialpreise für bereits vorausigewählte Select-Werte (GPU/OS haben keinen vorherigen Schritt).
    const val = (sel) => parseFloat(sel?.selectedOptions[0]?.dataset.price) || 0;
    const txt = (sel) => sel?.selectedOptions[0]?.textContent || "–";
    const id  = (sel) => sel?.selectedOptions[0]?.value || null;

    price.gpu     = val(gpuSelect);
    price.os      = val(osSelect);
    selected.gpu_id = id(gpuSelect);
    selected.os_id  = id(osSelect);

    updateSummary("gpu", txt(gpuSelect), price.gpu);
    updateSummary("os",  txt(osSelect),  price.os);
    updateTotal();

    // ─── Event Listener mit schrittweisem Freischalten ───────────────────────

    // Schritt 1: Laptop-Art → Display freischalten
    variantSelect?.addEventListener("change", () => {
        const opt = variantSelect.selectedOptions[0];
        if (!opt?.value) return;

        price.type = parseFloat(opt?.dataset.price) || 0;
        selected.laptop_type_id = opt.value;
        updateSummary("type", opt.textContent || "–", price.type);

        if (opt.dataset.modelFile) {
            setModelType(getModelType(opt.dataset.modelFile));
            viewer.src = `models/${opt.dataset.modelFile}`;
        }
        updateTotal();

        // ✅ Schritt 1 → Display freischalten
        unlock(displaySelect);
    });

    // Schritt 2: Display → Farbe freischalten
    displaySelect?.addEventListener("change", () => {
        const opt = displaySelect.selectedOptions[0];
        if (!opt?.value) return;

        price.display = parseFloat(opt?.dataset.price) || 0;
        selected.display_id = opt.value;
        updateSummary("display", opt.textContent || "–", price.display);
        if (opt.dataset.size) applyScale(viewer, opt.dataset.size);
        updateTotal();

        // ✅ Schritt 2 → Farbe freischalten
        unlock(colorRow);
    });

    // Schritt 3: Farbe → CPU (wird in renderColors callback gemacht)

    // Schritt 4: CPU → RAM
    bindSelect(cpuSelect,     "cpu",     "cpu",     "cpu",     cpus,     "cpu_id",     ramSelect);

    // Schritt 5: RAM → Storage
    bindSelect(ramSelect,     "ram",     "ram",     "ram",     rams,     "ram_id",     storageSelect);

    // Schritt 6: Storage → GPU
    bindSelect(storageSelect, "storage", "storage", "storage", storages, "storage_id", gpuSelect);

    // Schritt 7: GPU → OS
    bindSelect(gpuSelect,     "gpu",     "gpu",     "gpu",     gpus,     "gpu_id",     osSelect);

    // Schritt 8: OS → kein weiterer Schritt
    bindSelect(osSelect,      "os",      "os",      "os",      oss,      "os_id",      null);

    const restoredFromPreset = restorePresetFromQuery();
    if (!restoredFromPreset) {
        restoreDraftFromPurchase();
    }

    // Speichern-Modal
    initSaveModal(getCurrentConfig);
}

init();