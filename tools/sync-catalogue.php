<?php
/**
 * Velocity Sports - one-shot catalogue sync.
 * Pulls the new product photos from the public storefront copy, refreshes the two
 * changed source files, sets ASSET_VERSION and loads sql/seed.sql.
 * Delete after use: ?key=...&cleanup=1
 */
require_once __DIR__ . '/includes/bootstrap.php';
if (!hash_equals(SETUP_KEY, (string) ($_GET['key'] ?? ''))) { http_response_code(403); exit('Setup key required.'); }
header('Content-Type: text/plain; charset=utf-8');
if (isset($_GET['cleanup'])) { exit(@unlink(__FILE__) ? "sync script deleted\n" : "could not delete\n"); }

function fetch_url(string $url) {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER=>true, CURLOPT_FOLLOWLOCATION=>true, CURLOPT_TIMEOUT=>30, CURLOPT_SSL_VERIFYPEER=>true]);
        $data = curl_exec($ch); curl_close($ch);
        if ($data !== false) { return $data; }
    }
    return @file_get_contents($url);
}

$keys = ['adidas-runner','nike-runner','adidas-gazelle','nike-dunk-low','nike-dunk-high','nike-air-max','air-jordan-1','tee-essential','tee-studio','tee-shadow','tee-fresh'];
$base = 'https://somvv3a.github.io/velocity-sports/assets/products/';
$ok = 0; $fail = [];
foreach ($keys as $k) {
    foreach (['900','450'] as $sz) {
        $data = fetch_url($base . $k . '-' . $sz . '.webp?v=' . time());
        if ($data === false || strlen($data) < 500) { $fail[] = $k . '-' . $sz; continue; }
        $path = __DIR__ . '/assets/products/' . $k . '-' . $sz . '.webp';
        if (@file_put_contents($path, $data) === false) { $fail[] = $k . '-' . $sz . ' (write)'; } else { $ok++; }
    }
}
echo "photos written: $ok / 22\n";
if ($fail) { echo "failed: " . implode(', ', $fail) . "\n"; }

$raw = 'https://raw.githubusercontent.com/somvv3a/velocity-sports-fullstack/main/';
foreach (['includes/product-art.php', 'sql/seed.sql'] as $rel) {
    $data = fetch_url($raw . $rel);
    if ($data === false || strlen($data) < 500) { echo "could not fetch $rel\n"; continue; }
    @mkdir(dirname(__DIR__ . '/' . $rel), 0755, true);
    file_put_contents(__DIR__ . '/' . $rel, $data);
    echo "wrote $rel (" . strlen($data) . " bytes)\n";
}

$cfg = @file_get_contents(__DIR__ . '/config.php');
if ($cfg !== false) {
    $new = preg_replace("/define\('ASSET_VERSION', '\d+'\);/", "define('ASSET_VERSION', '7');", $cfg);
    if ($new !== false && $new !== $cfg) { file_put_contents(__DIR__ . '/config.php', $new); echo "ASSET_VERSION set to 7\n"; }
}

$sql = @file_get_contents(__DIR__ . '/sql/seed.sql');
$lines = [];
foreach (preg_split('/\R/', (string) $sql) as $line) { if (preg_match('/^\s*--/', $line)) { continue; } $lines[] = $line; }
$ran = 0;
try {
    foreach (preg_split('/;\s*(?:\R|$)/', implode("\n", $lines)) as $statement) {
        $statement = trim($statement);
        if ($statement === '') { continue; }
        db()->exec($statement); $ran++;
    }
} catch (Throwable $e) { exit("SQL error after $ran: " . $e->getMessage() . "\n"); }
echo "sql statements run: $ran\n";
echo "products in database: " . db()->query('SELECT COUNT(*) FROM products')->fetchColumn() . "\n";
foreach (db()->query('SELECT c.name, COUNT(p.id) n FROM categories c LEFT JOIN products p ON p.category_id=c.id AND p.is_active=1 GROUP BY c.id ORDER BY c.sort_order') as $c) {
    echo "  {$c['name']}: {$c['n']}\n";
}
$missing = [];
foreach (db()->query('SELECT image FROM products') as $row) {
    if (!is_file(__DIR__ . '/assets/products/' . $row['image'] . '-900.webp')) { $missing[] = $row['image']; }
}
echo "missing photos: " . ($missing ? implode(', ', $missing) : 'none') . "\n";
echo "DONE\n";
