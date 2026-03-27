// js/viewer/viewer-material.js

// js/viewer/viewer-material.js

// ─── Welche Materials pro Modell einfärben ───────────────────────────────────
const colorTargets = {
    office: {
        byName: ["case"],           // Office: nur "case" nach Name
        byIndex: []
    },
    gaming: {
        byName: [],
        byIndex: [2, 4, 8]          // Gaming: Index 2, 4, 8
    }
};

let currentViewer  = null;
let currentModelType = "office";   // wird beim Modellwechsel gesetzt
let currentColor   = [1, 1, 1, 1]; // weiß als Default

// ─── Modelltyp setzen (beim Wechsel im Dropdown) ─────────────────────────────
export function setModelType(type) {
    // type = "office" oder "gaming" (aus model_file ableiten)
    currentModelType = type;
}

// ─── Viewer-Referenz speichern + bei Load einfärben ──────────────────────────
export function updateMaterial(viewer) {
    currentViewer = viewer;
}

// ─── Hilfsfunktion: betroffene Materials holen ───────────────────────────────
function getTargetMaterials(mats) {
    const targets = colorTargets[currentModelType] ?? colorTargets.office;
    const result  = [];

    mats.forEach((mat, i) => {
        if (targets.byName.includes(mat.name))  result.push(mat);
        if (targets.byIndex.includes(i))        result.push(mat);
    });

    return result;
}

// ─── Farbe anwenden ──────────────────────────────────────────────────────────
export function applyColor(hex) {
    const r = parseInt(hex.slice(1, 3), 16) / 255;
    const g = parseInt(hex.slice(3, 5), 16) / 255;
    const b = parseInt(hex.slice(5, 7), 16) / 255;
    currentColor = [r, g, b, 1];

    const mats = currentViewer?.model?.materials;
    if (!mats) return;

    getTargetMaterials(mats).forEach(mat => {
        mat.pbrMetallicRoughness.setBaseColorFactor(currentColor);
    });
}

// ─── Nach Modellwechsel Farbe neu anwenden ───────────────────────────────────
export function reapplyColor() {
    const mats = currentViewer?.model?.materials;
    if (!mats) return;

    getTargetMaterials(mats).forEach(mat => {
        mat.pbrMetallicRoughness.setBaseColorFactor(currentColor);
    });
}