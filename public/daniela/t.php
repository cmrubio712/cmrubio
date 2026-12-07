<?php
// Private counter for /daniela.
//   POST t.php?e=<event>[&i=<photo number>]  -> adds one to that event
//   GET  t.php?k=<key>                         -> the counts, as JSON
//   GET  t.php?k=<key>&reset=1                 -> clears the counts
// Only a SHA-256 hash of the key is stored here; the key itself is not in the repo.
// Counts live in _c.php next to this file. That file begins with a PHP
// exit statement ($guard below), so fetching it over HTTP shows nothing.

const KEY_HASH = '752205be85f9b8bf1b41f65452756fa70a131594a7fd3306df6baa778b0efb29';
const EVENTS = ['visita', 'carta', 'momento', 'razon', 'poema'];
const MAX_FOTO = 50;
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $e = $_GET['e'] ?? '';
    if (!in_array($e, EVENTS, true)) { http_response_code(204); exit; }

    $lock = fopen($file . '.lock', 'c');
    flock($lock, LOCK_EX);
    $d = load($file, $guard);
    $now = gmdate('c');
    $d['totales'][$e] = ($d['totales'][$e] ?? 0) + 1;
    $d['ultima_vez'][$e] = $now;
    $d['primera_visita'] = $d['primera_visita'] ?? $now;
    $i = (int) ($_GET['i'] ?? 0);
    if ($e === 'momento' && $i >= 1 && $i <= MAX_FOTO) {
        $d['por_foto'][(string) $i] = ($d['por_foto'][(string) $i] ?? 0) + 1;
        ksort($d['por_foto'], SORT_NUMERIC);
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
function pretty($iso) {
    try {
        $t = new DateTime($iso);
        $t->setTimezone(new DateTimeZone(SHOW_TZ));
        return $t->format('M j, Y, g:i A T');
    } catch (Exception $e) {
        return $iso;
    }
}

$d = load($file, $guard);
if (isset($d['primera_visita'])) $d['primera_visita'] = pretty($d['primera_visita']);
foreach ($d['ultima_vez'] ?? [] as $k => $v) $d['ultima_vez'][$k] = pretty($v);

header('Content-Type: application/json; charset=utf-8');
echo json_encode($d ?: new stdClass(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
