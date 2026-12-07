<?php
// Private counter for /daniela.
//   POST t.php?e=<event>&v=<visit id>[&i=<number>][&d=<device id>]  -> records an event
//   GET  t.php?k=<key>                                              -> the stats, as JSON
//   GET  t.php?k=<key>&reset=1                                      -> clears the stats
// Only a SHA-256 hash of the key is stored here; the key itself is not in the repo.
// Stats live in _c.php next to this file. That file begins with a PHP exit
// statement ($guard below), so fetching it over HTTP shows nothing.
//
// Events: visita (page load), carta (letter opened), momento (photo i shown),
// razon (reason #i drawn), final (scrolled to the finale), poema (poem opened),
// salida (page hidden or closed; only marks the visit's last activity).

const KEY_HASH = '752205be85f9b8bf1b41f65452756fa70a131594a7fd3306df6baa778b0efb29';
const EVENTS = ['visita', 'carta', 'momento', 'razon', 'final', 'poema', 'salida'];
const MAX_NUM = 500;       // upper bound for photo / reason numbers
const MAX_VISITAS = 500;   // oldest visits are dropped past this
const SHOW_TZ = 'America/Denver'; // times are stored in UTC and shown in Mountain Time

$file = __DIR__ . '/_c.php';
$guard = "<?php exit; ?>\n";

header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

function load($file, $guard) {
    $raw = @file_get_contents($file);
    if ($raw === false) return [];
    $data = json_decode(substr($raw, strlen($guard)), true);
    return is_array($data) ? $data : [];
}

function save($file, $guard, $data) {
    file_put_contents($file, $guard . json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

function client_ip() {
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $h) {
        if (empty($_SERVER[$h])) continue;
        $ip = trim(explode(',', $_SERVER[$h])[0]);
        if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
    }
    return '';
}

function http_json($url) {
    if (function_exists('curl_init')) {
        $c = curl_init($url);
        curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 3, CURLOPT_CONNECTTIMEOUT => 2]);
        $body = curl_exec($c);
        curl_close($c);
    } else {
        $body = @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 3]]));
    }
    $j = is_string($body) ? json_decode($body, true) : null;
    return is_array($j) ? $j : null;
}

// Approximate city for an IP, e.g. "Bucaramanga, Santander, Colombia".
function city_for($ip) {
    if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) return 'desconocida (IP privada)';
    $j = http_json('https://ipwho.is/' . rawurlencode($ip) . '?fields=success,city,region,country');
    if ($j && !empty($j['success'])) {
        return implode(', ', array_filter([$j['city'] ?? '', $j['region'] ?? '', $j['country'] ?? '']));
    }
    $j = http_json('http://ip-api.com/json/' . rawurlencode($ip) . '?fields=status,city,regionName,country');
    if ($j && ($j['status'] ?? '') === 'success') {
        return implode(', ', array_filter([$j['city'] ?? '', $j['regionName'] ?? '', $j['country'] ?? '']));
    }
    return 'desconocida';
}

