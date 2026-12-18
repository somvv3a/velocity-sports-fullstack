<?php
/**
 * Velocity Sports — storefront. Products, categories and prices come from MySQL.
 */

require __DIR__ . '/includes/layout.php';

$categorySlug = get_str('category', 60);

try {
    $categories = db()->query(
        'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1) AS product_count
         FROM categories c ORDER BY c.sort_order, c.id'
    )->fetchAll();

    $sql = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM products p JOIN categories c ON c.id = p.category_id
            WHERE p.is_active = 1';
    $params = [];
    if ($categorySlug !== '') {
        $sql .= ' AND c.slug = ?';
        $params[] = $categorySlug;
    }
    $sql .= ' ORDER BY p.id';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();
} catch (Throwable $error) {
    page_start('Setup needed');
    echo '<div class="container py-5"><div class="setup-notice">'
       . '<h1>The database is not set up yet</h1>'
       . '<p>Open <a href="' . e(u('install.php')) . '">install.php</a> once to create the tables and load the demo products.</p>'
       . '<p class="small">If you just imported the SQL files by hand, check the database name, user and password in <code>config.local.php</code>.</p>'
       . '</div></div>';
    page_end();
    exit;
}

$activeCategory = null;
foreach ($categories as $category) {
    if ($category['slug'] === $categorySlug) {
        $activeCategory = $category;
    }
}

page_start(
    $activeCategory ? $activeCategory['name'] : 'Performance Sportswear & Footwear',
    'Performance sportswear, running shoes and training gear built to move with you.',
    $categorySlug
);
?>

    <section class="hero">
      <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
          <div class="col-lg-6">
            <p class="eyebrow">New season &middot; SS26</p>
            <h1>Built to move.<br>Made to last.</h1>
            <p class="lead-copy">
              Performance sportswear, running shoes and training essentials made for
              everyday athletes. Light fabrics, honest prices, no hype.
            </p>
            <div class="hero-actions">
              <a class="btn btn-primary-solid" href="#new">Shop new arrivals</a>
              <a class="btn btn-outline-ink" href="<?= e(u('index.php?category=running')) ?>">Browse shoes</a>
            </div>
            <ul class="hero-points">
              <li>Free shipping over <?= e(money(FREE_SHIP_OVER)) ?></li>
              <li>30-day free returns</li>
              <li>Secure checkout</li>
            </ul>
          </div>
          <div class="col-lg-6">
            <div class="hero-media">
              <div class="hero-media-inner">
                <?= product_art('shoe', 'hero-shoe', 'Aero Runner running shoe', true) ?>
                <div class="hero-badge">
                  <span class="hero-badge-label">Aero Runner</span>
                  <span class="hero-badge-price"><?= e(money(129)) ?></span>
                </div>
              </div>
              <div class="hero-tags" aria-hidden="true"><span>Train</span><span>Run</span><span>Play</span></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="categories">
      <div class="container">
        <div class="row g-3">
          <?php foreach ($categories as $category): ?>
          <div class="col-6 col-lg-3">
            <a class="category-tile<?= $category['slug'] === $categorySlug ? ' is-active' : '' ?>" href="<?= e(u('index.php?category=' . urlencode($category['slug']) . '#new')) ?>">
              <span class="category-name"><?= e($category['name']) ?></span>
              <span class="category-meta"><?= (int) $category['product_count'] ?> styles</span>
            </a>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="products" id="new">
      <div class="container">
        <div class="section-head">
          <div>
            <p class="eyebrow"><?= $activeCategory ? 'Filtered' : 'Just landed' ?></p>
            <h2><?= $activeCategory ? e($activeCategory['name']) : 'New arrivals' ?></h2>
          </div>
          <?php if ($activeCategory): ?>
            <a class="link-more" href="<?= e(u('index.php#new')) ?>">Clear filter</a>
          <?php else: ?>
            <span class="link-more"><?= count($products) ?> products</span>
          <?php endif; ?>
        </div>

        <div class="row g-3 g-lg-4">
          <?php if (!$products): ?>
            <div class="col-12"><p class="empty-note">No products in this category yet.</p></div>
          <?php endif; ?>
          <?php foreach ($products as $product) { product_card($product); } ?>
        </div>
      </div>
    </section>

    <section class="services">
      <div class="container">
        <div class="row g-3 g-lg-4">
          <div class="col-6 col-lg-3"><div class="service"><h3>Free shipping</h3><p>On every order over <?= e(money(FREE_SHIP_OVER)) ?>, delivered in 1&ndash;3 days.</p></div></div>
          <div class="col-6 col-lg-3"><div class="service"><h3>30-day returns</h3><p>Not the right fit? Send it back, no questions asked.</p></div></div>
          <div class="col-6 col-lg-3"><div class="service"><h3>Secure checkout</h3><p>Every order is written straight to the store database.</p></div></div>
          <div class="col-6 col-lg-3"><div class="service"><h3>Real support</h3><p>Humans on chat and email, seven days a week.</p></div></div>
        </div>
      </div>
    </section>

    <section class="size-guide" id="size-guide">
      <div class="container">
        <div class="section-head">
          <div>
            <p class="eyebrow">Find your fit</p>
            <h2>Size guide</h2>
          </div>
          <a class="link-more" href="<?= e(u('size-guide.php')) ?>">Full size guide</a>
        </div>
        <div class="size-tips">
          <p><strong>Between two sizes?</strong> Size up for training gear, size down for race-day shoes. The full apparel and footwear tables are one click away.</p>
        </div>
      </div>
    </section>

<?php
page_end();
