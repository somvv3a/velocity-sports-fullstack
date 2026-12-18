<?php
/**
 * Shared storefront layout: <head>, header with cart count, footer, flashes.
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/product-art.php';

function page_start(string $title, string $description = '', string $active = ''): void
{
    $bag = cart_count();
    ?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> &middot; <?= e(STORE_NAME) ?></title>
  <meta name="description" content="<?= e($description !== '' ? $description : 'Performance sportswear, running shoes and training gear.') ?>">
  <link rel="stylesheet" href="<?= e(u('assets/css/bootstrap.min.css')) ?>?v=<?= e(ASSET_VERSION) ?>">
  <link rel="stylesheet" href="<?= e(u('assets/css/style.css')) ?>?v=<?= e(ASSET_VERSION) ?>">
  <link rel="stylesheet" href="<?= e(u('assets/css/shop.css')) ?>?v=<?= e(ASSET_VERSION) ?>">
</head>
<body>

  <div class="topbar">
    <div class="container">
      <p>Free shipping on orders over <?= e(money(FREE_SHIP_OVER)) ?> &middot; 30-day returns &middot; Ships in 1&ndash;2 days</p>
    </div>
  </div>

  <header class="site-header">
    <div class="container">
      <div class="header-inner">

        <a class="brand" href="<?= e(u('index.php')) ?>" aria-label="<?= e(STORE_NAME) ?> home">
          <span class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M6 24 16 6l10 18" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M10.5 18h11" stroke="currentColor" stroke-width="3.4" stroke-linecap="round"/>
            </svg>
          </span>
          <span class="brand-text">Velocity<span>Sports</span></span>
        </a>

        <nav class="site-nav" aria-label="Main navigation">
          <ul>
            <li><a href="<?= e(u('index.php#new')) ?>">New in</a></li>
            <li><a href="<?= e(u('index.php?category=running')) ?>">Running</a></li>
            <li><a href="<?= e(u('index.php?category=training')) ?>">Training</a></li>
            <li><a href="<?= e(u('index.php?category=lifestyle')) ?>">Lifestyle</a></li>
            <li><a href="<?= e(u('index.php?category=accessories')) ?>">Accessories</a></li>
            <li><a href="<?= e(u('size-guide.php')) ?>">Size guide</a></li>
          </ul>
        </nav>

        <div class="header-actions">
          <a class="bag-link" href="<?= e(u('cart.php')) ?>" aria-label="Shopping bag, <?= $bag ?> items">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <path d="M5 8h14l-1.2 11.2A2 2 0 0 1 15.8 21H8.2a2 2 0 0 1-2-1.8L5 8Z" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
              <path d="M9 8V6.5a3 3 0 0 1 6 0V8" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
            </svg>
            <span class="bag-count"><?= (int) $bag ?></span>
            <span class="bag-label">Bag</span>
          </a>
        </div>

      </div>
    </div>
  </header>

  <main id="top">
<?php
    render_flashes();
}

function render_flashes(): void
{
    foreach (take_flashes() as $flash) {
        $type = $flash['type'] === 'error' ? 'flash-error' : 'flash-ok';
        echo '<div class="container"><div class="flash ' . e($type) . '">' . e($flash['message']) . '</div></div>';
    }
}

function page_end(): void
{
    ?>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="row g-4">

        <div class="col-lg-4">
          <a class="brand brand-footer" href="<?= e(u('index.php')) ?>">
            <span class="brand-mark" aria-hidden="true">
              <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 24 16 6l10 18" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M10.5 18h11" stroke="currentColor" stroke-width="3.4" stroke-linecap="round"/>
              </svg>
            </span>
            <span class="brand-text">Velocity<span>Sports</span></span>
          </a>
          <p class="footer-blurb">Performance sportswear and footwear for everyday athletes. Designed for training, built for the street.</p>
        </div>

        <div class="col-6 col-lg-2">
          <h4>Shop</h4>
          <ul class="footer-links">
            <li><a href="<?= e(u('index.php#new')) ?>">New arrivals</a></li>
            <li><a href="<?= e(u('index.php?category=running')) ?>">Running</a></li>
            <li><a href="<?= e(u('index.php?category=training')) ?>">Training</a></li>
            <li><a href="<?= e(u('index.php?category=accessories')) ?>">Accessories</a></li>
          </ul>
        </div>

        <div class="col-6 col-lg-2">
          <h4>Help</h4>
          <ul class="footer-links">
            <li><a href="<?= e(u('size-guide.php')) ?>">Size guide</a></li>
            <li><a href="<?= e(u('cart.php')) ?>">Your bag</a></li>
            <li><a href="<?= e(u('admin/login.php')) ?>">Staff login</a></li>
          </ul>
        </div>

        <div class="col-lg-4">
          <h4>Get in touch</h4>
          <ul class="footer-links">
            <li><a href="mailto:<?= e(STORE_EMAIL) ?>"><?= e(STORE_EMAIL) ?></a></li>
            <li>Sat&ndash;Thu, 9:00&ndash;18:00</li>
          </ul>
          <div class="footer-social">
            <a href="<?= e(u('index.php')) ?>" aria-label="Instagram">Instagram</a>
            <a href="<?= e(u('index.php')) ?>" aria-label="TikTok">TikTok</a>
            <a href="<?= e(u('index.php')) ?>" aria-label="X">X</a>
          </div>
        </div>

      </div>
      <p class="footer-note">Demo store &mdash; brand, products and prices are placeholders. Built with PHP and MySQL.</p>
    </div>
  </footer>

</body>
</html>
<?php
}

function product_card(array $product): void
{
    $sizes = product_sizes($product);
    $defaultSize = $sizes[0] ?? '';
    ?>
  <div class="col-6 col-md-4 col-lg-3">
    <article class="product-card">
      <a class="product-media <?= e($product['media']) ?>" href="<?= e(u('product.php?id=' . (int) $product['id'])) ?>">
        <?php if (!empty($product['badge'])): ?><span class="badge-flag"><?= e($product['badge']) ?></span><?php endif; ?>
        <?= product_art((string) $product['image'], '', (string) $product['name']) ?>
      </a>
      <div class="product-body">
        <p class="product-cat"><?= e($product['category_name'] ?? '') ?></p>
        <h3 class="product-name"><a href="<?= e(u('product.php?id=' . (int) $product['id'])) ?>"><?= e($product['name']) ?></a></h3>
        <p class="product-price">
          <span class="now"><?= e(money($product['price'])) ?></span>
          <?php if (!empty($product['compare_price'])): ?><s><?= e(money($product['compare_price'])) ?></s><?php endif; ?>
        </p>
        <?php if ((int) $product['stock'] > 0): ?>
        <form method="post" action="<?= e(u('cart.php')) ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
          <input type="hidden" name="size" value="<?= e($defaultSize) ?>">
          <button class="btn btn-add" type="submit">Add to bag</button>
        </form>
        <?php else: ?>
          <button class="btn btn-add" type="button" disabled>Sold out</button>
        <?php endif; ?>
      </div>
    </article>
  </div>
    <?php
}
