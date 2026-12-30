<?php
/**
 * Contact Info Save - upsert the single contact_info row.
 */
require_once __DIR__ . '/../../admin/auth_check.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';

$bp = getBasePath();

if (!isPost()) redirect($bp . '/admin/dashboard.php?tab=contact');
verifyCsrf();

$id         = (int)($_POST['id']         ?? 0);
$phone      = trim($_POST['phone']       ?? '');
$email      = trim($_POST['email']       ?? '');
$address    = trim($_POST['address']     ?? '');
$map_embed  = trim($_POST['map_embed']   ?? '');
$whatsapp   = trim($_POST['whatsapp']    ?? '');
$x_username = trim($_POST['x_username'] ?? '');

$pdo = getPDO();

if ($id > 0) {
    $pdo->prepare(
        'UPDATE contact_info SET phone=?, email=?, address=?, map_embed=?, whatsapp=?, x_username=? WHERE id=?'
    )->execute([$phone, $email, $address, $map_embed, $whatsapp, $x_username, $id]);
} else {
    $pdo->prepare(
        'INSERT INTO contact_info (phone, email, address, map_embed, whatsapp, x_username)
         VALUES (?,?,?,?,?,?)'
    )->execute([$phone, $email, $address, $map_embed, $whatsapp, $x_username]);
}

redirect($bp . '/admin/dashboard.php?tab=contact&success=' . urlencode('Contact info saved successfully.'));
