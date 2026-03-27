/*
 * js/ui/load-config-modal.js
 * 
 * Simples Modal zum Aufruf gespeicherter Konfigurationen.
 * 
 * Lesereihenfolge:
 * 1) Modal und Button Elemente finden
 * 2) load-config Button → Modal öffnen + Konfigurationen laden
 * 3) loadAndRenderConfigurations() - Holt Konfigurationen vom Server, zeigt als Liste
 * 4) Bei Klick auf eine Config: loadConfigurationIntoConfigurator() - Befüllt alle Selects
 * 5) Close-Button → Modal schließen
 */

// ─── DOM ELEMENTS ─────────────────────────────────────────────────────────

const loadConfigBtn = document.getElementById("load-config");
const loadConfigModal = document.getElementById("load-config-modal");
const closeLoadConfigBtn = document.getElementById("close-load-config");
const loadConfigList = document.getElementById("load-config-list");

// ─── LOAD AND RENDER CONFIGURATIONS ────────────────────────────────────

/**
 * Lädt Konfigurationen vom Server via API und rendert sie als nutzbare Liste im Modal.
 * Bei jedem Klick auf eine Config wird diese in den Konfigurator geladen.
 * Delete-Button löscht die Konfiguration nach Bestätigung.
 */
async function loadAndRenderConfigurations() {
    loadConfigList.innerHTML = "<p>Lädt Konfigurationen...</p>";

    try {
        const response = await fetch("api/get_configurations.php");
        
        if (!response.ok) {
            loadConfigList.innerHTML = "<p style='color: #b00020;'>❌ Fehler beim Laden</p>";
            return;
        }

        const configs = await response.json();

        if (!configs || configs.length === 0) {
            loadConfigList.innerHTML = "<p>Keine gespeicherten Konfigurationen.</p>";
            return;
        }

        // Rendere als einfache Liste
        loadConfigList.innerHTML = "<ul class='config-select-list'>" +
            configs.map(c => `
                <li data-config-id="${c.id}" class="config-item">
                    <div class="config-info" style="cursor: pointer; flex: 1;">
                        <strong>${escapeHtml(c.name)}</strong><br>
                        <small style="color: #666;">${c.laptop_type || "–"}, ${formatDate(c.created_at)}</small>
                    </div>
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <span style="font-weight: 600; color: #667eea; min-width: 80px; text-align: right;">${formatEuro(c.total_price)}</span>
                        <button class="config-delete-btn" data-config-id="${c.id}" style="padding: 6px 10px; background: #d32f2f; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 12px;">Löschen</button>
                    </div>
                </li>
            `).join("") +
            "</ul>";

        // Event-Listener: Klick auf Config laden
        loadConfigList.querySelectorAll(".config-info").forEach(info => {
            info.addEventListener("click", () => {
                const li = info.closest("li");
                const configId = li.dataset.configId;
                const configData = configs.find(c => c.id == configId);
                if (configData) {
                    loadConfigurationIntoConfigurator(configData);
                    loadConfigModal.style.display = "none";
                }
            });
        });

        // Event-Listener: Delete-Button
        loadConfigList.querySelectorAll(".config-delete-btn").forEach(btn => {
            btn.addEventListener("click", async (e) => {
                e.stopPropagation(); // Verhindere, dass auch der Load-Listener triggert

                const configId = btn.dataset.configId;
                if (!confirm("Willst du diese Konfiguration wirklich löschen?")) {
                    return;
                }

                try {
                    const deleteResponse = await fetch("api/delete_configuration.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/json" },
                        body: JSON.stringify({ id: configId }),
                    });

                    if (deleteResponse.ok) {
                        // Neu laden
                        loadAndRenderConfigurations();
                    } else {
                        const error = await deleteResponse.json();
                        alert("Fehler beim Löschen: " + (error.error || "Unbekannter Fehler"));
                    }
                } catch (error) {
                    console.error("Delete-Fehler:", error);
                    alert("Netzwerkfehler beim Löschen");
                }
            });
        });

    } catch (error) {
        console.error("Fehler beim Laden der Konfigurationen:", error);
        loadConfigList.innerHTML = "<p style='color: #b00020;'>❌ Netzwerkfehler</p>";
    }
}

// ─── LOAD CONFIGURATION INTO CONFIGURATOR ─────────────────────────────────

/**
 * Befüllt den Konfigurator mit den Werten einer gespeicherten Konfiguration.
 * Setzt alle Selects und triggeert change-Events, damit UI aktualisiert wird.
 * 
 * @param {Object} config - Konfigurationsobjekt mit Component-IDs
 */
function loadConfigurationIntoConfigurator(config) {
    // Alle Selects suchen
    const fieldMap = {
        laptop_type_id: "variantSelect",
        display_id: "displaySelect",
        cpu_id: "cpuSelect",
        ram_id: "ramSelect",
        storage_id: "storageSelect",
        gpu_id: "gpuSelect",
        os_id: "osSelect",
    };

    // Jedes Feld setzen + change triggern
    Object.entries(fieldMap).forEach(([configKey, selectId]) => {
        const select = document.getElementById(selectId);
        if (select && config[configKey]) {
            select.value = config[configKey];
            select.dispatchEvent(new Event("change"));
        }
    });

    // Farbe (ist ein Button-Grid, nicht ein Select)
    if (config.color_id) {
        const colorBtn = document.querySelector(`[data-color-id="${config.color_id}"]`);
        if (colorBtn) colorBtn.click();
    }

    console.log("Konfiguration geladen: " + config.name);
}

// ─── MODAL CONTROLS ────────────────────────────────────────────────────────

// Öffnen
loadConfigBtn?.addEventListener("click", () => {
    loadConfigModal.style.display = "flex";
    loadAndRenderConfigurations();
});

// Schließen
closeLoadConfigBtn?.addEventListener("click", () => {
    loadConfigModal.style.display = "none";
});

// Modal schließen wenn modal-overlay geklickt wird
loadConfigModal?.addEventListener("click", (e) => {
    if (e.target === loadConfigModal) {
        loadConfigModal.style.display = "none";
    }
});

// ─── HELPER FUNCTIONS ──────────────────────────────────────────────────────

function escapeHtml(text) {
    const map = { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;" };
    return text.replace(/[&<>"']/g, char => map[char]);
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat("de-DE", {
        year: "numeric",
        month: "2-digit",
        day: "2-digit",
        hour: "2-digit",
        minute: "2-digit",
    }).format(date);
}

function formatEuro(value) {
    return new Intl.NumberFormat("de-DE", {
        style: "currency",
        currency: "EUR",
    }).format(value);
}
