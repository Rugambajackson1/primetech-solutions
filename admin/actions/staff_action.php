<?php
/**
 * Staff CRUD Actions: create, update, delete.
 */
require_once __DIR__ . '/../../admin/auth_check.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';

$bp        = getBasePath();
$uploadDir = __DIR__ . '/../../uploads/staff/';

// ── DELETE via GET ────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    $id     = (int)($_GET['id'] ?? 0);
    $token  = $_GET['_csrf'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        redirect($bp . '/admin/dashboard.php?tab=staff&error=' . urlencode('Invalid request.'));
    }
    if ($action === 'delete' && $id > 0) {
        $pdo  = getPDO();
        $row  = $pdo->prepare('SELECT image FROM staff WHERE id = ?');
        $row->execute([$id]);
        $old  = $row->fetchColumn();
        if ($old && file_exists($uploadDir . $old)) @unlink($uploadDir . $old);
        $pdo->prepare('DELETE FROM staff WHERE id = ?')->execute([$id]);
        redirect($bp . '/admin/dashboard.php?tab=staff&success=' . urlencode('Staff member deleted.'));
    }
    redirect($bp . '/admin/dashboard.php?tab=staff');
}

// ── POST ──────────────────────────────────────────────────────────────────
if (!isPost()) redirect($bp . '/admin/dashboard.php?tab=staff');
verifyCsrf();

$action     = $_POST['action']      ?? '';
$id         = (int)($_POST['id']    ?? 0);
$full_name  = trim($_POST['full_name']   ?? '');
$role       = trim($_POST['role']        ?? '');
$sort_order = (int)($_POST['sort_order'] ?? 0);

if (mb_strlen($full_name) < 2 || mb_strlen($role) < 2) {
    redirect($bp . '/admin/dashboard.php?tab=staff&error=' . urlencode('Name and role are required.'));
}

$pdo       = getPDO();
$imageFile = null;

// Handle image upload
if (!empty($_FILES['image']['name'])) {
    $err = validateImage($_FILES['image']);
    if ($err) {
        redirect($bp . '/admin/dashboard.php?tab=staff&error=' . urlencode($err));
    }
    $imageFile = saveUploadedImage($_FILES['image'], $uploadDir);
    if (!$imageFile) {
        redirect($bp . '/admin/dashboard.php?tab=staff&error=' . urlencode('Image upload failed.'));
    }
}

if ($action === 'create') {
    $pdo->prepare(
        'INSERT INTO staff (full_name, role, image, sort_order) VALUES (?, ?, ?, ?)'
    )->execute([$full_name, $role, $imageFile, $sort_order]);
    redirect($bp . '/admin/dashboard.php?tab=staff&success=' . urlencode('Staff member added.'));

} elseif ($action === 'update' && $id > 0) {
    if ($imageFile) {
        // Remove old image
        $stmt = $pdo->prepare('SELECT image FROM staff WHERE id = ?');
        $stmt->execute([$id]);
        $oldImg = $stmt->fetchColumn();
        if ($oldImg && file_exists($uploadDir . $oldImg)) @unlink($uploadDir . $oldImg);

        $pdo->prepare(
            'UPDATE staff SET full_name=?, role=?, image=?, sort_order=? WHERE id=?'
        )->execute([$full_name, $role, $imageFile, $sort_order, $id]);
    } else {
        $pdo->prepare(
            'UPDATE staff SET full_name=?, role=?, sort_order=? WHERE id=?'
        )->execute([$full_name, $role, $sort_order, $id]);
    }
    redirect($bp . '/admin/dashboard.php?tab=staff&success=' . urlencode('Staff member updated.'));
}

redirect($bp . '/admin/dashboard.php?tab=staff');
