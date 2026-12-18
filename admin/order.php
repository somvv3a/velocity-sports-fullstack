<?php
/** Admin: one order. */

require_once __DIR__ . '/includes/layout.php';
$admin = require_admin();

$id = (int) get_str('id', 12);

$stmt = db()->prepare('SELECT * FROM orders WHERE id = ?');
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    flash('That order does not exist.', 'error');
    redirect('admin/orders.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $newStatus = post_str('status', 20);
    if (in_array($newStatus, order_statuses(), true)) {
        db()->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$newStatus, $id]);
        flash('Order marked ' . $newStatus . '.');
    } else {
        flash('Unknown status.', 'error');
    }
    redirect('admin/order.php?id=' . $id);
}

$items = db()->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
$items->execute([$id]);
$orderItems = $items->fetchAll();

admin_start('Order ' . $order['reference'], $admin, 'orders');
?>

    <div class="admin-head">
      <div>
        <p class="eyebrow"><a href="<?= e(u('admin/orders.php')) ?>">Orders</a></p>
        <h1><?= e($order['reference']) ?></h1>
      </div>
      <span class="status status-<?= e($order['status']) ?>"><?= e($order['status']) ?></span>
    </div>

    <div class="row g-4">
      <div class="col-lg-7">
        <div class="panel">
          <div class="panel-head"><h2>Items</h2><span class="muted small"><?= e(date('j M Y, H:i', strtotime($order['created_at']))) ?></span></div>
          <div class="table-responsive">
            <table class="table admin-table align-middle">
              <thead><tr><th>Product</th><th>Size</th><th>Unit</th><th>Qty</th><th class="text-end">Total</th></tr></thead>
              <tbody>
                <?php foreach ($orderItems as $item): ?>
                <tr>
                  <td><?= e($item['product_name']) ?></td>
                  <td><?= e($item['size'] !== '' ? $item['size'] : 'One size') ?></td>
                  <td><?= e(money($item['unit_price'])) ?></td>
                  <td><?= (int) $item['quantity'] ?></td>
                  <td class="text-end"><?= e(money($item['line_total'])) ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <dl class="totals">
            <div><dt>Subtotal</dt><dd><?= e(money($order['subtotal'])) ?></dd></div>
            <div><dt>Shipping</dt><dd><?= (float) $order['shipping'] > 0 ? e(money($order['shipping'])) : 'Free' ?></dd></div>
            <div class="summary-total"><dt>Total</dt><dd><?= e(money($order['total'])) ?></dd></div>
          </dl>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="panel">
          <div class="panel-head"><h2>Customer</h2></div>
          <p><?= e($order['customer_name']) ?><br>
             <?= e($order['address']) ?><br>
             <?= e($order['city']) ?><br>
             <?= e($order['customer_phone']) ?><br>
             <?= e($order['customer_email']) ?></p>
          <?php if (!empty($order['notes'])): ?><p class="small-note"><strong>Notes:</strong> <?= e($order['notes']) ?></p><?php endif; ?>
          <p class="small-note"><a href="<?= e(u('order.php?ref=' . urlencode($order['reference']) . '&t=' . urlencode($order['access_token']))) ?>" target="_blank" rel="noopener">Open the customer receipt page</a></p>
        </div>

        <div class="panel">
          <div class="panel-head"><h2>Status</h2></div>
          <form method="post" action="<?= e(u('admin/order.php?id=' . $id)) ?>">
            <?= csrf_field() ?>
            <select class="form-select" name="status">
              <?php foreach (order_statuses() as $option): ?>
                <option value="<?= e($option) ?>"<?= $option === $order['status'] ? ' selected' : '' ?>><?= e(ucfirst($option)) ?></option>
              <?php endforeach; ?>
            </select>
            <button class="btn btn-primary-solid btn-block" type="submit">Update status</button>
          </form>
          <p class="small-note">Pending: new order. Paid: money received. Shipped: on its way. Cancelled: closed.</p>
        </div>
      </div>
    </div>

<?php
admin_end();
