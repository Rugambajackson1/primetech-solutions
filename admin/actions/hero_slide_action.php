<?php
/**
 * Hero Slide CRUD — create, update, delete, toggle active.
 */
require_once __DIR__ . '/../../admin/auth_check.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';

$bp        = getBasePath();
$uploadDir = __DIR__ . '/../../uploads/hero/';

/* ── DELETE / TOGGLE via GET ─────────────────────────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    $id     = (int)($_GET['id'] ?? 0);
    $token  = $_GET['_csrf'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        redirect($bp . '/admin/dashboard.php?tab=hero&error=' . urlencode('Invalid request.'));
    }

    $pdo = getPDO();

    if ($action === 'delete' && $id > 0) {
        $row = $pdo->prepare('SELECT image FROM hero_slides WHERE id = ?');
        $row->execute([$id]);
        $old = $row->fetchColumn();
        if ($old && file_exists($uploadDir . $old)) @unlink($uploadDir . $old);
        $pdo->prepare('DELETE FROM hero_slides WHERE id = ?')->execute([$id]);
        redirect($bp . '/admin/dashboard.php?tab=hero&success=' . urlencode('Slide deleted.'));
    }

    if ($action === 'toggle' && $id > 0) {
        $pdo->prepare('UPDATE hero_slides SET is_active = NOT is_active WHERE id = ?')->execute([$id]);
        redirect($bp . '/admin/dashboard.php?tab=hero&success=' . urlencode('Slide visibility updated.'));
    }

    redirect($bp . '/admin/dashboard.php?tab=hero');
}

/* ── POST ────────────────────────────────────────────────────────────────── */
if (!isPost()) redirect($bp . '/admin/dashboard.php?tab=hero');
verifyCsrf();

$action     = filter_input(INPUT_POST, 'action',     FILTER_SANITIZE_SPECIAL_CHARS) ?? '';
$id         = (int)($_POST['id'] ?? 0);
$heading    = trim(filter_input(INPUT_POST, 'heading',    FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$subheading = trim(filter_input(INPUT_POST, 'subheading', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$body       = trim(filter_input(INPUT_POST, 'body',       FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$btn_label  = trim(filter_input(INPUT_POST, 'btn_label',  FILTER_SANITIZE_SPECIAL_CHARS) ?? 'Our Services');
$btn_url    = trim(filter_input(INPUT_POST, 'btn_url',    FILTER_SANITIZE_SPECIAL_CHARS) ?? '#services');
$btn2_label = trim(filter_input(INPUT_POST, 'btn2_label', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$btn2_url   = trim(filter_input(INPUT_POST, 'btn2_url',   FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$sort_order = (int)($_POST['sort_order'] ?? 0);
$is_active  = isset($_POST['is_active']) ? 1 : 0;

if (mb_strlen($heading) < 2) {
    redirect($bp . '/admin/dashboard.php?tab=hero&error=' . urlencode('Slide heading is required.'));
}

$pdo       = getPDO();
$imageFile = null;

if (!empty($_FILES['image']['name'])) {
    $err = validateImage($_FILES['image']);
    if ($err) {
        redirect($bp . '/admin/dashboard.php?tab=hero&error=' . urlencode($err));
    }
    $imageFile = saveUploadedImage($_FILES['image'], $uploadDir);
    if (!$imageFile) {
        redirect($bp . '/admin/dashboard.php?tab=hero&error=' . urlencode('Image upload failed.'));
    }
}

if ($action === 'create') {
    $pdo->prepare(
        'INSERT INTO hero_slides (heading, subheading, body, btn_label, btn_url, btn2_label, btn2_url, image, sort_order, is_active)
         VALUES (?,?,?,?,?,?,?,?,?,?)'
    )->execute([$heading, $subheading, $body, $btn_label, $btn_url,
                $btn2_label ?: null, $btn2_url ?: null, $imageFile, $sort_order, $is_active]);
    redirect($bp . '/admin/dashboard.php?tab=hero&success=' . urlencode('Slide added successfully.'));

} elseif ($action === 'update' && $id > 0) {
    if ($imageFile) {
        $stmt = $pdo->prepare('SELECT image FROM hero_slides WHERE id = ?');
        $stmt->execute([$id]);
        $oldImg = $stmt->fetchColumn();
        if ($oldImg && file_exists($uploadDir . $oldImg)) @unlink($uploadDir . $oldImg);
        $pdo->prepare(
            'UPDATE hero_slides SET heading=?,subheading=?,body=?,btn_label=?,btn_url=?,btn2_label=?,btn2_url=?,image=?,sort_order=?,is_active=? WHERE id=?'
        )->execute([$heading, $subheading, $body, $btn_label, $btn_url,
                    $btn2_label ?: null, $btn2_url ?: null, $imageFile, $sort_order, $is_active, $id]);
    } else {
        $pdo->prepare(
            'UPDATE hero_slides SET heading=?,subheading=?,body=?,btn_label=?,btn_url=?,btn2_label=?,btn2_url=?,sort_order=?,is_active=? WHERE id=?'
        )->execute([$heading, $subheading, $body, $btn_label, $btn_url,
                    $btn2_label ?: null, $btn2_url ?: null, $sort_order, $is_active, $id]);
    }
    redirect($bp . '/admin/dashboard.php?tab=hero&success=' . urlencode('Slide updated successfully.'));
}

redirect($bp . '/admin/dashboard.php?tab=hero');
