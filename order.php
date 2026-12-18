<?php
/** Order confirmation, reachable with the reference plus its access token. */

require __DIR__ . '/includes/layout.php';

$reference = get_str('ref', 30);
$token = get_str('t', 40);
$order = ($reference !== '' && $token !== '') ? find_order($reference, $token) : null;

if (!$order) {
    http_response_code(404);
    page_start('Order not found');
    echo '<div class="container py-5"><div class="setup-notice"><h1>Order not found</h1>'
       . '<p>That order link is not valid. Check the reference and token in your confirmation email.</p>'
       . '<p><a class="btn btn-primary-solid" href="' . e(u('index.php')) . '">Back to the store</a></p></div></div>';
    page_end();
    exit;
}

page_start('Order ' . $order['reference']);
?>

    <section class="page-head">
      <div class="container">
        <p class="eyebrow">Order placed</p>
        <h1>Thank you, <?= e(explode(' ', $order['customer_name'])[0]) ?>.</h1>
        <p class="section-note">Your order reference is <strong><?= e($order['reference']) ?></strong>. Keep this page: it is your receipt.</p>
      </div>
    </section>

    <section class="checkout-section">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-7">
            <div class="form-card">
              <h2>Items</h2>
              <div class="table-responsive">
                <table class="table cart-table align-middle">
                  <thead><tr><th>Item</th><th>Size</th><th>Qty</th><th class="text-end">Total</th></tr></thead>
                  <tbody>
                    <?php foreach ($order['items'] as $item): ?>
                    <tr>
                      <td><?= e($item['product_name']) ?></td>
                      <td><?= e($item['size'] !== '' ? $item['size'] : 'One size') ?></td>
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
            <div class="summary-card">
              <h2>Delivery</h2>
              <p class="order-status">Status: <span class="status status-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></p>
              <p><?= e($order['customer_name']) ?><br>
                 <?= e($order['address']) ?><br>
                 <?= e($order['city']) ?><br>
                 <?= e($order['customer_phone']) ?><br>
                 <?= e($order['customer_email']) ?></p>
              <?php if (!empty($order['notes'])): ?><p class="small-note"><strong>Notes:</strong> <?= e($order['notes']) ?></p><?php endif; ?>
              <p class="small-note">Placed <?= e(date('j M Y, H:i', strtotime($order['created_at']))) ?>. We email tracking as soon as it ships.</p>
              <a class="btn btn-outline-ink btn-block" href="<?= e(u('index.php#new')) ?>">Continue shopping</a>
            </div>
          </div>
        </div>
      </div>
    </section>

<?php
page_end();
