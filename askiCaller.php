<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');

// Falls dein Frontend auf einem anderen Port/Host läuft, ggf. anpassen:
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

const ASKI_BASE_URL = 'http://aski.intern/read.json';
const ASKI_TIMEOUT_SEC = 5;

// Vorzeichen-Konfiguration (ggf. nach Rücksprache mit Inbetriebnehmer anpassen):
// Wenn Netzübergabe ID 256 SubID 10 bei Bezug positiv ist -> 1.0, bei umgekehrtem Vorzeichen -> -1.0
const SIGN_GRID_POWER = 1.0;

// Batterie-Leistung (ID 337 SubID 18 bzw. GetActValues ID 261/337):
// Hier als "positiv = Laden, negativ = Entladen" normiert (oder auf 1.0 lassen und im Frontend/Formel nutzen)
const SIGN_BATTERY_POWER = 1.0;

/**
 * Ruft einen ASKI-Endpunkt ab, bereinigt ungültige/Windows-1252-Umlaute und dekodiert JSON.
 */
function fetchAskiJson(string $query): array
{
    $url = ASKI_BASE_URL . '?' . $query;

    $context = stream_context_create([
        'http' => [
            'method'  => 'GET',
            'timeout' => ASKI_TIMEOUT_SEC,
            'header'  => "Accept: application/json\r\nConnection: close\r\n",
        ],
    ]);

    $raw = @file_get_contents($url, false, $context);
    if ($raw === false || $raw === '') {
        throw new RuntimeException("ASKI-Anfrage fehlgeschlagen: {$query}");
    }

    // ASKI liefert teils Windows-1252/Latin-1-Umlaute in Strings (z. B. Netzübergabe Zähler)
    if (!mb_check_encoding($raw, 'UTF-8')) {
        $raw = mb_convert_encoding($raw, 'UTF-8', 'Windows-1252');
    }

    // JSON dekodieren (mit INVALID_UTF8_SUBSTITUTE als Fallback)
    $data = json_decode($raw, true, 512, JSON_INVALID_UTF8_SUBSTITUTE);
    if (!is_array($data)) {
        throw new RuntimeException("Ungültiges JSON von ASKI erhalten ({$query})");
    }

    return $data;
}

/**
 * Hilfsfunktion zum sicheren Auslesen eines Float-Wertes aus GetBusValues[id][subId]['Value'].
 */
function busFloat(array $bus, string $id, string $subId, float $default = 0.0): float
{
    $val = $bus[$id][$subId]['Value'] ?? null;
    if ($val === null || $val === '' || !is_numeric((string)$val)) {
        return $default;
    }
    return (float)$val;
}

/**
 * Hilfsfunktion zum sicheren Auslesen eines String-Wertes aus GetBusValues[id][subId]['Value'].
 */
function busString(array $bus, string $id, string $subId, string $default = ''): string
{
    $val = $bus[$id][$subId]['Value'] ?? null;
    return $val === null ? $default : (string)$val;
}

/**
 * Hilfsfunktion zum sicheren Auslesen eines Float-Wertes aus GetActValues nach ID.
 */
function actFloatById(array $act, string $targetId, float $default = 0.0): float
{
    foreach ($act as $key => $entry) {
        if (!is_array($entry)) {
            continue;
        }
        if ((string)($entry['ID'] ?? '') === $targetId) {
            $val = $entry['Value'] ?? null;
            if ($val !== null && is_numeric((string)$val)) {
                return (float)$val;
            }
        }
    }
    return $default;
}

