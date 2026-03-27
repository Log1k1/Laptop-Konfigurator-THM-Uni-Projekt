// js/ui/component-ui.js

// ─── Bildpfade pro Komponente ────────────────────────────────────────────────
// Dateiname wird aus Name/Modell generiert — Leerzeichen → _, Kleinbuchstaben

function toImageName(str) {
    return str
        .toLowerCase()
        .replace(/\s+/g, "_")
        .replace(/[^a-z0-9_]/g, "");
}

const imageConfig = {
    cpu: (item) => `/img/cpu/${toImageName(item.hersteller + "_" + item.name)}.png`,
    gpu: (item) => item.name === "Keine" ? null : `/img/gpu/${toImageName(item.name)}.png`,
    ram: (item) => `/img/ram/${toImageName(item.kapazitaet + "_" + item.modell)}.png`,
    storage: (item) => `/img/storage/${toImageName(item.size + "gb_" + item.modell)}.png`,
    os:  (item) => `/img/os/${toImageName(item.name)}.png`,
};

// ─── Detail-Felder pro Komponente ────────────────────────────────────────────
const detailConfig = {
    cpu: (item) => [
        { label: "Hersteller",  value: item.hersteller },
        { label: "Modell",      value: item.name },
        { label: "Basis-Takt",  value: item.basis_takt_ghz + " GHz" },
        { label: "Max-Takt",    value: item.max_takt_ghz + " GHz" },
        { label: "Kerne",       value: item.kerne },
        { label: "Threads",     value: item.threads },
        { label: "TDP",         value: item.tdp_watt + " W" },
    ],
    gpu: (item) => item.name === "Keine" ? [] : [
        { label: "Modell",          value: item.name },
        { label: "Speicher",        value: item.speicherkapazitaet },
        { label: "Speicher-Typ",    value: item.speicher_typ },
        { label: "Grundfrequenz",   value: item.grundfrequenz },
        { label: "Leistungsaufnahme", value: item.leistungsaufnahme + " W" },
        { label: "Speicherbus",     value: item.speicherbus },
    ],
    ram: (item) => [
        { label: "Kapazität",   value: item.kapazitaet },
        { label: "Modell",      value: item.modell },
    ],
    storage: (item) => [
        { label: "Kapazität",   value: item.size + " GB" },
        { label: "Modell",      value: item.modell },
        { label: "Typ",         value: item.typ },
        { label: "Lesen",       value: item.lesen },
        { label: "Schreiben",   value: item.schreiben },
        { label: "Formfaktor",  value: item.formfaktor },
    ],
    os: (item) => [
        { label: "Betriebssystem", value: item.name },
    ],
};

// ─── Bild anzeigen ───────────────────────────────────────────────────────────
export function showComponentImage(type, item) {
    const img = document.getElementById("componentPreviewImage");
    if (!img) return;

    const pathFn = imageConfig[type];
    const path   = pathFn ? pathFn(item) : null;

    if (!path) {
        img.src   = "";
        img.style.display = "none";
        return;
    }

    img.style.display = "block";
    img.src  = path;
    img.alt  = item.name ?? item.modell ?? type;

    // Fallback falls Bild nicht existiert
    img.onerror = () => {
        img.style.display = "none";
        console.warn(`Bild nicht gefunden: ${path}`);
    };
}

// ─── Details anzeigen ────────────────────────────────────────────────────────
export function showComponentDetails(type, item) {
    const container = document.getElementById("componentDetails");
    if (!container) return;

    const detailFn = detailConfig[type];
    const fields   = detailFn ? detailFn(item) : [];

    if (fields.length === 0) {
        container.innerHTML = "<p style='color:#aaa'>Keine Details verfügbar.</p>";
        return;
    }

    container.innerHTML = fields.map(f => `
        <div class="detail-row">
            <span class="detail-label">${f.label}</span>
            <span class="detail-value">${f.value ?? "–"}</span>
        </div>
    `).join("");
}