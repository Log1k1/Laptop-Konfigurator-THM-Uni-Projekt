// js/api.js

export async function loadLaptopTypes() {
    return fetch("api/get_laptop_types.php").then(r => r.json());
}

export async function loadDisplaySizes() {
    return fetch("api/get_display_sizes.php").then(r => r.json());
}

export async function loadCPUs() {
    return fetch("api/get_cpus.php").then(r => r.json());
}

export async function loadRAM() {
    return fetch("api/get_ram.php").then(r => r.json());
}

export async function loadStorage() {
    return fetch("api/get_storage.php").then(r => r.json());
}

export async function loadGPUs() {
    return fetch("api/get_gpus.php").then(r => r.json());
}

export async function loadColors() {
    return fetch("api/get_colors.php").then(r => r.json());
}

export async function loadOS() {
    return fetch("api/get_os.php").then(r => r.json());
}
