<?php
/** Admin chrome: top bar, nav, flash messages. */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../../includes/product-art.php';

function admin_start(string $title, array $admin, string $active = ''): void
{
    $pending = (int) db()->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
    ?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> &middot; <?= e(STORE_NAME) ?> admin</title>
  <link rel="stylesheet" href="<?= e(u('assets/css/bootstrap.min.css')) ?>?v=<?= e(ASSET_VERSION) ?>">
  <link rel="stylesheet" href="<?= e(u('assets/css/style.css')) ?>?v=<?= e(ASSET_VERSION) ?>">
  <link rel="stylesheet" href="<?= e(u('assets/css/admin.css')) ?>?v=<?= e(ASSET_VERSION) ?>">
</head>
<body class="admin-body">

  <header class="admin-bar">
    <div class="container admin-bar-inner">
      <a class="admin-brand" href="<?= e(u('admin/index.php')) ?>">Velocity<span>Sports</span> <em>admin</em></a>
      <nav class="admin-nav">
        <a class="<?= $active === 'dashboard' ? 'is-active' : '' ?>" href="<?= e(u('admin/index.php')) ?>">Dashboard</a>
        <a class="<?= $active === 'products' ? 'is-active' : '' ?>" href="<?= e(u('admin/products.php')) ?>">Products</a>
        <a class="<?= $active === 'orders' ? 'is-active' : '' ?>" href="<?= e(u('admin/orders.php')) ?>">Orders<?= $pending ? ' <span class="pill">' . $pending . '</span>' : '' ?></a>
        <a href="<?= e(u('index.php')) ?>" target="_blank" rel="noopener">View store</a>
      </nav>
      <div class="admin-user">
        <span><?= e($admin['name']) ?></span>
        <a class="btn btn-sm btn-outline-ink" href="<?= e(u('admin/logout.php')) ?>">Sign out</a>
      </div>
    </div>
  </header>

  <main class="admin-main">
    <div class="container">
      <?php foreach (take_flashes() as $flash): ?>
        <div class="flash <?= $flash['type'] === 'error' ? 'flash-error' : 'flash-ok' ?>"><?= e($flash['message']) ?></div>
      <?php endforeach; ?>
<?php
}

function admin_end(): void
{
    ?>
    </div>
  </main>

  <footer class="admin-footer">
    <div class="container">Velocity Sports admin &middot; PHP and MySQL demo build</div>
  </footer>
</body>
</html>
<?php
}
