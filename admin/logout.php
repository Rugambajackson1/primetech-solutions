<?php
/**
 * Admin Logout - destroys session and redirects to login.
 */
require_once __DIR__ . '/../includes/helpers.php';

if (session_status() === PHP_SESSION_NONE) session_start();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

$basePath = getBasePath();
header('Location: ' . $basePath . '/admin/login.php');
exit;
