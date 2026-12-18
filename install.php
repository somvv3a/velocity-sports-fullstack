<?php
/**
 * Velocity Sports — one-click installer.
 *
 * 1. Writes config.local.php with your database details and your admin login.
 * 2. Creates the tables (sql/schema.sql).
 * 3. Loads the demo products (sql/seed.sql).
 * 4. Creates the admin account with the email and password you enter here.
 *
 * Open it once, then delete this file.
 */

require_once __DIR__ . '/includes/bootstrap.php';

$key = (string) ($_GET['key'] ?? $_POST['key'] ?? '');
if (!hash_equals(SETUP_KEY, $key)) {
    http_response_code(403);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><meta charset="utf-8"><title>Setup key required</title>'
       . '<div style="font-family:system-ui;max-width:640px;margin:80px auto;line-height:1.6">'
       . '<h1>Setup key required</h1>'
       . '<p>Open this page as <code>install.php?key=YOUR-SETUP-KEY</code>. The key is the '
       . '<code>SETUP_KEY</code> value in <code>config.php</code> (default <code>velocity-setup</code>).</p></div>';
    exit;
}

$configFile = __DIR__ . '/config.local.php';
$configured = is_file($configFile);
$messages = [];
$errors = [];

/** Run every statement in a .sql file. */
function run_sql_file(string $path): int
{
    $sql = file_get_contents($path);
    if ($sql === false) {
        throw new RuntimeException('Cannot read ' . basename($path));
    }
    $lines = [];
    foreach (preg_split('/\R/', $sql) as $line) {
        if (preg_match('/^\s*--/', $line)) {
            continue;
        }
        $lines[] = $line;
    }
    $statements = preg_split('/;\s*(?:\R|$)/', implode("\n", $lines));
    $count = 0;
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if ($statement === '') {
            continue;
        }
        db()->exec($statement);
        $count++;
    }
    return $count;
}

$step = $_POST['step'] ?? '';

if ($step === 'database') {
    // Write config.local.php from the submitted database details, then test it.
    $host = trim((string) ($_POST['db_host'] ?? 'localhost'));
    $port = trim((string) ($_POST['db_port'] ?? '3306'));
    $name = trim((string) ($_POST['db_name'] ?? ''));
    $user = trim((string) ($_POST['db_user'] ?? ''));
    $pass = (string) ($_POST['db_pass'] ?? '');

    $adminName  = trim((string) ($_POST['admin_name'] ?? ''));
    $adminEmail = trim((string) ($_POST['admin_email'] ?? ''));
    $adminPass  = (string) ($_POST['admin_pass'] ?? '');
    $adminPass2 = (string) ($_POST['admin_pass2'] ?? '');

    if ($host === '' || $name === '' || $user === '') {
        $errors[] = 'Host, database name and user are required.';
    }
    if ($adminName === '') {
        $errors[] = 'Enter your name for the admin account.';
    }
    if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid admin email address.';
    }
    if (strlen($adminPass) < 8) {
        $errors[] = 'Choose an admin password of at least 8 characters.';
    } elseif ($adminPass !== $adminPass2) {
        $errors[] = 'The two admin passwords do not match.';
    }

    if (!$errors) {
        try {
            $test = new PDO(
                sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name),
                $user,
                $pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            $php = "<?php\n// Written by install.php. Edit the values if your database moves.\n"
                 . "// This file holds real secrets: it is listed in .gitignore, so do not commit it.\n"
                 . "define('DB_HOST', " . var_export($host, true) . ");\n"
                 . "define('DB_PORT', " . var_export($port, true) . ");\n"
                 . "define('DB_NAME', " . var_export($name, true) . ");\n"
                 . "define('DB_USER', " . var_export($user, true) . ");\n"
                 . "define('DB_PASS', " . var_export($pass, true) . ");\n"
                 . "\n// Admin login you chose in step 2.\n"
                 . "define('ADMIN_NAME', " . var_export($adminName, true) . ");\n"
                 . "define('ADMIN_EMAIL', " . var_export($adminEmail, true) . ");\n"
                 . "define('ADMIN_PASSWORD', " . var_export($adminPass, true) . ");\n";
            if (@file_put_contents($configFile, $php) === false) {
                $errors[] = 'Connected to the database, but could not write config.local.php. Create it by hand with your database details.';
            } else {
                header('Location: install.php?key=' . urlencode(SETUP_KEY) . '&step=run');
                exit;
            }
        } catch (PDOException $error) {
            $errors[] = 'Could not connect with those details: ' . $error->getMessage();
        }
    }
}

