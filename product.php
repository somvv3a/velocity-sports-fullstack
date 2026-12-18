<?php
/** Product page. */

require __DIR__ . '/includes/layout.php';

$id = (int) get_str('id', 12);
$stmt = db()->prepare(
    'SELECT p.*, c.name AS category_name, c.slug AS category_slug
     FROM products p JOIN categories c ON c.id = p.category_id
     WHERE p.id = ? AND p.is_active = 1'
);
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    page_start('Product not found');
    echo '<div class="container py-5"><div class="setup-notice"><h1>Product not found</h1>'
       . '<p>That product is no longer in the store.</p>'
       . '<p><a class="btn btn-primary-solid" href="' . e(u('index.php')) . '">Back to the store</a></p></div></div>';
    page_end();
    exit;
}

$sizes = product_sizes($product);

$related = db()->prepare(
    'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id
     WHERE p.category_id = ? AND p.id <> ? AND p.is_active = 1 ORDER BY RAND() LIMIT 3'
);
$related->execute([(int) $product['category_id'], $id]);
$relatedProducts = $related->fetchAll();

page_start($product['name'], mb_substr(strip_tags((string) $product['description']), 0, 155));
?>

    <section class="product-detail">
      <div class="container">
        <nav class="crumbs"><a href="<?= e(u('index.php')) ?>">Home</a> / <a href="<?= e(u('index.php?category=' . urlencode($product['category_slug']))) ?>"><?= e($product['category_name']) ?></a> / <span><?= e($product['name']) ?></span></nav>

        <div class="row g-4 g-lg-5 align-items-start">
          <div class="col-lg-6">
            <div class="product-media product-media-lg <?= e($product['media']) ?>">
              <?php if (!empty($product['badge'])): ?><span class="badge-flag"><?= e($product['badge']) ?></span><?php endif; ?>
              <?= product_art((string) $product['image'], '', (string) $product['name']) ?>
            </div>
          </div>

          <div class="col-lg-6">
            <p class="product-cat"><?= e($product['category_name']) ?></p>
            <h1 class="product-title"><?= e($product['name']) ?></h1>
            <p class="product-price product-price-lg">
              <span class="now"><?= e(money($product['price'])) ?></span>
              <?php if (!empty($product['compare_price'])): ?><s><?= e(money($product['compare_price'])) ?></s><?php endif; ?>
            </p>
            <p class="product-desc"><?= nl2br(e($product['description'])) ?></p>

            <form method="post" action="<?= e(u('cart.php')) ?>" class="add-form">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="add">
              <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">

              <?php if ($sizes): ?>
              <div class="field">
                <label for="size">Size</label>
                <select id="size" name="size" class="form-select">
                  <?php foreach ($sizes as $size): ?>
                    <option value="<?= e($size) ?>"><?= e($size) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <?php endif; ?>

              <div class="field field-qty">
                <label for="qty">Quantity</label>
                <input id="qty" type="number" name="qty" value="1" min="1" max="20" class="form-control">
              </div>

              <?php if ((int) $product['stock'] > 0): ?>
                <button class="btn btn-primary-solid btn-block" type="submit">Add to bag</button>
                <p class="stock-note"><?= (int) $product['stock'] ?> in stock &middot; SKU <?= e($product['sku']) ?></p>
              <?php else: ?>
                <button class="btn btn-primary-solid btn-block" type="button" disabled>Sold out</button>
                <p class="stock-note">Out of stock right now.</p>
              <?php endif; ?>
            </form>

            <ul class="product-points">
              <li>Free shipping over <?= e(money(FREE_SHIP_OVER)) ?></li>
              <li>30-day free returns</li>
              <li><a href="<?= e(u('size-guide.php')) ?>">Size guide</a></li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <?php if ($relatedProducts): ?>
    <section class="products">
      <div class="container">
        <div class="section-head"><div><p class="eyebrow">Same category</p><h2>You may also like</h2></div></div>
        <div class="row g-3 g-lg-4">
          <?php foreach ($relatedProducts as $relatedProduct) { product_card($relatedProduct); } ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

<?php
page_end();
