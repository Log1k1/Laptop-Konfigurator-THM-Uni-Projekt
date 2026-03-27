// js/purchase.js

/*
 * Lesereihenfolge:
 * 1) initPurchasePage() sammelt DOM-Referenzen und Initialwerte.
 * 2) loadConfiguratorData() liest den Checkout-Snapshot aus sessionStorage.
 * 3) applyDiscountCode() prueft Rabattcodes ueber die API.
 * 4) placeOrder-Handler setzt bewusst nur Abschluss-Feedback (kein Payment-Flow).
 */

import {
    calculatePriceBreakdown,
    clampPercent,
    formatEuro,
    parseEuro,
} from "./logic/pricing.js";

// Preis- und Anzeige-Logik für die Kaufseite, inklusive Rabattcode-Prüfung und Endpreisberechnung.
export function initPurchasePage({ isConfiguratorCheckout = false, baseNetto = 0, taxRate } = {}) {
    let currentNetto = Number(baseNetto) || 0;
    let discountPercent = 0;
    let appliedCode = "";

    const priceNettoEl = document.getElementById("price-netto");
    const priceTaxEl = document.getElementById("price-tax");
    const priceDiscountEl = document.getElementById("price-discount");
    const priceDiscountLabelEl = document.getElementById("price-discount-label");
    const priceTotalEl = document.getElementById("price-total");

    // Ohne diese Kern-Elemente ist die Kaufansicht unvollstaendig, daher frueher Exit.
    if (!priceNettoEl || !priceTaxEl || !priceDiscountEl || !priceDiscountLabelEl || !priceTotalEl) {
        return;
    }

    const discountInput = document.getElementById("discount-code");
    const applyDiscountBtn = document.getElementById("apply-discount");
    const discountFeedback = document.getElementById("discount-feedback");
    const placeOrderBtn = document.getElementById("place-order");
    const orderFeedback = document.getElementById("order-feedback");
    const toConfiguratorLink = document.getElementById("to-configurator-link");

    const cfgList = document.getElementById("cfg-components");
    const cfgEmptyState = document.getElementById("cfg-empty-state");

    function updatePriceView() {
        const breakdown = calculatePriceBreakdown(currentNetto, discountPercent, taxRate);

        priceNettoEl.textContent = formatEuro(breakdown.net);
        priceTaxEl.textContent = formatEuro(breakdown.tax);
        priceDiscountLabelEl.textContent = `Rabatt (${breakdown.discountPercent}%)`;
        priceDiscountEl.textContent = `-${formatEuro(breakdown.discountAmount)}`;
        priceTotalEl.textContent = formatEuro(breakdown.total);
    }

    function renderConfiguratorComponents(components) {
        if (!cfgList) {
            return;
        }

        cfgList.innerHTML = "";

        components.forEach((component) => {
            const li = document.createElement("li");

            const label = document.createElement("span");
            label.className = "component-label";
            label.textContent = component?.label || "Komponente";

            const value = document.createElement("span");
            value.className = "component-value";
            value.textContent = component?.value || "-";

            const price = document.createElement("span");
            price.className = "component-price";
            price.textContent = component?.price || "-";

            li.appendChild(label);
            li.appendChild(value);
            li.appendChild(price);
            cfgList.appendChild(li);
        });
    }

    function buildConfiguratorDraft() {
        if (isConfiguratorCheckout) {
            const rawCheckout = sessionStorage.getItem("checkout_data");
            if (rawCheckout) {
                try {
                    const checkoutData = JSON.parse(rawCheckout);
                    if (checkoutData && Array.isArray(checkoutData.components) && checkoutData.components.length > 0) {
                        return {
                            product_name: checkoutData.product_name || "Konfiguration",
                            subtitle: checkoutData.subtitle || "Konfiguration aus dem Laptop Konfigurator",
                            components: checkoutData.components,
                            selected_ids: checkoutData.selected_ids || {},
                        };
                    }
                } catch (error) {
                    return null;
                }
            }
        }

        return null;
    }

    function redirectToConfiguratorWithDraft() {
        const draft = buildConfiguratorDraft();
        if (!draft) {
            return false;
        }

        const serializedDraft = JSON.stringify(draft);
        sessionStorage.setItem("konfigurator_draft", serializedDraft);
        localStorage.setItem("konfigurator_draft", serializedDraft);
        window.location.href = "konfigurator.php?quelle=kauf";
        return true;
    }

// Liest die Konfigurations- und Preisdetails aus sessionStorage, die vom Konfigurator hinterlegt wurden.
    function loadConfiguratorData() {
        if (!isConfiguratorCheckout) {
            updatePriceView();
            return;
        }

        // Daten werden beim Klick auf "Jetzt bestellen" im Konfigurator in sessionStorage abgelegt.
        const raw = sessionStorage.getItem("checkout_data");
        if (!raw) {
            cfgEmptyState?.classList.remove("hidden");
            currentNetto = 0;
            updatePriceView();
            return;
        }

        try {
            const data = JSON.parse(raw);
            // Defensive Pruefung gegen veraltete oder unvollstaendige Payloads.
            if (!data || !Array.isArray(data.components)) {
                throw new Error("invalid checkout_data payload");
            }

            const titleEl = document.getElementById("purchase-title");
            const subtitleEl = document.getElementById("purchase-subtitle");
            if (titleEl && data.product_name) {
                titleEl.textContent = data.product_name;
            }
            if (subtitleEl && data.subtitle) {
                subtitleEl.textContent = data.subtitle;
            }

            renderConfiguratorComponents(data.components);
            currentNetto = parseEuro(data?.prices?.netto || "0");
            updatePriceView();
        } catch (error) {
            cfgEmptyState?.classList.remove("hidden");
            currentNetto = 0;
            updatePriceView();
        }
    }

// Prueft den Rabattcode ueber die API und aktualisiert die Ansicht entsprechend.
    async function applyDiscountCode() {
        if (!discountInput || !applyDiscountBtn || !discountFeedback) {
            return;
        }

        const code = discountInput.value.trim();

        if (!code) {
            discountPercent = 0;
            appliedCode = "";
            discountFeedback.textContent = "Kein Rabattcode eingegeben.";
            discountFeedback.style.color = "#666";
            updatePriceView();
            return;
        }

        // UI sperren, damit waehrend der Pruefung keine doppelten Requests entstehen.
        applyDiscountBtn.disabled = true;
        applyDiscountBtn.textContent = "Pruefe...";

        try {
            const res = await fetch("api/validate_discount_code.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ code }),
            });

            const data = await res.json();

            if (res.ok && data.valid) {
                discountPercent = clampPercent(data.discount_percent);
                appliedCode = data.code || code;
                discountFeedback.textContent = `${appliedCode} angewendet (${discountPercent}% Rabatt).`;
                discountFeedback.style.color = "#1f5f2c";
            } else {
                discountPercent = 0;
                appliedCode = "";
                discountFeedback.textContent = data.error || "Rabattcode ungültig.";
                discountFeedback.style.color = "#b00020";
            }
        } catch (error) {
            discountPercent = 0;
            appliedCode = "";
            discountFeedback.textContent = "Rabattcode konnte nicht geprueft werden.";
            discountFeedback.style.color = "#b00020";
        } finally {
            applyDiscountBtn.disabled = false;
            applyDiscountBtn.textContent = "Code anwenden";
            updatePriceView();
        }
    }

// Simulierter Bestellabschluss, der bewusst keinen echten Checkout-Flow implementiert, sondern nur Feedback mit dem Endpreis gibt.
    placeOrderBtn?.addEventListener("click", async () => {
        if (discountInput?.value.trim() && !appliedCode) {
            await applyDiscountCode();
        }

        // Projekt-Scope: bewusst kein echter Checkout, sondern Abschluss-Feedback mit Endpreis.
        if (orderFeedback) {
            orderFeedback.textContent = `Bestellung vorbereitet. Endpreis: ${priceTotalEl.textContent}`;
            orderFeedback.style.color = "#1f5f2c";
        }
    });

    toConfiguratorLink?.addEventListener("click", (event) => {
        if (!isConfiguratorCheckout) {
            return;
        }

        if (redirectToConfiguratorWithDraft()) {
            event.preventDefault();
        }
    });

// Event-Listener für Rabattcode-Anwendung und Bestellabschluss, sowie Initialdatenladung vom Konfigurator.
    applyDiscountBtn?.addEventListener("click", applyDiscountCode);
    discountInput?.addEventListener("keydown", (event) => {
        if (event.key === "Enter") {
            event.preventDefault();
            applyDiscountCode();
        }
    });

    loadConfiguratorData();
}
