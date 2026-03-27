<?php

/*
 * Hilfsfunktionen für Angebotsdaten:
 * Seitenangebote in PHP definieren und genaue PC-Daten aus DB lesen.
 * Lesereihenfolge:
 * 1) app_offers_catalog() enthält Angebotsdefinitionen (PHP).
 * 2) app_offers_pc_profiles() liest zugeordnete Komponenten-IDs aus DB.
 * 3) app_offers_with_components() liest Namen/Preise aus DB-Tabellen.
 * 4) app_offers_with_totals() berechnet Netto/Steuer/Brutto.
 * 3) app_offers_by_category() filtert nach Zielseite.
 * 4) app_offer_checkout_by_offer_key() liefert Kaufdaten für kauf.php.
 */

// Braucht Preis-/Format-Helper und Session-Schutz aus bootstrap.php.
require_once __DIR__ . '/bootstrap.php';

// Baut eine DB-Verbindung für Angebotsseiten auf.
function app_offers_pdo(): ?PDO
{
    static $pdo = null;
    static $initialized = false;

    if ($initialized) {
        return $pdo;
    }

    $initialized = true;

    $dbName = getenv('DB_NAME') ?: 'laptop_konfigurator';
    $dbUser = getenv('DB_USER') ?: 'benutzer';
    $dbPass = getenv('DB_PASSWORD') ?: 'benutzerpasswort';

    $candidateHosts = [];
    $envHost = getenv('DB_HOST');
    if (is_string($envHost) && trim($envHost) !== '') {
        $candidateHosts[] = trim($envHost);
    }

    $candidateHosts = array_merge($candidateHosts, ['db', '127.0.0.1', 'localhost']);
    $candidateHosts = array_values(array_unique($candidateHosts));

    foreach ($candidateHosts as $host) {
        try {
            $pdo = new PDO(
                "mysql:host={$host};dbname={$dbName};charset=utf8mb4",
                $dbUser,
                $dbPass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );

            return $pdo;
        } catch (PDOException $e) {
            // Nächsten Host versuchen.
        }
    }

    return null;
}

// Angebot-/Office-/Gaming-Seiten bleiben als PHP-Definitionen gepflegt.
function app_offers_catalog(): array
{
    return [
        [
            'offer_key' => 'student-basic',
            'category' => 'angebote',
            'header_class' => 'student',
            'title' => 'Student Basic',
            'tagline' => 'Vorlesungen, Notizen & Alltag',
            'subtitle' => 'Office-Paket für Vorlesungen, Notizen und Alltag.',
            'target_group' => 'BWL, Jura',
            
        ],
        [
            'offer_key' => 'developer',
            'category' => 'angebote',
            'header_class' => 'developer',
            'title' => 'Developer',
            'tagline' => 'Programmieren & Entwicklung',
            'subtitle' => 'Leistungsstarkes Paket für Entwicklung und Studium.',
            'target_group' => 'Informatik, Data Science',
            
        ],
        [
            'offer_key' => 'creative',
            'category' => 'angebote',
            'header_class' => 'creative',
            'title' => 'Creative',
            'tagline' => 'Design, Foto & Video',
            'subtitle' => 'Paket für Design, Content Creation und Medienarbeit.',
            'target_group' => 'Mediendesign, Architektur',
            
        ],
        [
            'offer_key' => 'office-starter',
            'category' => 'office',
            'header_class' => 'office-starter',
            'title' => 'Office Starter',
            'tagline' => 'Leichtes Setup für Alltag und Studium',
            'subtitle' => 'Leichtes Setup für Alltag und Studium.',
        ],
        [
            'offer_key' => 'office-plus',
            'category' => 'office',
            'header_class' => 'office-plus',
            'title' => 'Office Plus',
            'tagline' => 'Mehr Leistung für Multitasking',
            'subtitle' => 'Mehr Leistung für Multitasking.',
        ],
        [
            'offer_key' => 'office-pro',
            'category' => 'office',
            'header_class' => 'office-pro',
            'title' => 'Office Pro',
            'tagline' => 'Für anspruchsvolle Office Workflows',
            'subtitle' => 'Für anspruchsvolle Office Workflows.',
        ],
        [
            'offer_key' => 'gaming-starter',
            'category' => 'gaming',
            'header_class' => 'gaming-starter',
            'title' => 'Gaming Starter',
            'tagline' => 'Einstieg in Gaming',
            'subtitle' => 'Einstieg in Gaming.',
        ],
        [
            'offer_key' => 'gaming-plus',
            'category' => 'gaming',
            'header_class' => 'gaming-plus',
            'title' => 'Gaming Plus',
            'tagline' => 'Mehr FPS und Reserven',
            'subtitle' => 'Mehr FPS und Reserven.',
        ],
        [
            'offer_key' => 'gaming-pro',
            'category' => 'gaming',
            'header_class' => 'gaming-pro',
            'title' => 'Gaming Pro',
            'tagline' => 'High-End für moderne Titel',
            'subtitle' => 'High-End für moderne Titel.',
        ],
    ];
}

