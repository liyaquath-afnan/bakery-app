<?php
// ── Database Configuration ─────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // ← change to your MySQL username
define('DB_PASS', '');           // ← change to your MySQL password
define('DB_NAME', 'brownie_shop');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;padding:2rem;color:#c0392b;">
                    <h2>Database Connection Failed</h2>
                    <p>Please check your credentials in <code>includes/config.php</code> and ensure MySQL is running.</p>
                    <p><em>' . htmlspecialchars($e->getMessage()) . '</em></p>
                 </div>');
        }
    }
    return $pdo;
}
