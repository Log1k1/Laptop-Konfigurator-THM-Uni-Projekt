// js/ui/dropdown-ui.js

/**
 * @param {HTMLSelectElement} select
 * @param {Array} items
 * @param {Function} labelFn
 * @param {Object} options
 * @param {Function}  [priceFn]      - gibt den Preis zurück
 * @param {Function}  [modelFile]    - gibt model_file zurück
 *   @param {Function}  [extraData]    - gibt extra data-Attribute zurück
 *   @param {boolean}   [placeholder]  - fügt "Bitte Auswählen" als erste Option ein
 */
export function fillDropdown(select, items, labelFn, options = {}) {
    if (!select) {
        console.warn("fillDropdown: Element nicht gefunden", select);
        return;
    }

    select.innerHTML = "";

    // ✅ Platzhalter als erste Option
    if (options.placeholder) {
        const placeholder = document.createElement("option");
        placeholder.value    = "";
        placeholder.textContent = "Bitte Auswählen";
        placeholder.disabled = true;
        placeholder.selected = true;
        select.appendChild(placeholder);
    }

    items.forEach(item => {
        const opt = document.createElement("option");
        opt.value       = item.id;
        opt.textContent = labelFn(item);

        const priceValue = options.priceFn ? options.priceFn(item) : (item.price ?? 0);
        opt.dataset.price = priceValue;

        if (options.modelFile) {
            opt.dataset.modelFile = options.modelFile(item);
        }

        if (options.extraData) {
            const extra = options.extraData(item);
            Object.entries(extra).forEach(([key, val]) => {
                opt.dataset[key] = val;
            });
        }

        select.appendChild(opt);
    });
}