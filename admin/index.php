<?php
/** Admin dashboard. */

require_once __DIR__ . '/includes/layout.php';
$admin = require_admin();

$stats = [
    'orders'   => (int) db()->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'pending'  => (int) db()->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn(),
    'revenue'  => (float) db()->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status IN ('paid', 'shipped')")->fetchColumn(),
    'products' => (int) db()->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn(),
];

$recent = db()->query(
    'SELECT o.*, (SELECT COALESCE(SUM(quantity), 0) FROM order_items i WHERE i.order_id = o.id) AS item_count
     FROM orders o ORDER BY o.created_at DESC, o.id DESC LIMIT 8'
)->fetchAll();

$lowStock = db()->query('SELECT * FROM products WHERE stock < 8 ORDER BY stock ASC LIMIT 6')->fetchAll();

admin_start('Dashboard', $admin, 'dashboard');
?>

    <div class="admin-head">
      <div>
        <p class="eyebrow">Store overview</p>
        <h1>Dashboard</h1>
      </div>
      <a class="btn btn-primary-solid" href="<?= e(u('admin/product-edit.php')) ?>">Add product</a>
    </div>

    <div class="stat-grid">
      <div class="stat-card"><span class="stat-label">Orders</span><strong><?= $stats['orders'] ?></strong></div>
      <div class="stat-card"><span class="stat-label">Pending</span><strong><?= $stats['pending'] ?></strong></div>
      <div class="stat-card"><span class="stat-label">Revenue (paid + shipped)</span><strong><?= e(money($stats['revenue'])) ?></strong></div>
      <div class="stat-card"><span class="stat-label">Active products</span><strong><?= $stats['products'] ?></strong></div>
    </div>

    <div class="row g-4">
      <div class="col-lg-8">
        <div class="panel">
          <div class="panel-head">
            <h2>Latest orders</h2>
            <a class="link-more" href="<?= e(u('admin/orders.php')) ?>">All orders</a>
          </div>
          <?php if (!$recent): ?>
            <p class="empty-note">No orders yet. Place one from the storefront to see it here.</p>
          <?php else: ?>
          <div class="table-responsive">
            <table class="table admin-table align-middle">
              <thead><tr><th>Reference</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th><th>Placed</th></tr></thead>
              <tbody>
                <?php foreach ($recent as $order): ?>
                <tr>
                  <td><a href="<?= e(u('admin/order.php?id=' . (int) $order['id'])) ?>"><?= e($order['reference']) ?></a></td>
                  <td><?= e($order['customer_name']) ?></td>
                  <td><?= (int) $order['item_count'] ?></td>
                  <td><?= e(money($order['total'])) ?></td>
                  <td><span class="status status-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></td>
                  <td><?= e(date('j M, H:i', strtotime($order['created_at']))) ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="panel">
          <div class="panel-head"><h2>Low stock</h2></div>
          <?php if (!$lowStock): ?>
            <p class="empty-note">Every product has stock.</p>
          <?php else: ?>
            <ul class="plain-list">
              <?php foreach ($lowStock as $product): ?>
                <li>
                  <a href="<?= e(u('admin/product-edit.php?id=' . (int) $product['id'])) ?>"><?= e($product['name']) ?></a>
                  <span class="stock-pill<?= (int) $product['stock'] === 0 ? ' is-out' : '' ?>"><?= (int) $product['stock'] ?> left</span>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      </div>
    </div>

<?php
admin_end();
