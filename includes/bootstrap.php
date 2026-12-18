<?php
/**
 * Velocity Sports — bootstrap.
 * Loads config, opens the session, provides the database handle and helpers.
 */

require_once __DIR__ . '/../config.php';

if (DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED);
    ini_set('display_errors', '0');
}

date_default_timezone_set('Africa/Cairo');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

/**
 * Shared PDO connection (MySQL).
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    // Keep MySQL's NOW() in the same timezone PHP prints, so order times read correctly.
    try {
        $pdo->exec("SET time_zone = '" . date('P') . "'");
    } catch (Throwable $ignored) {
        // Shared hosts without timezone tables still accept the numeric offset; if not, server time is used.
    }
    return $pdo;
}

/* ------------------------------------------------------------------ output */

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money($amount): string
{
    return CURRENCY . number_format((float) $amount, 2);
}

/**
 * Base URL of the app, so it works at localhost/velocity-sports-backend/
 * as well as at the root of a live domain.
 */
function base_url(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $docRoot = rtrim(str_replace('\\', '/', (string) ($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
    $appRoot = str_replace('\\', '/', dirname(__DIR__));
    $base = '/';
    if ($docRoot !== '' && strpos($appRoot, $docRoot) === 0) {
        $path = substr($appRoot, strlen($docRoot));
        $base = rtrim($path, '/') . '/';
    }
    if ($base === '') {
        $base = '/';
    }
    return $base;
}

function u(string $path = ''): string
{
    return base_url() . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . (preg_match('#^https?://#i', $path) ? $path : u($path)));
    exit;
}

/* ------------------------------------------------------------------ flash */

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'][] = ['message' => $message, 'type' => $type];
}

function take_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return is_array($flashes) ? $flashes : [];
}

/* -------------------------------------------------------------------- csrf */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals((string) ($_SESSION['csrf'] ?? ''), $sent)) {
        http_response_code(419);
        exit('Your session expired. Go back, reload the page and try again.');
    }
}

/* ------------------------------------------------------------------ input */

function post_str(string $key, int $maxLen = 255): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }
    return trim(mb_substr($value, 0, $maxLen));
}

function get_str(string $key, int $maxLen = 255): string
{
    $value = $_GET[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }
    return trim(mb_substr($value, 0, $maxLen));
}

/* -------------------------------------------------------------------- cart */

/**
 * Cart shape: $_SESSION['cart'] = ['12|M' => 2, ...] (product id | size => qty)
 */
function cart_raw(): array
{
    $cart = $_SESSION['cart'] ?? [];
    return is_array($cart) ? $cart : [];
}

function cart_write(array $cart): void
{
    $_SESSION['cart'] = $cart;
}

function cart_key(int $productId, string $size): string
{
    return $productId . '|' . $size;
}

function cart_add(int $productId, string $size, int $qty = 1): bool
{
    $qty = max(1, min(20, $qty));
    $stmt = db()->prepare('SELECT * FROM products WHERE id = ? AND is_active = 1');
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    if (!$product) {
        return false;
    }
    $sizes = product_sizes($product);
    if ($sizes) {
        if ($size === '' || !in_array($size, $sizes, true)) {
            $size = $sizes[0];
        }
    } else {
        $size = 'One size';
    }
    $key = cart_key($productId, $size);
    $cart = cart_raw();
    $current = (int) ($cart[$key] ?? 0);
    $wanted = $current + $qty;
    if ((int) $product['stock'] > 0 && $wanted > (int) $product['stock']) {
        $wanted = (int) $product['stock'];
    }
    $cart[$key] = $wanted;
    cart_write($cart);
    return true;
}

function cart_remove(string $key): void
{
    $cart = cart_raw();
    unset($cart[$key]);
    cart_write($cart);
}

function cart_set_qty(string $key, int $qty): void
{
    $cart = cart_raw();
    if (!isset($cart[$key])) {
        return;
    }
    if ($qty <= 0) {
        unset($cart[$key]);
    } else {
        $cart[$key] = min(20, $qty);
    }
    cart_write($cart);
}

function cart_clear(): void
{
    unset($_SESSION['cart']);
}

function product_sizes(array $product): array
{
    $raw = trim((string) ($product['sizes'] ?? ''));
    if ($raw === '') {
        return [];
    }
    if (strcasecmp($raw, 'One size') === 0) {
        return [];
    }
    $sizes = array_values(array_filter(array_map('trim', explode(',', $raw)), 'strlen'));
    return $sizes;
}

