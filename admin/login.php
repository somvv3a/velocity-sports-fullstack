<?php
/** Admin sign-in. */

require_once __DIR__ . '/includes/layout.php';

if (current_admin()) {
    redirect('admin/index.php');
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $email = post_str('email', 190);
    $password = (string) ($_POST['password'] ?? '');

    try {
        $stmt = db()->prepare('SELECT * FROM admins WHERE email = ?');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id'];
            db()->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = ?')->execute([(int) $admin['id']]);
            redirect('admin/index.php');
        }
        $error = 'That email and password do not match.';
    } catch (Throwable $exception) {
        $error = 'The database is not ready yet. Run install.php first.';
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Staff sign in &middot; <?= e(STORE_NAME) ?></title>
  <link rel="stylesheet" href="<?= e(u('assets/css/bootstrap.min.css')) ?>?v=<?= e(ASSET_VERSION) ?>">
  <link rel="stylesheet" href="<?= e(u('assets/css/style.css')) ?>?v=<?= e(ASSET_VERSION) ?>">
  <link rel="stylesheet" href="<?= e(u('assets/css/admin.css')) ?>?v=<?= e(ASSET_VERSION) ?>">
</head>
<body class="admin-login-body">
  <div class="login-card">
    <p class="eyebrow">Velocity Sports</p>
    <h1>Staff sign in</h1>
    <?php if ($error !== ''): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="<?= e(u('admin/login.php')) ?>">
      <?= csrf_field() ?>
      <label for="email">Email</label>
      <input class="form-control" id="email" name="email" type="email" value="<?= e($email) ?>" required autofocus>
      <label for="password">Password</label>
      <input class="form-control" id="password" name="password" type="password" required>
      <button class="btn btn-primary-solid btn-block" type="submit">Sign in</button>
    </form>
    <p class="small-note"><a href="<?= e(u('index.php')) ?>">&larr; Back to the store</a></p>
  </div>
</body>
</html>
