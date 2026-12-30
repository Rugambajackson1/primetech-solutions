<?php
/**
 * Service CRUD Actions: create, update, delete.
 */
require_once __DIR__ . '/../../admin/auth_check.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';

$bp = getBasePath();

// ── DELETE via GET ────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    $id     = (int)($_GET['id'] ?? 0);
    $token  = $_GET['_csrf'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        redirect($bp . '/admin/dashboard.php?tab=services&error=' . urlencode('Invalid request.'));
    }
    if ($action === 'delete' && $id > 0) {
        getPDO()->prepare('DELETE FROM services WHERE id = ?')->execute([$id]);
        redirect($bp . '/admin/dashboard.php?tab=services&success=' . urlencode('Service deleted.'));
    }
    redirect($bp . '/admin/dashboard.php?tab=services');
}

// ── POST ──────────────────────────────────────────────────────────────────
if (!isPost()) redirect($bp . '/admin/dashboard.php?tab=services');
verifyCsrf();

$action      = $_POST['action']      ?? '';
$id          = (int)($_POST['id']    ?? 0);
$title       = trim($_POST['title']       ?? '');
$icon        = trim($_POST['icon']        ?? 'fa-code');
$description = trim($_POST['description'] ?? '');
$sort_order  = (int)($_POST['sort_order'] ?? 0);

if (mb_strlen($title) < 2) {
    redirect($bp . '/admin/dashboard.php?tab=services&error=' . urlencode('Service title is required.'));
}

$pdo = getPDO();

if ($action === 'create') {
    $pdo->prepare(
        'INSERT INTO services (icon, title, description, sort_order) VALUES (?,?,?,?)'
    )->execute([$icon, $title, $description, $sort_order]);
    redirect($bp . '/admin/dashboard.php?tab=services&success=' . urlencode('Service added.'));

} elseif ($action === 'update' && $id > 0) {
    $pdo->prepare(
        'UPDATE services SET icon=?, title=?, description=?, sort_order=? WHERE id=?'
    )->execute([$icon, $title, $description, $sort_order, $id]);
    redirect($bp . '/admin/dashboard.php?tab=services&success=' . urlencode('Service updated.'));
}

redirect($bp . '/admin/dashboard.php?tab=services');