// Short device label from the User-Agent, e.g. "iPhone · iOS 18.1 · Safari".
function device_label($ua) {
    $os = 'otro';
    if (preg_match('/iPhone OS (\d+)[_.](\d+)/', $ua, $m)) $os = "iPhone · iOS $m[1].$m[2]";
    elseif (preg_match('/iPad.*OS (\d+)[_.](\d+)/', $ua, $m)) $os = "iPad · iPadOS $m[1].$m[2]";
    elseif (preg_match('/Android (\d+(\.\d+)?)/', $ua, $m)) $os = "Android $m[1]";
    elseif ((strpos($ua, 'Macintosh') !== false)) $os = 'Mac';
    elseif ((strpos($ua, 'Windows') !== false)) $os = 'Windows';
    elseif ((strpos($ua, 'Linux') !== false)) $os = 'Linux';

    $app = 'navegador';
    foreach ([
        'Instagram' => 'Instagram', 'FBAN' => 'Facebook', 'FBAV' => 'Facebook', 'WhatsApp' => 'WhatsApp',
        'Messenger' => 'Messenger', 'Line/' => 'LINE', 'CriOS' => 'Chrome', 'FxiOS' => 'Firefox',
        'EdgiOS' => 'Edge', 'EdgA' => 'Edge', 'Edg/' => 'Edge', 'SamsungBrowser' => 'Samsung Internet',
        'Chrome/' => 'Chrome', 'Firefox/' => 'Firefox', 'Safari/' => 'Safari',
    ] as $needle => $name) {
        if ((strpos($ua, $needle) !== false)) { $app = $name; break; }
    }
    return "$os · $app";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $e = $_GET['e'] ?? '';
    if (!in_array($e, EVENTS, true)) { http_response_code(204); exit; }
    $v = (string) ($_GET['v'] ?? '');
    if (!preg_match('/^[a-z0-9]{6,16}$/', $v)) $v = '';
    $i = (int) ($_GET['i'] ?? 0);
    if ($i < 1 || $i > MAX_NUM) $i = 0;
    $dev = (string) ($_GET['d'] ?? '');
    if (!preg_match('/^[a-z0-9]{6,16}$/', $dev)) $dev = '';

    // Slow lookups happen before taking the lock, once per visit.
    $ip = $geo = $label = null;
    if ($e === 'visita') {
        $ip = client_ip();
        $geo = city_for($ip);
        $label = device_label((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
    }

    $lock = fopen($file . '.lock', 'c');
    flock($lock, LOCK_EX);
    $d = load($file, $guard);
    $now = gmdate('c');

    if ($e !== 'salida') {
        $d['totales'][$e] = ($d['totales'][$e] ?? 0) + 1;
        $d['ultima_vez'][$e] = $now;
        $d['primera_visita'] = $d['primera_visita'] ?? $now;
    }
    if ($e === 'momento' && $i) {
        $d['por_foto'][(string) $i] = ($d['por_foto'][(string) $i] ?? 0) + 1;
        ksort($d['por_foto'], SORT_NUMERIC);
    }

    if ($v) {
        if (!isset($d['visitas'][$v])) {
            $d['visitas'][$v] = [
                'hora' => $now, 'ultima_actividad' => $now,
                'momentos' => 0, 'razones' => 0, 'razones_vistas' => [],
                'abrio_carta' => false, 'llego_al_final' => false, 'abrio_poema' => false,
            ];
            if (count($d['visitas']) > MAX_VISITAS) array_shift($d['visitas']);
        }
        $rec = &$d['visitas'][$v];
        $rec['ultima_actividad'] = $now;
        if ($e === 'visita') {
            $rec['ip'] = $ip;
            $rec['ubicacion'] = $geo;
            $rec['dispositivo'] = $label;
            if ($dev) {
                if (!isset($d['equipos'][$dev])) {
                    $d['equipos'][$dev] = ['num' => count($d['equipos'] ?? []) + 1, 'visitas' => 0];
                }
                $d['equipos'][$dev]['visitas']++;
                $rec['equipo_num'] = $d['equipos'][$dev]['num'];
                $rec['equipo_visita'] = $d['equipos'][$dev]['visitas'];
            }
        }
        if ($e === 'momento') $rec['momentos']++;
        if ($e === 'razon') {
            $rec['razones']++;
            if ($i) $rec['razones_vistas'][] = $i;
        }
        if ($e === 'carta') $rec['abrio_carta'] = true;
        if ($e === 'final') $rec['llego_al_final'] = true;
        if ($e === 'poema') $rec['abrio_poema'] = true;
        unset($rec);
    }

    save($file, $guard, $d);
    flock($lock, LOCK_UN);
    http_response_code(204);
    exit;
}

if (!hash_equals(KEY_HASH, hash('sha256', (string) ($_GET['k'] ?? '')))) {
    http_response_code(404);
    exit;
}

if (isset($_GET['reset'])) {
    save($file, $guard, []);
}

// "2026-12-07T18:27:24+00:00" -> "Dec 7, 2026, 11:27 AM MST"
function pretty($iso, $format = 'M j, Y, g:i A T') {
    try {
        $t = new DateTime($iso);
        $t->setTimezone(new DateTimeZone(SHOW_TZ));
        return $t->format($format);
    } catch (Exception $e) {
        return $iso;
    }
}

function duration($from, $to) {
    $s = max(0, strtotime($to) - strtotime($from));
    if ($s < 60) return 'menos de 1 min';
    $m = intdiv($s, 60);
    return $m < 60 ? "$m min" : intdiv($m, 60) . ' h ' . ($m % 60) . ' min';
}

$d = load($file, $guard);
if (isset($d['primera_visita'])) $d['primera_visita'] = pretty($d['primera_visita']);
foreach ($d['ultima_vez'] ?? [] as $k => $v) $d['ultima_vez'][$k] = pretty($v);
unset($d['equipos']);

if (isset($d['visitas'])) {
    // Visits as a list, oldest first, in a readable shape.
    $list = array_values($d['visitas']);
    usort($list, fn($a, $b) => strcmp($a['hora'], $b['hora']));
    $out = [];
    foreach ($list as $r) {
        $last = $r['ultima_actividad'] ?? $r['hora'];
        $equipo = null;
        if (isset($r['equipo_num'])) {
            $equipo = "#{$r['equipo_num']}, " . (($r['equipo_visita'] ?? 1) === 1
                ? 'primera vez'
                : "ya había entrado (visita {$r['equipo_visita']} desde este equipo)");
        }
        $out[] = array_filter([
            'hora' => pretty($r['hora']),
            'hasta' => pretty($last, 'g:i A T'),
            'duracion' => duration($r['hora'], $last),
            'dispositivo' => $r['dispositivo'] ?? null,
            'equipo' => $equipo,
            'ubicacion' => $r['ubicacion'] ?? null,
            'ip' => $r['ip'] ?? null,
            'momentos' => $r['momentos'] ?? 0,
            'razones' => $r['razones'] ?? 0,
            'razones_vistas' => $r['razones_vistas'] ?? [],
            'abrio_carta' => $r['abrio_carta'] ?? false,
            'llego_al_final' => $r['llego_al_final'] ?? false,
            'abrio_poema' => $r['abrio_poema'] ?? false,
        ], fn($x) => $x !== null);
    }
    unset($d['visitas']);
    $d['visitas'] = $out;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode($d ?: new stdClass(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
