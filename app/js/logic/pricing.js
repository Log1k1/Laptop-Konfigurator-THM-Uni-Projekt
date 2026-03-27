// js/logic/pricing.js

/*
 * Lesereihenfolge:
 * 1) roundMoney() und clampPercent() sind kleine Guard-Helper.
 * 2) calculatePriceBreakdown() ist die Kernfunktion für alle Preiswerte.
 * 3) formatEuro() macht aus Zahlen eine Anzeige für die UI.
 * 4) parseEuro() wandelt Texte wie "1.234,56 €" wieder in Number um.
 */

// Zentraler Standard-Steuersatz (19%), wenn kein gültiger Wert übergeben wurde.
export const DEFAULT_TAX_RATE = 0.19;

// Rundet auf genau 2 Nachkommastellen und fängt ungültige Eingaben als 0 ab.
export function roundMoney(value) {
    // Number(value) konvertiert Strings wie "12.3" in Zahlen; || 0 faengt NaN ab.
    return Math.round((Number(value) || 0) * 100) / 100;
}

// Erzwingt einen ganzzahligen Prozentwert zwischen 0 und 100.
export function clampPercent(value) {
    const numericValue = Number(value) || 0;
    return Math.min(100, Math.max(0, Math.trunc(numericValue)));
}

// Berechnet alle Preisbestandteile aus Netto + Rabatt + Steuersatz.
export function calculatePriceBreakdown(netPrice, discountPercent = 0, taxRate = DEFAULT_TAX_RATE) {
    // Nur endliche, nicht negative Steuerwerte akzeptieren; sonst auf Standard zurueckfallen.
    const safeTaxRate = Number.isFinite(taxRate) ? Math.max(0, taxRate) : DEFAULT_TAX_RATE;

    // Netto darf nicht negativ sein; danach sauber runden.
    const net = roundMoney(Math.max(0, Number(netPrice) || 0));

    // Steuer und Brutto direkt aus dem Netto berechnen.
    const tax = roundMoney(net * safeTaxRate);
    const gross = roundMoney(net + tax);

    // Rabatt auf gueltigen Prozentbereich begrenzen und auf Brutto anwenden.
    const safeDiscountPercent = clampPercent(discountPercent);
    const discountAmount = roundMoney(gross * (safeDiscountPercent / 100));

    // Endpreis darf nie negativ werden.
    const total = roundMoney(Math.max(0, gross - discountAmount));

    return {
        net,
        tax,
        gross,
        discountPercent: safeDiscountPercent,
        discountAmount,
        total,
    };
}

// Formatiert eine Zahl in deutsche Waehrungsdarstellung, z. B. "1.234,56 €".
export function formatEuro(value) {
    return roundMoney(value).toLocaleString("de-DE", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }) + " €";
}

// Parsed Preis-Strings robust zu Number (unterstuetzt Komma- und Punkt-Notation).
export function parseEuro(value) {
    // Zahlen direkt durchreichen (mit Schutz gegen Infinity/NaN).
    if (typeof value === "number") {
        return Number.isFinite(value) ? value : 0;
    }

    // Alles außer String ist für diese Funktion ungültig.
    if (typeof value !== "string") {
        return 0;
    }

    // Entfernt Waehrungszeichen, Leerzeichen und sonstige Fremdzeichen.
    const cleaned = value.replace(/[^0-9,.-]/g, "").trim();
    if (!cleaned) {
        return 0;
    }

    // Letzte Trennzeichen bestimmen, um Dezimaltrennzeichen korrekt zu erkennen.
    const lastComma = cleaned.lastIndexOf(",");
    const lastDot = cleaned.lastIndexOf(".");

    let normalized = cleaned;
    if (lastComma !== -1 && lastDot !== -1) {
        // Beide vorhanden: das spätere Zeichen ist sehr wahrscheinlich das Dezimaltrennzeichen.
        normalized = lastComma > lastDot
            ? cleaned.replace(/\./g, "").replace(",", ".")
            : cleaned.replace(/,/g, "");
    } else if (lastComma !== -1) {
        // Nur Komma vorhanden: als Dezimaltrennzeichen behandeln.
        normalized = cleaned.replace(/\./g, "").replace(",", ".");
    } else {
        // Nur Punkt oder gar kein Trennzeichen: Kommas entfernen.
        normalized = cleaned.replace(/,/g, "");
    }

    // parseFloat liest bis zur ersten ungültigen Stelle; bei Fehlschlag 0 zurückgeben.
    const parsed = Number.parseFloat(normalized);
    return Number.isFinite(parsed) ? parsed : 0;
}
