<?php
/** Checkout: writes the order and its items to MySQL. */

require __DIR__ . '/includes/layout.php';

$summary = cart_summary();
if (!$summary['items']) {
    flash('Your bag is empty, so there is nothing to check out.', 'error');
    redirect('cart.php');
}

$errors = [];
$values = [
    'name'    => '',
    'email'   => '',
    'phone'   => '',
    'address' => '',
    'city'    => '',
    'notes'   => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    foreach (array_keys($values) as $field) {
        $values[$field] = post_str($field, $field === 'notes' ? 500 : 190);
    }

    if (mb_strlen($values['name']) < 3) {
        $errors['name'] = 'Enter the full name for the delivery.';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if (mb_strlen(preg_replace('/\D/', '', $values['phone'])) < 7) {
        $errors['phone'] = 'Enter a phone number the courier can call.';
    }
    if (mb_strlen($values['address']) < 6) {
        $errors['address'] = 'Enter the street address.';
    }
    if (mb_strlen($values['city']) < 2) {
        $errors['city'] = 'Enter the city.';
    }

    if (!$errors) {
        try {
            $order = create_order($values);
            cart_clear();
            redirect('order.php?ref=' . urlencode($order['reference']) . '&t=' . urlencode($order['token']));
        } catch (Throwable $error) {
            $errors['form'] = 'The order could not be saved. Please try again.';
        }
    }
}

page_start('Checkout');
?>

    <section class="page-head">
      <div class="container">
        <h1>Checkout</h1>
        <p class="section-note">Delivery details only. This demo store does not take payment.</p>
      </div>
    </section>

    <section class="checkout-section">
      <div class="container">
        <?php if (isset($errors['form'])): ?>
          <div class="flash flash-error"><?= e($errors['form']) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= e(u('checkout.php')) ?>" class="row g-4">
          <?= csrf_field() ?>
          <div class="col-lg-7">
            <div class="form-card">
              <h2>Delivery details</h2>
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="name">Full name</label>
                  <input class="form-control" id="name" name="name" value="<?= e($values['name']) ?>" required>
                  <?php if (isset($errors['name'])): ?><p class="field-error"><?= e($errors['name']) ?></p><?php endif; ?>
                </div>
                <div class="col-md-6">
                  <label for="email">Email</label>
                  <input class="form-control" id="email" name="email" type="email" value="<?= e($values['email']) ?>" required>
                  <?php if (isset($errors['email'])): ?><p class="field-error"><?= e($errors['email']) ?></p><?php endif; ?>
                </div>
                <div class="col-md-6">
                  <label for="phone">Phone</label>
                  <input class="form-control" id="phone" name="phone" value="<?= e($values['phone']) ?>" required>
                  <?php if (isset($errors['phone'])): ?><p class="field-error"><?= e($errors['phone']) ?></p><?php endif; ?>
                </div>
                <div class="col-md-6">
                  <label for="city">City</label>
                  <input class="form-control" id="city" name="city" value="<?= e($values['city']) ?>" required>
                  <?php if (isset($errors['city'])): ?><p class="field-error"><?= e($errors['city']) ?></p><?php endif; ?>
                </div>
                <div class="col-12">
                  <label for="address">Street address</label>
                  <input class="form-control" id="address" name="address" value="<?= e($values['address']) ?>" required>
                  <?php if (isset($errors['address'])): ?><p class="field-error"><?= e($errors['address']) ?></p><?php endif; ?>
                </div>
                <div class="col-12">
                  <label for="notes">Order notes (optional)</label>
                  <textarea class="form-control" id="notes" name="notes" rows="3"><?= e($values['notes']) ?></textarea>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-5">
            <div class="summary-card">
              <h2>Your order</h2>
              <ul class="summary-items">
                <?php foreach ($summary['items'] as $item): ?>
                  <li>
                    <span><?= (int) $item['qty'] ?>&times; <?= e($item['product']['name']) ?><?= $item['size'] !== '' ? ' (' . e($item['size']) . ')' : '' ?></span>
                    <span><?= e(money($item['line'])) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
              <dl>
                <div><dt>Subtotal</dt><dd><?= e(money($summary['subtotal'])) ?></dd></div>
                <div><dt>Shipping</dt><dd><?= $summary['shipping'] > 0 ? e(money($summary['shipping'])) : 'Free' ?></dd></div>
                <div class="summary-total"><dt>Total</dt><dd><?= e(money($summary['total'])) ?></dd></div>
              </dl>
              <button class="btn btn-primary-solid btn-block" type="submit">Place order</button>
              <p class="small-note">By placing the order you agree to the demo terms. No payment is taken and no card is stored.</p>
            </div>
          </div>
        </form>
      </div>
    </section>

<?php
page_end();
