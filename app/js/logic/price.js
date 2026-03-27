// js/logic/price.js

import { calculatePriceBreakdown, formatEuro } from "./pricing.js";

export const price = {
    type: 0,
    display: 0,
    color: 0,
    cpu: 0,
    ram: 0,
    storage: 0,
    gpu: 0,
    os: 0
};

export function getCurrentNetPrice() {
    return Object.values(price).reduce((sum, current) => sum + current, 0);
}

export function updateTotal() {
    const breakdown = calculatePriceBreakdown(getCurrentNetPrice());

    const nettoEl = document.getElementById("price-netto");
    const mwstEl = document.getElementById("price-mwst");
    const bruttoEl = document.getElementById("price-brutto");

    if (nettoEl) nettoEl.textContent = formatEuro(breakdown.net);
    if (mwstEl) mwstEl.textContent = formatEuro(breakdown.tax);
    if (bruttoEl) bruttoEl.textContent = formatEuro(breakdown.gross);

    return breakdown;
}
