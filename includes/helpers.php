<?php
/**
 * Shared helper functions — PrimeTech Solutions
 */

/** Sanitise output for HTML context. */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Generate (or fetch existing) CSRF token for the current session. */
function csrfToken(): string {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Verify CSRF token from POST. Dies with 403 on failure. */
function verifyCsrf(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $token = $_POST['_csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die('Invalid CSRF token.');
    }
}

/** Render a hidden CSRF input field. */
function csrfField(): string {
    return '<input type="hidden" name="_csrf" value="' . e(csrfToken()) . '">';
}

/** Redirect to a URL. */
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

/** Check if current request is POST. */
function isPost(): bool {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/** Return JSON and exit. */
function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/** Validate uploaded image: type, size, extension. Returns error string or null. */
function validateImage(array $file, int $maxBytes = 2_097_152): ?string {
    $allowed = ['image/jpeg', 'image/png'];
    $exts    = ['jpg', 'jpeg', 'png'];
    if ($file['error'] !== UPLOAD_ERR_OK) return 'Upload error code ' . $file['error'];
    if ($file['size'] > $maxBytes) return 'File exceeds ' . round($maxBytes / 1048576, 1) . ' MB limit.';
    $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $exts, true)) return 'Invalid file extension. Allowed: ' . implode(', ', $exts);
    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, $allowed, true)) return 'Invalid file type: ' . $mime;
    return null;
}

/** Save uploaded image to a directory, return relative path or null on failure. */
function saveUploadedImage(array $file, string $dir): ?string {
    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = 'img_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $dest     = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) return null;
    return $filename;
}

/** Format a datetime string for display. */
function formatDate(string $dt, string $format = 'M j, Y g:i A'): string {
    return (new DateTime($dt))->format($format);
}

/** Truncate text to a word boundary. */
function truncate(string $text, int $limit = 120): string {
    if (mb_strlen($text) <= $limit) return $text;
    return mb_substr($text, 0, $limit) . '…';
}

/**
 * Compute the web-root base path (e.g. /primetech) from any file depth.
 * Pass __FILE__ from the calling script.
 */
function getBasePath(): string {
    // Find the project root: the directory that contains index.php
    $projectRoot = realpath(__DIR__ . '/..');
    $docRoot     = realpath($_SERVER['DOCUMENT_ROOT']);
    if ($projectRoot && $docRoot) {
        $rel = str_replace('\\', '/', substr($projectRoot, strlen($docRoot)));
        return rtrim($rel, '/');
    }
    // Fallback: derive from SCRIPT_NAME
    $parts = explode('/', trim($_SERVER['SCRIPT_NAME'], '/'));
    return '/' . $parts[0];
}