/**
 * Cart with live product data and totals.
 */
function cart_summary(): array
{
    $cart = cart_raw();
    $items = [];
    $subtotal = 0.0;
    $count = 0;

    if ($cart) {
        $ids = [];
        foreach (array_keys($cart) as $key) {
            $ids[] = (int) explode('|', $key)[0];
        }
        $ids = array_values(array_unique(array_filter($ids)));
        if ($ids) {
            $in = implode(',', array_fill(0, count($ids), '?'));
            $stmt = db()->prepare("SELECT * FROM products WHERE id IN ($in)");
            $stmt->execute($ids);
            $products = [];
            foreach ($stmt->fetchAll() as $row) {
                $products[(int) $row['id']] = $row;
            }
            foreach ($cart as $key => $qty) {
                [$pid, $size] = array_pad(explode('|', (string) $key, 2), 2, '');
                $pid = (int) $pid;
                if (!isset($products[$pid])) {
                    continue;
                }
                $product = $products[$pid];
                $qty = max(1, (int) $qty);
                $line = (float) $product['price'] * $qty;
                $subtotal += $line;
                $count += $qty;
                $items[] = [
                    'key'      => $key,
                    'product'  => $product,
                    'size'     => $size,
                    'qty'      => $qty,
                    'line'     => $line,
                ];
            }
        }
    }

    $shipping = 0.0;
    if ($count > 0 && $subtotal < (float) FREE_SHIP_OVER) {
        $shipping = (float) SHIPPING_FEE;
    }

    return [
        'items'    => $items,
        'count'    => $count,
        'subtotal' => $subtotal,
        'shipping' => $shipping,
        'total'    => $subtotal + $shipping,
    ];
}

function cart_count(): int
{
    $count = 0;
    foreach (cart_raw() as $qty) {
        $count += (int) $qty;
    }
    return $count;
}

/* ------------------------------------------------------------------ orders */

function order_reference(): string
{
    return 'VS-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

/**
 * Writes the order and its items in one transaction and lowers stock.
 * Returns ['id' => int, 'reference' => string, 'token' => string].
 */
function create_order(array $customer): array
{
    $summary = cart_summary();
    if (!$summary['items']) {
        throw new RuntimeException('Your bag is empty.');
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $reference = order_reference();
        $token = bin2hex(random_bytes(16));
        $stmt = $pdo->prepare(
            'INSERT INTO orders (reference, customer_name, customer_email, customer_phone, address, city, notes,
                                 subtotal, shipping, total, status, access_token, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())'
        );
        $stmt->execute([
            $reference,
            $customer['name'],
            $customer['email'],
            $customer['phone'],
            $customer['address'],
            $customer['city'],
            $customer['notes'],
            $summary['subtotal'],
            $summary['shipping'],
            $summary['total'],
            'pending',
            $token,
        ]);
        $orderId = (int) $pdo->lastInsertId();

        $itemStmt = $pdo->prepare(
            'INSERT INTO order_items (order_id, product_id, product_name, size, unit_price, quantity, line_total)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stockStmt = $pdo->prepare('UPDATE products SET stock = GREATEST(stock - ?, 0) WHERE id = ?');

        foreach ($summary['items'] as $item) {
            $product = $item['product'];
            $itemStmt->execute([
                $orderId,
                (int) $product['id'],
                $product['name'],
                $item['size'],
                $product['price'],
                $item['qty'],
                $item['line'],
            ]);
            $stockStmt->execute([$item['qty'], (int) $product['id']]);
        }

        $pdo->commit();
        return ['id' => $orderId, 'reference' => $reference, 'token' => $token];
    } catch (Throwable $error) {
        $pdo->rollBack();
        throw $error;
    }
}

function find_order(string $reference, string $token): ?array
{
    $stmt = db()->prepare('SELECT * FROM orders WHERE reference = ? AND access_token = ?');
    $stmt->execute([$reference, $token]);
    $order = $stmt->fetch();
    if (!$order) {
        return null;
    }
    $items = db()->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
    $items->execute([(int) $order['id']]);
    $order['items'] = $items->fetchAll();
    return $order;
}

/* ------------------------------------------------------------------- misc */

function order_statuses(): array
{
    return ['pending', 'paid', 'shipped', 'cancelled'];
}