if ($step === 'run' && $configured) {
    if (ADMIN_PASSWORD === '') {
        $errors[] = 'No admin password is set. Run the installer again and choose one, or add ADMIN_PASSWORD to config.local.php.';
    } else {
        try {
            $tables = run_sql_file(__DIR__ . '/sql/schema.sql');
            $seeded = run_sql_file(__DIR__ . '/sql/seed.sql');

            $hash = password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT);
            $stmt = db()->prepare(
                'INSERT INTO admins (name, email, password_hash) VALUES (?, ?, ?)
                 ON DUPLICATE KEY UPDATE name = VALUES(name), password_hash = VALUES(password_hash)'
            );
            $stmt->execute([ADMIN_NAME, ADMIN_EMAIL, $hash]);

            $products = (int) db()->query('SELECT COUNT(*) FROM products')->fetchColumn();
            $categories = (int) db()->query('SELECT COUNT(*) FROM categories')->fetchColumn();

            $messages[] = "Schema statements run: {$tables}.";
            $messages[] = "Seed statements run: {$seeded}.";
            $messages[] = "Categories in the database: {$categories}. Products: {$products}.";
            $messages[] = 'Admin account ready: ' . ADMIN_EMAIL;
        } catch (Throwable $error) {
            $errors[] = 'Install failed: ' . $error->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Install · Velocity Sports</title>
<style>
  body{font-family:system-ui,-apple-system,"Segoe UI",Arial,sans-serif;background:#f4f2ec;color:#0e1116;margin:0;padding:40px 16px;line-height:1.6}
  .wrap{max-width:720px;margin:0 auto;background:#fff;border-radius:16px;padding:32px;box-shadow:0 10px 30px rgba(14,17,22,.08)}
  h1{margin:0 0 8px;font-size:28px;letter-spacing:-.02em}
  h2{font-size:18px;margin:28px 0 8px}
  p,li{font-size:15px}
  code{background:#f4f2ec;padding:1px 5px;border-radius:4px;font-size:13px}
  label{display:block;font-weight:600;font-size:14px;margin:14px 0 4px}
  input{width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #e3e2dc;border-radius:10px;font-size:15px}
  button{margin-top:20px;background:#0e1116;color:#fff;border:0;border-radius:999px;padding:12px 22px;font-size:15px;font-weight:600;cursor:pointer}
  .ok{background:#eef7e9;border:1px solid #cfe6c2;border-radius:12px;padding:14px 16px;margin:16px 0}
  .bad{background:#fdecea;border:1px solid #f6c9c3;border-radius:12px;padding:14px 16px;margin:16px 0}
  .muted{color:#6b7280;font-size:14px}
  .row{display:flex;gap:12px;flex-wrap:wrap}
  .row>div{flex:1 1 220px}
</style>
</head>
<body>
<div class="wrap">
  <h1>Velocity Sports — installer</h1>
  <p class="muted">Creates the tables, loads the eight demo products and sets up the admin account.</p>

  <?php foreach ($errors as $error): ?><div class="bad"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endforeach; ?>
  <?php foreach ($messages as $message): ?><div class="ok"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div><?php endforeach; ?>

  <?php if ($messages): ?>
    <h2>Next</h2>
    <ul>
      <li>Storefront: <a href="index.php">index.php</a></li>
      <li>Admin panel: <a href="admin/login.php">admin/login.php</a> — <?= htmlspecialchars(ADMIN_EMAIL, ENT_QUOTES, 'UTF-8') ?> and the password you chose in step 2</li>
      <li><strong>Delete install.php now.</strong> Anyone who opens it could re-run the installer.</li>
    </ul>
  <?php elseif (!$configured): ?>
    <h2>1. Database details</h2>
    <p class="muted">On XAMPP these are usually host <code>localhost</code>, user <code>root</code>, empty password — but create the database first in phpMyAdmin (name it <code>velocity_sports</code>). On a live host, use the database details from your control panel.</p>
    <form method="post" action="install.php?key=<?= htmlspecialchars(urlencode(SETUP_KEY), ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="step" value="database">
      <input type="hidden" name="key" value="<?= htmlspecialchars(SETUP_KEY, ENT_QUOTES, 'UTF-8') ?>">
      <div class="row">
        <div><label for="db_host">Database host</label><input id="db_host" name="db_host" value="localhost" required></div>
        <div><label for="db_port">Port</label><input id="db_port" name="db_port" value="3306"></div>
      </div>
      <label for="db_name">Database name</label><input id="db_name" name="db_name" value="velocity_sports" required>
      <div class="row">
        <div><label for="db_user">Database user</label><input id="db_user" name="db_user" value="root" required></div>
        <div><label for="db_pass">Database password</label><input id="db_pass" name="db_pass" type="password" value=""></div>
      </div>

      <h2>2. Your admin login</h2>
      <p class="muted">This becomes the account you sign in to <code>/admin/</code> with. install.php saves it in <code>config.local.php</code> and hashes it into the database. Pick your own password here: nothing is pre-filled.</p>
      <label for="admin_name">Your name</label><input id="admin_name" name="admin_name" value="Store owner" required>
      <label for="admin_email">Admin email (your login)</label><input id="admin_email" name="admin_email" type="email" value="admin@velocitysports.local" required>
      <div class="row">
        <div><label for="admin_pass">Admin password (8 characters or more)</label><input id="admin_pass" name="admin_pass" type="password" minlength="8" required autocomplete="new-password"></div>
        <div><label for="admin_pass2">Repeat password</label><input id="admin_pass2" name="admin_pass2" type="password" minlength="8" required autocomplete="new-password"></div>
      </div>
      <button type="submit">Save details and continue</button>
    </form>
  <?php else: ?>
    <h2>Install the database</h2>
    <p class="muted">Your database details and admin login are saved in <code>config.local.php</code>. Running this again is safe: it keeps existing orders and only refreshes the demo catalogue.</p>
    <form method="post" action="install.php?key=<?= htmlspecialchars(urlencode(SETUP_KEY), ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="step" value="run">
      <input type="hidden" name="key" value="<?= htmlspecialchars(SETUP_KEY, ENT_QUOTES, 'UTF-8') ?>">
      <button type="submit">Install database</button>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
