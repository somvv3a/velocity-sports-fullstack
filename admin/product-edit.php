<?php
/** Admin: add or edit a product. */

require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/../includes/product-art.php';
$admin = require_admin();

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-');
}

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$categories = db()->query('SELECT * FROM categories ORDER BY sort_order, id')->fetchAll();

$product = [
    'id' => 0, 'name' => '', 'slug' => '', 'sku' => '', 'category_id' => $categories[0]['id'] ?? 1,
    'description' => '', 'price' => '', 'compare_price' => '', 'image' => 'shoe', 'media' => 'media-ink',
    'badge' => '', 'sizes' => 'S,M,L,XL', 'stock' => 0, 'is_active' => 1,
];

if ($id > 0) {
    $stmt = db()->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        flash('That product does not exist.', 'error');
        redirect('admin/products.php');
    }
    $product = $found;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $product['name'] = post_str('name', 120);
    $product['slug'] = post_str('slug', 140);
    $product['sku'] = post_str('sku', 40);
    $product['category_id'] = (int) ($_POST['category_id'] ?? 0);
    $product['description'] = post_str('description', 5000);
    $product['price'] = post_str('price', 20);
    $product['compare_price'] = post_str('compare_price', 20);
    $product['image'] = post_str('image', 40);
    $product['media'] = post_str('media', 20);
    $product['badge'] = post_str('badge', 20);
    $product['sizes'] = post_str('sizes', 120);
    $product['stock'] = (int) ($_POST['stock'] ?? 0);
    $product['is_active'] = isset($_POST['is_active']) ? 1 : 0;

    if (mb_strlen($product['name']) < 2) {
        $errors[] = 'Product name is required.';
    }
    if ($product['slug'] === '') {
        $product['slug'] = slugify($product['name']);
    }
    if ($product['sku'] === '') {
        $product['sku'] = 'VS-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    }
    if (!is_numeric($product['price']) || (float) $product['price'] < 0) {
        $errors[] = 'Price must be a number, for example 129.00.';
    }
    if ($product['compare_price'] !== '' && !is_numeric($product['compare_price'])) {
        $errors[] = 'Compare-at price must be a number or empty.';
    }
    if ($product['category_id'] <= 0) {
        $errors[] = 'Choose a category.';
    }
    if (!array_key_exists($product['image'], product_art_keys())) {
        $product['image'] = 'shoe';
    }
    if (!in_array($product['media'], ['media-ink', 'media-sand', 'media-volt'], true)) {
        $product['media'] = 'media-ink';
    }

    if (!$errors) {
        try {
            if ($id > 0) {
                $stmt = db()->prepare(
                    'UPDATE products SET category_id = ?, name = ?, slug = ?, sku = ?, description = ?, price = ?,
                        compare_price = ?, image = ?, media = ?, badge = ?, sizes = ?, stock = ?, is_active = ?
                     WHERE id = ?'
                );
                $stmt->execute([
                    $product['category_id'], $product['name'], $product['slug'], $product['sku'],
                    $product['description'], (float) $product['price'],
                    $product['compare_price'] === '' ? null : (float) $product['compare_price'],
                    $product['image'], $product['media'],
                    $product['badge'] === '' ? null : $product['badge'], $product['sizes'],
                    $product['stock'], $product['is_active'], $id,
                ]);
                flash('Product updated.');
            } else {
                $stmt = db()->prepare(
                    'INSERT INTO products (category_id, name, slug, sku, description, price, compare_price, image, media, badge, sizes, stock, is_active)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $product['category_id'], $product['name'], $product['slug'], $product['sku'],
                    $product['description'], (float) $product['price'],
                    $product['compare_price'] === '' ? null : (float) $product['compare_price'],
                    $product['image'], $product['media'],
                    $product['badge'] === '' ? null : $product['badge'], $product['sizes'],
                    $product['stock'], $product['is_active'],
                ]);
                $newId = (int) db()->lastInsertId();
                flash('Product created.');
                redirect('admin/product-edit.php?id=' . $newId);
            }
            redirect('admin/products.php');
        } catch (PDOException $error) {
            $errors[] = (strpos($error->getMessage(), 'uniq_products_sku') !== false || strpos($error->getMessage(), 'Duplicate') !== false)
                ? 'That SKU or slug is already used by another product.'
                : 'Could not save: ' . $error->getMessage();
        }
    }
}