// Eigene Tabelle mit den exakten PC-IDs je Angebots-Key.
function app_offers_pc_profiles(PDO $pdo): array
{
    $sql = '
        SELECT
            offer_key,
            laptop_type_id,
            display_id,
            cpu_id,
            color_id,
            ram_id,
            storage_id,
            gpu_id,
            os_id
        FROM offer_pc_profiles
    ';

    $rows = $pdo->query($sql)->fetchAll();
    $profiles = [];

    foreach ($rows as $row) {
        $offerKey = (string) ($row['offer_key'] ?? '');
        if ($offerKey === '') {
            continue;
        }

        $profiles[$offerKey] = [
            'laptop_type_id' => (int) ($row['laptop_type_id'] ?? 0),
            'display_id' => (int) ($row['display_id'] ?? 0),
            'cpu_id' => (int) ($row['cpu_id'] ?? 0),
            'color_id' => (int) ($row['color_id'] ?? 0),
            'ram_id' => (int) ($row['ram_id'] ?? 0),
            'storage_id' => (int) ($row['storage_id'] ?? 0),
            'gpu_id' => (int) ($row['gpu_id'] ?? 0),
            'os_id' => (int) ($row['os_id'] ?? 0),
        ];
    }

    return $profiles;
}

function app_offers_map_rows(PDO $pdo, string $sql, callable $formatter): array
{
    $rows = $pdo->query($sql)->fetchAll();
    $result = [];

    foreach ($rows as $row) {
        $id = (int) ($row['id'] ?? 0);
        if ($id <= 0) {
            continue;
        }

        $result[$id] = $formatter($row);
    }

    return $result;
}

// Holt alle Komponenten aus DB-Tabellen; so wirken DB-Änderungen direkt auf Website-Preise/-Namen.
function app_offers_component_maps(PDO $pdo): array
{
    return [
        'laptop_types' => app_offers_map_rows(
            $pdo,
            'SELECT id, name, price FROM laptop_types',
            static fn(array $row): array => [
                'value' => (string) ($row['name'] ?? ''),
                'price' => (float) ($row['price'] ?? 0),
            ]
        ),
        'display_sizes' => app_offers_map_rows(
            $pdo,
            'SELECT id, size, price FROM display_sizes',
            static fn(array $row): array => [
                'value' => sprintf('%d"', (int) ($row['size'] ?? 0)),
                'price' => (float) ($row['price'] ?? 0),
            ]
        ),
        'cpus' => app_offers_map_rows(
            $pdo,
            'SELECT id, hersteller, name, preis_euro FROM cpus',
            static fn(array $row): array => [
                'value' => trim((string) (($row['hersteller'] ?? '') . ' ' . ($row['name'] ?? ''))),
                'price' => (float) ($row['preis_euro'] ?? 0),
            ]
        ),
        'ram_options' => app_offers_map_rows(
            $pdo,
            'SELECT id, kapazitaet, modell, preis FROM ram_options',
            static fn(array $row): array => [
                'value' => trim((string) (($row['kapazitaet'] ?? '') . ' ' . ($row['modell'] ?? ''))),
                'price' => (float) ($row['preis'] ?? 0),
            ]
        ),
        'storage_options' => app_offers_map_rows(
            $pdo,
            'SELECT id, size, modell, price FROM storage_options',
            static fn(array $row): array => [
                'value' => trim((string) (($row['size'] ?? 0) . ' GB ' . ($row['modell'] ?? ''))),
                'price' => (float) ($row['price'] ?? 0),
            ]
        ),
        'gpus' => app_offers_map_rows(
            $pdo,
            'SELECT id, name, price FROM gpus',
            static fn(array $row): array => [
                'value' => (string) ($row['name'] ?? ''),
                'price' => (float) ($row['price'] ?? 0),
            ]
        ),
        'operating_systems' => app_offers_map_rows(
            $pdo,
            'SELECT id, name, price FROM operating_systems',
            static fn(array $row): array => [
                'value' => (string) ($row['name'] ?? ''),
                'price' => (float) ($row['price'] ?? 0),
            ]
        ),
    ];
}

function app_offers_component_entry(array $map, int $id): array
{
    if (isset($map[$id])) {
        return $map[$id];
    }

    return [
        'value' => 'Unbekannt',
        'price' => 0.0,
    ];
}

