<?php
/**
 * Message Actions: mark as read, delete.
 * GET-based with CSRF token param.
 */
require_once __DIR__ . '/../../admin/auth_check.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';

$bp     = getBasePath();
$action = $_GET['action'] ?? '';
$id     = (int)($_GET['id'] ?? 0);
$token  = $_GET['_csrf'] ?? '';

// Verify CSRF from query string
if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    redirect($bp . '/admin/dashboard.php?tab=messages&error=' . urlencode('Invalid request.'));
}

$pdo = getPDO();

if ($action === 'read' && $id > 0) {
    $pdo->prepare('UPDATE messages SET is_read = 1 WHERE id = ?')->execute([$id]);
    redirect($bp . '/admin/dashboard.php?tab=messages&success=' . urlencode('Message marked as read.'));

} elseif ($action === 'delete' && $id > 0) {
    $pdo->prepare('DELETE FROM messages WHERE id = ?')->execute([$id]);
    redirect($bp . '/admin/dashboard.php?tab=messages&success=' . urlencode('Message deleted.'));

} else {
    redirect($bp . '/admin/dashboard.php?tab=messages');
}
