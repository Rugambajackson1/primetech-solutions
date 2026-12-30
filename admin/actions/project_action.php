<?php
/**
 * Project CRUD Actions: create, update, delete.
 */
require_once __DIR__ . '/../../admin/auth_check.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';

$bp        = getBasePath();
$uploadDir = __DIR__ . '/../../uploads/projects/';

// ── DELETE via GET ────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    $id     = (int)($_GET['id'] ?? 0);
    $token  = $_GET['_csrf'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        redirect($bp . '/admin/dashboard.php?tab=projects&error=' . urlencode('Invalid request.'));
    }
    if ($action === 'delete' && $id > 0) {
        $pdo = getPDO();
        $row = $pdo->prepare('SELECT image FROM projects WHERE id = ?');
        $row->execute([$id]);
        $old = $row->fetchColumn();
        if ($old && file_exists($uploadDir . $old)) @unlink($uploadDir . $old);
        $pdo->prepare('DELETE FROM projects WHERE id = ?')->execute([$id]);
        redirect($bp . '/admin/dashboard.php?tab=projects&success=' . urlencode('Project deleted.'));
    }
    redirect($bp . '/admin/dashboard.php?tab=projects');
}

// ── POST ──────────────────────────────────────────────────────────────────
if (!isPost()) redirect($bp . '/admin/dashboard.php?tab=projects');
verifyCsrf();

$action      = $_POST['action']      ?? '';
$id          = (int)($_POST['id']    ?? 0);
$title       = trim($_POST['title']       ?? '');
$category    = trim($_POST['category']    ?? '');
$description = trim($_POST['description'] ?? '');
$url         = trim($_POST['url']         ?? '');
$sort_order  = (int)($_POST['sort_order'] ?? 0);

if (mb_strlen($title) < 2) {
    redirect($bp . '/admin/dashboard.php?tab=projects&error=' . urlencode('Project title is required.'));
}

$pdo       = getPDO();
$imageFile = null;

if (!empty($_FILES['image']['name'])) {
    $err = validateImage($_FILES['image']);
    if ($err) {
        redirect($bp . '/admin/dashboard.php?tab=projects&error=' . urlencode($err));
    }
    $imageFile = saveUploadedImage($_FILES['image'], $uploadDir);
    if (!$imageFile) {
        redirect($bp . '/admin/dashboard.php?tab=projects&error=' . urlencode('Image upload failed.'));
    }
}

if ($action === 'create') {
    $pdo->prepare(
        'INSERT INTO projects (title, category, description, image, url, sort_order)
         VALUES (?,?,?,?,?,?)'
    )->execute([$title, $category, $description, $imageFile, $url ?: null, $sort_order]);
    redirect($bp . '/admin/dashboard.php?tab=projects&success=' . urlencode('Project added.'));

} elseif ($action === 'update' && $id > 0) {
    if ($imageFile) {
        $stmt = $pdo->prepare('SELECT image FROM projects WHERE id = ?');
        $stmt->execute([$id]);
        $oldImg = $stmt->fetchColumn();
        if ($oldImg && file_exists($uploadDir . $oldImg)) @unlink($uploadDir . $oldImg);
        $pdo->prepare(
            'UPDATE projects SET title=?, category=?, description=?, image=?, url=?, sort_order=? WHERE id=?'
        )->execute([$title, $category, $description, $imageFile, $url ?: null, $sort_order, $id]);
    } else {
        $pdo->prepare(
            'UPDATE projects SET title=?, category=?, description=?, url=?, sort_order=? WHERE id=?'
        )->execute([$title, $category, $description, $url ?: null, $sort_order, $id]);
    }
    redirect($bp . '/admin/dashboard.php?tab=projects&success=' . urlencode('Project updated.'));
}

redirect($bp . '/admin/dashboard.php?tab=projects');
