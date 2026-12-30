<?php
/**
 * Admin session guard - include at the top of every protected admin page.
 */
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['admin_id'])) {
    // Compute login URL dynamically so it works in any folder
    $projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
    $docRoot     = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
    $basePath    = rtrim(substr($projectRoot, strlen($docRoot)), '/');
    header('Location: ' . $basePath . '/admin/login.php');
    exit;
}
