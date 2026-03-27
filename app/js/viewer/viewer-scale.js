// js/viewer/viewer-scale.js

export const scaleMap = {
    13: "0.9 0.9 0.9",
    15: "1 1 1",
    17: "1.1 1.1 1.1"
};

export function applyScale(viewer, size) {
    // size kommt als String aus dem Select-Value (die ID aus der DB)
    // Wir matchen auf die Display-Größe in Zoll
    const sizeNum = parseInt(size);
    const scale = scaleMap[sizeNum] ?? "1 1 1";
    viewer.scale = scale;
}