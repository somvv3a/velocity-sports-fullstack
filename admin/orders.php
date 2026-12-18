<?php
/** Admin: orders list. */

require_once __DIR__ . '/includes/layout.php';
$admin = require_admin();

$status = get_str('status', 20);
$allowed = order_statuses();
$sql = 'SELECT o.*, (SELECT COALESCE(SUM(quantity), 0) FROM order_items i WHERE i.order_id = o.id) AS item_count
        FROM orders o';
$params = [];
if (in_array($status, $allowed, true)) {
    $sql .= ' WHERE o.status = ?';
    $params[] = $status;
}
$sql .= ' ORDER BY o.created_at DESC, o.id DESC LIMIT 200';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

admin_start('Orders', $admin, 'orders');
?>

    <div class="admin-head">
      <div>
        <p class="eyebrow">Sales</p>
        <h1>Orders</h1>
      </div>
      <div class="filter-row">
        <a class="chip<?= $status === '' ? ' is-active' : '' ?>" href="<?= e(u('admin/orders.php')) ?>">All</a>
        <?php foreach ($allowed as $option): ?>
          <a class="chip<?= $status === $option ? ' is-active' : '' ?>" href="<?= e(u('admin/orders.php?status=' . urlencode($option))) ?>"><?= e(ucfirst($option)) ?></a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="panel">
      <?php if (!$orders): ?>
        <p class="empty-note">No orders here yet.</p>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table admin-table align-middle">
          <thead><tr><th>Reference</th><th>Placed</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
              <td><a href="<?= e(u('admin/order.php?id=' . (int) $order['id'])) ?>"><?= e($order['reference']) ?></a></td>
              <td><?= e(date('j M Y, H:i', strtotime($order['created_at']))) ?></td>
              <td><?= e($order['customer_name']) ?><br><span class="muted small"><?= e($order['customer_email']) ?></span></td>
              <td><?= (int) $order['item_count'] ?></td>
              <td><?= e(money($order['total'])) ?></td>
              <td><span class="status status-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></td>
              <td class="text-end"><a class="btn btn-sm btn-outline-ink" href="<?= e(u('admin/order.php?id=' . (int) $order['id'])) ?>">Open</a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>

<?php
admin_end();
