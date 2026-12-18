<?php
/** Admin session helpers. */

require_once __DIR__ . '/../../includes/bootstrap.php';

function current_admin(): ?array
{
    static $admin = null;
    static $loaded = false;
    if ($loaded) {
        return $admin;
    }
    $loaded = true;
    $id = (int) ($_SESSION['admin_id'] ?? 0);
    if ($id <= 0) {
        return null;
    }
    $stmt = db()->prepare('SELECT * FROM admins WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    $admin = $row ?: null;
    return $admin;
}

function require_admin(): array
{
    $admin = current_admin();
    if (!$admin) {
        redirect('admin/login.php');
    }
    return $admin;
}
