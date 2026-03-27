// js/viewer/viewer-init.js

import { updateMaterial } from "./viewer-material.js";

export function initViewer(viewer) {
    viewer.addEventListener("load", () => {
        updateMaterial(viewer);
    });
}
