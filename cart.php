<?php
/** Cart: add, update, remove, and the bag page. */

require __DIR__ . '/includes/layout.php';

$action = $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    if ($action === 'add') {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $size = post_str('size', 20);
        $qty = (int) ($_POST['qty'] ?? 1);
        if (cart_add($productId, $size, $qty)) {
            flash('Added to your bag.');
        } else {
            flash('That product is not available.', 'error');
        }
        $back = post_str('return_to', 200);
        redirect($back !== '' ? $back : 'cart.php');
    }

    if (isset($_POST['remove_key'])) {
        cart_remove((string) $_POST['remove_key']);
        flash('Item removed.');
        redirect('cart.php');
    }

    if ($action === 'update') {
        $qtys = $_POST['qty'] ?? [];
        if (is_array($qtys)) {
            foreach ($qtys as $key => $qty) {
                cart_set_qty((string) $key, (int) $qty);
            }
        }
        flash('Bag updated.');
        redirect('cart.php');
    }

    if ($action === 'remove') {
        cart_remove((string) ($_POST['key'] ?? ''));
        flash('Item removed.');
        redirect('cart.php');
    }

    redirect('cart.php');
}

$summary = cart_summary();

page_start('Your bag');
?>

    <section class="page-head">
      <div class="container">
        <h1>Your bag</h1>
        <p class="section-note"><?= (int) $summary['count'] ?> item<?= $summary['count'] === 1 ? '' : 's' ?></p>
      </div>
    </section>

    <section class="cart-section">
      <div class="container">
        <?php if (!$summary['items']): ?>
          <div class="setup-notice">
            <h2>Your bag is empty</h2>
            <p>Pick something from the new arrivals and it will show up here.</p>
            <p><a class="btn btn-primary-solid" href="<?= e(u('index.php#new')) ?>">Shop new arrivals</a></p>
          </div>
        <?php else: ?>
        <div class="row g-4">
          <div class="col-lg-8">
            <form method="post" action="<?= e(u('cart.php')) ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="update">
              <div class="table-responsive cart-table-wrap">
                <table class="table cart-table align-middle">
                  <thead>
                    <tr><th>Item</th><th>Size</th><th>Price</th><th>Qty</th><th class="text-end">Total</th><th></th></tr>
                  </thead>
                  <tbody>
                  <?php foreach ($summary['items'] as $item): $product = $item['product']; ?>
                    <tr>
                      <td>
                        <div class="cart-item">
                          <span class="cart-thumb <?= e($product['media']) ?>"><?= product_art((string) $product['image'], '', (string) $product['name']) ?></span>
                          <span>
                            <a class="cart-name" href="<?= e(u('product.php?id=' . (int) $product['id'])) ?>"><?= e($product['name']) ?></a>
                            <span class="cart-sku">SKU <?= e($product['sku']) ?></span>
                          </span>
                        </div>
                      </td>
                      <td><?= e($item['size'] !== '' ? $item['size'] : 'One size') ?></td>
                      <td><?= e(money($product['price'])) ?></td>
                      <td><input class="form-control qty-input" type="number" name="qty[<?= e($item['key']) ?>]" value="<?= (int) $item['qty'] ?>" min="0" max="20"></td>
                      <td class="text-end"><?= e(money($item['line'])) ?></td>
                      <td class="text-end">
                        <button class="btn btn-link remove-btn" type="submit" name="remove_key" value="<?= e($item['key']) ?>">Remove</button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <div class="cart-actions">
                <button class="btn btn-outline-ink" type="submit">Update bag</button>
                <a class="link-more" href="<?= e(u('index.php#new')) ?>">Continue shopping</a>
              </div>
            </form>
          </div>

          <div class="col-lg-4">
            <div class="summary-card">
              <h2>Order summary</h2>
              <dl>
                <div><dt>Subtotal</dt><dd><?= e(money($summary['subtotal'])) ?></dd></div>
                <div><dt>Shipping</dt><dd><?= $summary['shipping'] > 0 ? e(money($summary['shipping'])) : 'Free' ?></dd></div>
                <div class="summary-total"><dt>Total</dt><dd><?= e(money($summary['total'])) ?></dd></div>
              </dl>
              <a class="btn btn-primary-solid btn-block" href="<?= e(u('checkout.php')) ?>">Checkout</a>
              <p class="small-note">Free shipping over <?= e(money(FREE_SHIP_OVER)) ?>. Demo store: no card is charged.</p>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </section>

<?php
page_end();
