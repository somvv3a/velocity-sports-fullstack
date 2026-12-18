<?php
/** Admin: product list. */

require_once __DIR__ . '/includes/layout.php';
$admin = require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id = (int) ($_POST['id'] ?? 0);
    if (($id > 0) && isset($_POST['toggle'])) {
        db()->prepare('UPDATE products SET is_active = 1 - is_active WHERE id = ?')->execute([$id]);
        flash('Product visibility changed.');
    }
    redirect('admin/products.php');
}

$products = db()->query(
    'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id
     ORDER BY p.category_id, p.id'
)->fetchAll();

admin_start('Products', $admin, 'products');
?>

    <div class="admin-head">
      <div>
        <p class="eyebrow">Catalogue</p>
        <h1>Products</h1>
      </div>
      <a class="btn btn-primary-solid" href="<?= e(u('admin/product-edit.php')) ?>">Add product</a>
    </div>

    <div class="panel">
      <div class="table-responsive">
        <table class="table admin-table align-middle">
          <thead>
            <tr><th></th><th>Name</th><th>Category</th><th>SKU</th><th>Price</th><th>Stock</th><th>Visible</th><th></th></tr>
          </thead>
          <tbody>
            <?php foreach ($products as $product): ?>
            <tr>
              <td><span class="admin-thumb <?= e($product['media']) ?>"><?= product_art((string) $product['image'], '', (string) $product['name']) ?></span></td>
              <td>
                <a href="<?= e(u('admin/product-edit.php?id=' . (int) $product['id'])) ?>"><strong><?= e($product['name']) ?></strong></a>
                <?php if (!empty($product['badge'])): ?><span class="pill"><?= e($product['badge']) ?></span><?php endif; ?>
              </td>
              <td><?= e($product['category_name']) ?></td>
              <td><code><?= e($product['sku']) ?></code></td>
              <td><?= e(money($product['price'])) ?><?php if (!empty($product['compare_price'])): ?> <s class="muted"><?= e(money($product['compare_price'])) ?></s><?php endif; ?></td>
              <td><?= (int) $product['stock'] ?></td>
              <td><?= (int) $product['is_active'] === 1 ? 'Yes' : 'No' ?></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-ink" href="<?= e(u('admin/product-edit.php?id=' . (int) $product['id'])) ?>">Edit</a>
                <form method="post" action="<?= e(u('admin/products.php')) ?>" class="inline-form">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                  <button class="btn btn-sm btn-outline-ink" type="submit" name="toggle" value="1"><?= (int) $product['is_active'] === 1 ? 'Hide' : 'Show' ?></button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p class="small-note">Products are hidden rather than deleted, so past orders keep their items and totals.</p>
    </div>

<?php
admin_end();