try {
    $bus = fetchAskiJson('GetBusValues=0');
    $act = fetchAskiJson('GetActValues=0');

    // 1. Netzübergabe (ID 256: Gavazzi EM330)
    // SubID 10 = P (kW), SubID 28 = Egy[P+] (kWh), SubID 30 = Egy[P-] (kWh)
    $gridPowerRaw = busFloat($bus, '256', '10', actFloatById($act, '256', 0.0));
    $gridPowerKw  = $gridPowerRaw * SIGN_GRID_POWER;
    $gridImportKw = max(0.0, $gridPowerKw);
    $gridExportKw = max(0.0, -$gridPowerKw);

    $gridImportKwh = busFloat($bus, '256', '28');
    $gridExportKwh = busFloat($bus, '256', '30');

    // 2. PV-Produktion
    // ID 257 ("Summe PV") in GetActValues bzw. Summe aus ID 258-260 (SolarEdge 1-3) + ID 264 (WHES PV)
    $se1Kw  = busFloat($bus, '258', '10');
    $se2Kw  = busFloat($bus, '259', '10');
    $se3Kw  = busFloat($bus, '260', '10');
    $whesPv = busFloat($bus, '264', '10');

    $pvSumAct = actFloatById($act, '257', -999999.0);
    $pvPowerKw = ($pvSumAct > -999998.0)
        ? $pvSumAct
        : ($se1Kw + $se2Kw + $se3Kw + $whesPv);

    $pvEnergyKwh =
        busFloat($bus, '258', '28') +
        busFloat($bus, '259', '28') +
        busFloat($bus, '260', '28') +
        busFloat($bus, '264', '28');

    // 3. Batteriespeicher (ID 337 = Whes Speicher Lesen, verknüpft mit ID 261)
    // SubID 18 = P (kW), SubID 20 = SOC (%), SubID 5 = Zst+ (kWh), SubID 10 = Zst- (kWh)
    $battPowerAct = actFloatById($act, '261', busFloat($bus, '337', '18'));
    $battPowerKw  = $battPowerAct * SIGN_BATTERY_POWER;
    $battSocPct   = busFloat($bus, '337', '20');

    // 4. Wallboxen (ID 338 = Keba P40 1, ID 339 = Keba P40 2)
    $wb1 = [
        'id'           => 338,
        'name'         => (string)($bus['338']['Name'] ?? 'Keba P40 1'),
        'status'       => busString($bus, '338', '0'),
        'power_kw'     => busFloat($bus, '338', '18'),
        'session_kwh'  => busFloat($bus, '338', '4'),  // Zst-Act
        'total_kwh'    => busFloat($bus, '338', '5'),  // Zst+
        'max_current_a'=> busFloat($bus, '338', '2'),  // I-User
    ];

    $wb2 = [
        'id'           => 339,
        'name'         => (string)($bus['339']['Name'] ?? 'Keba P40 2'),
        'status'       => busString($bus, '339', '0'),
        'power_kw'     => busFloat($bus, '339', '18'),
        'session_kwh'  => busFloat($bus, '339', '4'),
        'total_kwh'    => busFloat($bus, '339', '5'),
        'max_current_a'=> busFloat($bus, '339', '2'),
    ];

    $wallboxesTotalKw = $wb1['power_kw'] + $wb2['power_kw'];

    // 5. Interner Verbrauch (Bilanz-Beispiel, Vorzeichen bei Bedarf anpassen):
    // Wenn Netzbezug > 0, PV >= 0, Wallboxen >= 0 und Batterie-Entladung < 0 (liefert Leistung ins Netz):
    // Gesamtverbrauch inkl. Wallboxen = Netzbezug + PV - Batterie_Ladung (bzw. + Batterie_Entladung)
    $internalConsumptionTotalKw = max(0.0, $gridPowerKw + $pvPowerKw - $battPowerKw);
    $internalConsumptionNoWbKw    = max(0.0, $internalConsumptionTotalKw - $wallboxesTotalKw);

    $response = [
        'ok'        => true,
        'timestamp' => date(DATE_ATOM),
        'grid' => [
            'power_kw'      => round($gridPowerKw, 3),
            'import_kw'     => round($gridImportKw, 3),
            'export_kw'     => round($gridExportKw, 3),
            'import_kwh'    => round($gridImportKwh, 3),
            'export_kwh'    => round($gridExportKwh, 3),
            'setpoint_kw'   => round(actFloatById($act, '41', 0.0), 3),
        ],
        'pv' => [
            'power_kw'      => round($pvPowerKw, 3),
            'energy_kwh'    => round($pvEnergyKwh, 3),
            'sources_kw'    => [
                'solaredge_1' => round($se1Kw, 3),
                'solaredge_2' => round($se2Kw, 3),
                'solaredge_3' => round($se3Kw, 3),
                'whes_pv'     => round($whesPv, 3),
            ],
        ],
        'battery' => [
            'power_kw'      => round($battPowerKw, 3),
            'soc_percent'   => round($battSocPct, 1),
            'energy_in_kwh' => round(busFloat($bus, '337', '5'), 3),   // Zst+
            'energy_out_kwh'=> round(busFloat($bus, '337', '10'), 3),  // Zst-
        ],
        'wallboxes' => [
            'total_power_kw' => round($wallboxesTotalKw, 3),
            'items'          => [$wb1, $wb2],
        ],
        'consumption' => [
            'total_kw'             => round($internalConsumptionTotalKw, 3),
            'without_wallboxes_kw' => round($internalConsumptionNoWbKw, 3),
        ],
    ];

    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(502);
    echo json_encode([
        'ok'        => false,
        'timestamp' => date(DATE_ATOM),
        'error'     => $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
}