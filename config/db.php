<?php
/**
 * Database connection — PrimeTech Solutions
 * PDO with UTF-8 (utf8mb4), error exceptions, and no emulated prepares.
 */
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'primetech_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function getPDO(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST, DB_NAME, DB_CHARSET
        );
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            // Show a friendly error in development; mask in production.
            die('<div style="font-family:sans-serif;padding:2rem;color:#c0392b;">
                    <strong>Database connection failed.</strong><br>
                    Please ensure XAMPP MySQL is running and <em>primetech_db</em> exists.<br>
                    <small>' . htmlspecialchars($e->getMessage()) . '</small>
                 </div>');
        }
    }
    return $pdo;
}