function app_offers_with_components(array $offers): array
{
    $pdo = app_offers_pdo();

    if ($pdo === null) {
        return $offers;
    }

    try {
        $maps = app_offers_component_maps($pdo);
        $profiles = app_offers_pc_profiles($pdo);

        foreach ($offers as &$offer) {
            $offerKey = (string) ($offer['offer_key'] ?? '');
            $selectedIds = is_array($profiles[$offerKey] ?? null)
                ? $profiles[$offerKey]
                : [];

            $offer['selected_ids'] = $selectedIds;

            $laptopType = app_offers_component_entry($maps['laptop_types'], (int) ($selectedIds['laptop_type_id'] ?? 0));
            $display = app_offers_component_entry($maps['display_sizes'], (int) ($selectedIds['display_id'] ?? 0));
            $cpu = app_offers_component_entry($maps['cpus'], (int) ($selectedIds['cpu_id'] ?? 0));
            $ram = app_offers_component_entry($maps['ram_options'], (int) ($selectedIds['ram_id'] ?? 0));
            $storage = app_offers_component_entry($maps['storage_options'], (int) ($selectedIds['storage_id'] ?? 0));
            $gpu = app_offers_component_entry($maps['gpus'], (int) ($selectedIds['gpu_id'] ?? 0));
            $operatingSystem = app_offers_component_entry($maps['operating_systems'], (int) ($selectedIds['os_id'] ?? 0));

            $offer['components'] = [
                ['label' => 'Laptop-Typ', 'value' => $laptopType['value'], 'price' => (float) $laptopType['price']],
                ['label' => 'Display', 'value' => $display['value'], 'price' => (float) $display['price']],
                ['label' => 'CPU', 'value' => $cpu['value'], 'price' => (float) $cpu['price']],
                ['label' => 'RAM', 'value' => $ram['value'], 'price' => (float) $ram['price']],
                ['label' => 'Speicher', 'value' => $storage['value'], 'price' => (float) $storage['price']],
                ['label' => 'GPU', 'value' => $gpu['value'], 'price' => (float) $gpu['price']],
                ['label' => 'Betriebssystem', 'value' => $operatingSystem['value'], 'price' => (float) $operatingSystem['price']],
            ];
        }

        unset($offer);
        return $offers;
    } catch (PDOException $e) {
        return $offers;
    }
}

// Laedt Angebotsdefinitionen aus PHP und reichert sie mit Komponenten aus DB an.
function app_offers_all(): array
{
    $offers = app_offers_catalog();

    try {
        return app_offers_with_components($offers);
    } catch (PDOException $e) {
        return $offers;
    }
}

// Erweitert jedes Angebot um berechnete Summen (Netto, Steuer, Brutto).
function app_offers_with_totals(array $offers): array
{
    foreach ($offers as &$offer) {
        // Falls Komponenten fehlen, wird mit leerem Array gearbeitet (defensiv).
        $components = $offer['components'] ?? [];

        // Summiert die Einzelpreise aus den Komponenten und nutzt den zentralen Preisrechner.
        $breakdown = app_calculate_price_breakdown((float) array_sum(array_column($components, 'price')));
        $offer['total_net_price'] = $breakdown['net'];
        $offer['total_tax'] = $breakdown['tax'];
        $offer['total_gross_price'] = $breakdown['gross'];
    }

    // Referenz aus foreach aufraeumen, damit spaetere Schleifen keinen Seiteneffekt haben.
    unset($offer);
    return $offers;
}

// Liefert nur die Angebote einer Kategorie (z. B. angebote, office, gaming).
function app_offers_by_category(string $category): array
{
    $filtered = array_values(array_filter(app_offers_all(), static function (array $offer) use ($category): bool {
        return ($offer['category'] ?? '') === $category;
    }));

    // Nach dem Filtern direkt die berechneten Summen anhaengen.
    return app_offers_with_totals($filtered);
}

// Sucht ein Angebot über den Offer-Key und bereitet nur die für kauf.php nötigen Felder auf.
function app_offer_checkout_by_offer_key(string $offerKey): ?array
{
    foreach (app_offers_all() as $offerData) {
        if (($offerData['offer_key'] ?? '') !== $offerKey) {
            continue;
        }

        return [
            'title' => $offerData['title'] ?? 'Angebot',
            // Fallback: Wenn keine subtitle gepflegt ist, wird die tagline als Untertitel genutzt.
            'subtitle' => ($offerData['subtitle'] ?? '') !== ''
                ? $offerData['subtitle']
                : ($offerData['tagline'] ?? ''),
            'components' => $offerData['components'] ?? [],
            'selected_ids' => is_array($offerData['selected_ids'] ?? null)
                ? $offerData['selected_ids']
                : [],
        ];
    }

    // Explizit null signalisiert: kein Angebot mit diesem Offer-Key gefunden.
    return null;
}
