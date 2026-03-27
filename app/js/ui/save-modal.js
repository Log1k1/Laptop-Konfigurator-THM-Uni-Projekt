// js/ui/save-modal.js

// ─── Modal HTML einmalig erstellen ───────────────────────────────────────────
function createModal() {
    if (document.getElementById("saveModal")) return;

    document.body.insertAdjacentHTML("beforeend", `
        <div id="saveModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center;">
            <div style="background:#fff; border-radius:16px; padding:32px; width:400px; box-shadow:0 8px 32px rgba(0,0,0,0.2);">
                <h3 style="margin:0 0 8px; font-size:1.2rem;">Konfiguration speichern</h3>
                <p style="margin:0 0 20px; color:#666; font-size:0.9rem;">Gib deiner Konfiguration einen Namen.</p>

                <input id="configNameInput" type="text" placeholder="z.B. Gaming Setup 2025"
                    style="width:100%; padding:10px 12px; border-radius:10px; border:1px solid #ccc;
                           font-size:1rem; box-sizing:border-box; margin-bottom:8px;">
                <p id="configNameError" style="color:#e05c3a; font-size:0.82rem; margin:0 0 16px; display:none;"></p>

                <div style="display:flex; gap:10px;">
                    <button id="modalCancelBtn"
                        style="flex:1; padding:10px; border-radius:10px; border:1px solid #ccc;
                               background:#fff; cursor:pointer; font-size:0.95rem;">
                        Abbrechen
                    </button>
                    <button id="modalSaveBtn"
                        style="flex:1; padding:10px; border-radius:10px; border:none;
                               background:linear-gradient(135deg,#6a11cb,#2575fc);
                               color:#fff; cursor:pointer; font-size:0.95rem; font-weight:600;">
                        Speichern
                    </button>
                </div>
                <p id="modalSuccess" style="color:#3a7a3a; font-size:0.85rem; margin:12px 0 0; display:none; text-align:center;">
                    ✓ Konfiguration gespeichert!
                </p>
            </div>
        </div>
    `);

    // Außerhalb klicken → schließen
    document.getElementById("saveModal").addEventListener("click", (e) => {
        if (e.target.id === "saveModal") closeModal();
    });

    document.getElementById("modalCancelBtn").addEventListener("click", closeModal);
}

function openModal() {
    const modal = document.getElementById("saveModal");
    modal.style.display = "flex";
    document.getElementById("configNameInput").value = "";
    document.getElementById("configNameError").style.display = "none";
    document.getElementById("modalSuccess").style.display = "none";
    document.getElementById("configNameInput").focus();
}

function closeModal() {
    document.getElementById("saveModal").style.display = "none";
}

// ─── Konfiguration speichern ─────────────────────────────────────────────────
async function saveConfiguration(getConfigFn) {
    const nameInput = document.getElementById("configNameInput");
    const errorEl   = document.getElementById("configNameError");
    const successEl = document.getElementById("modalSuccess");
    const saveBtn   = document.getElementById("modalSaveBtn");

    const name = nameInput.value.trim();

    if (!name) {
        errorEl.textContent = "Bitte einen Namen eingeben.";
        errorEl.style.display = "block";
        return;
    }
    errorEl.style.display = "none";

    const config = getConfigFn();

    if (!config.laptop_type_id || !config.display_id || !config.cpu_id) {
        errorEl.textContent = "Bitte zuerst alle Pflichtfelder auswählen.";
        errorEl.style.display = "block";
        return;
    }

    saveBtn.disabled = true;
    saveBtn.textContent = "Speichern...";

    try {
        const res = await fetch("/api/save_configuration.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ name, ...config })
        });

        const data = await res.json();

        if (data.success) {
            successEl.style.display = "block";
            setTimeout(closeModal, 1500);
        } else {
            errorEl.textContent = data.error ?? "Fehler beim Speichern.";
            errorEl.style.display = "block";
        }
    } catch (e) {
        errorEl.textContent = "Netzwerkfehler. Bitte erneut versuchen.";
        errorEl.style.display = "block";
    } finally {
        saveBtn.disabled = false;
        saveBtn.textContent = "Speichern";
    }
}

// ─── Export: Init ────────────────────────────────────────────────────────────
export function initSaveModal(getConfigFn) {
    createModal();

    const saveConfigBtn = document.getElementById("save-config");
    if (saveConfigBtn) {
        saveConfigBtn.addEventListener("click", openModal);
    }

    document.getElementById("modalSaveBtn").addEventListener("click", () => {
        saveConfiguration(getConfigFn);
    });

    // Enter-Taste im Input
    document.getElementById("configNameInput").addEventListener("keydown", (e) => {
        if (e.key === "Enter") saveConfiguration(getConfigFn);
    });
}