// js/ui/color-ui.js

import { applyColor } from "../viewer/viewer-material.js";

export function renderColors(colors, container, onSelect) {
    if (!container) {
        console.warn("renderColors: container nicht gefunden");
        return;
    }

    container.innerHTML = "";

    colors.forEach(c => {
        // ✅ Wrapper-Div (für Label darunter)
        const wrapper = document.createElement("div");
        wrapper.classList.add("color-wrapper");

        // ✅ Farbkreis mit korrekter CSS-Klasse "color-swatch"
        const swatch = document.createElement("div");
        swatch.classList.add("color-swatch");
        swatch.style.backgroundColor = c.hex;
        swatch.title = c.name; // Tooltip beim Hover
        swatch.dataset.colorId = c.id; // Für programmatisches Laden

        swatch.addEventListener("click", () => {
            // Alle abwählen, diesen markieren
            document.querySelectorAll(".color-swatch").forEach(s => s.classList.remove("selected"));
            swatch.classList.add("selected");

            // Farbname im Hint anzeigen
            const hint = document.getElementById("colorNameHint");
            if (hint) hint.textContent = c.name;

            onSelect(c);
            applyColor(c.hex);
        });

        wrapper.appendChild(swatch);
        container.appendChild(wrapper);
    });
}