admin_start($id > 0 ? 'Edit product' : 'Add product', $admin, 'products');
?>

    <div class="admin-head">
      <div>
        <p class="eyebrow"><a href="<?= e(u('admin/products.php')) ?>">Products</a></p>
        <h1><?= $id > 0 ? e($product['name']) : 'Add product' ?></h1>
      </div>
      <?php if ($id > 0): ?>
        <a class="btn btn-outline-ink" href="<?= e(u('product.php?id=' . (int) $id)) ?>" target="_blank" rel="noopener">View in store</a>
      <?php endif; ?>
    </div>

    <?php foreach ($errors as $error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endforeach; ?>

    <form method="post" action="<?= e(u('admin/product-edit.php' . ($id > 0 ? '?id=' . $id : ''))) ?>" class="panel">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) $id ?>">

      <div class="row g-3">
        <div class="col-md-8">
          <label for="name">Name</label>
          <input class="form-control" id="name" name="name" value="<?= e($product['name']) ?>" required>
        </div>
        <div class="col-md-4">
          <label for="category_id">Category</label>
          <select class="form-select" id="category_id" name="category_id">
            <?php foreach ($categories as $category): ?>
              <option value="<?= (int) $category['id'] ?>"<?= (int) $category['id'] === (int) $product['category_id'] ? ' selected' : '' ?>><?= e($category['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4">
          <label for="price">Price</label>
          <input class="form-control" id="price" name="price" value="<?= e($product['price']) ?>" required>
        </div>
        <div class="col-md-4">
          <label for="compare_price">Compare-at price (optional)</label>
          <input class="form-control" id="compare_price" name="compare_price" value="<?= e($product['compare_price']) ?>">
        </div>
        <div class="col-md-4">
          <label for="stock">Stock</label>
          <input class="form-control" id="stock" name="stock" type="number" min="0" value="<?= (int) $product['stock'] ?>">
        </div>

        <div class="col-md-4">
          <label for="sku">SKU</label>
          <input class="form-control" id="sku" name="sku" value="<?= e($product['sku']) ?>">
        </div>
        <div class="col-md-4">
          <label for="slug">URL slug</label>
          <input class="form-control" id="slug" name="slug" value="<?= e($product['slug']) ?>">
        </div>
        <div class="col-md-4">
          <label for="badge">Badge (optional)</label>
          <input class="form-control" id="badge" name="badge" value="<?= e($product['badge']) ?>" placeholder="New or Sale">
        </div>

        <div class="col-md-4">
          <label for="image">Artwork</label>
          <select class="form-select" id="image" name="image">
            <?php foreach (product_art_keys() as $artKey => $artLabel): ?>
              <option value="<?= e($artKey) ?>"<?= $artKey === $product['image'] ? ' selected' : '' ?>><?= e($artLabel) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label for="media">Tile colour</label>
          <select class="form-select" id="media" name="media">
            <?php foreach (['media-ink' => 'Ink', 'media-sand' => 'Sand', 'media-volt' => 'Volt'] as $value => $label): ?>
              <option value="<?= e($value) ?>"<?= $value === $product['media'] ? ' selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label for="sizes">Sizes (comma separated)</label>
          <input class="form-control" id="sizes" name="sizes" value="<?= e($product['sizes']) ?>" placeholder="S,M,L,XL">
        </div>

        <div class="col-12">
          <label for="description">Description</label>
          <textarea class="form-control" id="description" name="description" rows="5"><?= e($product['description']) ?></textarea>
        </div>

        <div class="col-12">
          <label class="check-line"><input type="checkbox" name="is_active" value="1"<?= (int) $product['is_active'] === 1 ? ' checked' : '' ?>> Visible in the store</label>
        </div>
      </div>

      <div class="form-actions">
        <button class="btn btn-primary-solid" type="submit"><?= $id > 0 ? 'Save changes' : 'Create product' ?></button>
        <a class="link-more" href="<?= e(u('admin/products.php')) ?>">Cancel</a>
      </div>
    </form>

<?php
admin_end();
