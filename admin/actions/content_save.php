<?php
/**
 * Site Content Save - upsert a site_content section.
 */
require_once __DIR__ . '/../../admin/auth_check.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/helpers.php';

$bp = getBasePath();

if (!isPost()) redirect($bp . '/admin/dashboard.php?tab=content');
verifyCsrf();

$section  = trim($_POST['section']  ?? '');
$title    = trim($_POST['title']    ?? '');
$subtitle = trim($_POST['subtitle'] ?? '');
$body     = trim($_POST['body']     ?? '');

$allowed = ['hero', 'about_who', 'about_what'];
if (!in_array($section, $allowed, true) || mb_strlen($title) < 1) {
    redirect($bp . '/admin/dashboard.php?tab=content&error=' . urlencode('Invalid data.'));
}

$pdo = getPDO();
$pdo->prepare(
    'INSERT INTO site_content (section, title, subtitle, body)
     VALUES (?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE title = VALUES(title), subtitle = VALUES(subtitle), body = VALUES(body)'
)->execute([$section, $title, $subtitle, $body]);

redirect($bp . '/admin/dashboard.php?tab=content&success=' . urlencode('Content saved successfully.'));
