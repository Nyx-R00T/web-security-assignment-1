<?php
// MySQL Database Connection using PDO (prepared statements & exceptions enabled)
declare(strict_types=1);

$dbHost = '127.0.0.1';
$dbName = 'web_sec_lab';
$dbUser = 'root';
$dbPass = ''; // Default empty password in XAMPP; update for WAMP/LAMP if configured
$dbCharset = 'utf8mb4';

$dsn = "mysql:host=$dbHost;dbname=$dbName;charset=$dbCharset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    die(
        "Database connection failed: " . htmlspecialchars($e->getMessage()) .
        "<br>Ensure MySQL is running and import <code>database.sql</code> first."
    );
}

/**
 * Seeds default demo accounts on first run if the users table is empty.
 */
function ensureDemoUsers(PDO $pdo): void {
    $count = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    if ($count === 0) {
        $stmt = $pdo->prepare(
            "INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :p, :r)"
        );
        $stmt->execute([
            ':u' => 'alice',
            ':e' => 'alice@example.com',
            ':p' => password_hash('Password123!', PASSWORD_DEFAULT),
            ':r' => 'student',
        ]);
        $stmt->execute([
            ':u' => 'admin',
            ':e' => 'admin@example.com',
            ':p' => password_hash('AdminPass123!', PASSWORD_DEFAULT),
            ':r' => 'admin',
        ]);
    }
}
