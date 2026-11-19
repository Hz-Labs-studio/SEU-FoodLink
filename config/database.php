<?php
/**
 * SEU FoodLink - Database Configuration
 * 
 * Auto-detects environment:
 * 1. Docker container (host: 'db', port: 3306, seu_user/seu_pass)
 * 2. Host connecting to Docker container (127.0.0.1:3307, seu_user/seu_pass)
 * 3. Standard XAMPP environment (localhost:3306, root, empty password)
 */

$isDockerContainer = file_exists('/.dockerenv') || getenv('DOCKER_ENV');

// Allow environment variable overrides
$dbHost = getenv('DB_HOST') ?: ($isDockerContainer ? 'db' : '127.0.0.1');
$dbPort = getenv('DB_PORT') ?: ($isDockerContainer ? '3306' : '3306');
$dbName = getenv('DB_NAME') ?: 'seu_foodlink';
$dbUser = getenv('DB_USER') ?: ($isDockerContainer ? 'seu_user' : 'root');
$dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : ($isDockerContainer ? 'seu_pass' : '');

$pdo = null;

// Connection attempts list
$attempts = [
    // Primary config
    [
        'host' => $dbHost,
        'port' => $dbPort,
        'name' => $dbName,
        'user' => $dbUser,
        'pass' => $dbPass
    ],
    // XAMPP default fallback (localhost:3306, root, "")
    [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'seu_foodlink',
        'user' => 'root',
        'pass' => ''
    ],
    // Docker exposed port fallback on host (127.0.0.1:3307, seu_user, seu_pass)
    [
        'host' => '127.0.0.1',
        'port' => '3307',
        'name' => 'seu_foodlink',
        'user' => 'seu_user',
        'pass' => 'seu_pass'
    ],
    // Docker exposed port root fallback on host (127.0.0.1:3307, root, root)
    [
        'host' => '127.0.0.1',
        'port' => '3307',
        'name' => 'seu_foodlink',
        'user' => 'root',
        'pass' => 'root'
    ]
];

$lastException = null;

foreach ($attempts as $conn) {
    try {
        $dsn = "mysql:host={$conn['host']};port={$conn['port']};dbname={$conn['name']};charset=utf8mb4";
        $pdo = new PDO($dsn, $conn['user'], $conn['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 2,
        ]);
        break; // Connected successfully!
    } catch (PDOException $e) {
        $lastException = $e;
        continue;
    }
}

if (!$pdo) {
    error_log("Database connection failed: " . ($lastException ? $lastException->getMessage() : 'Unknown error'));
    // Do not crash with plain die if called during include, but provide helpful error
    if (!defined('DB_SUPPRESS_ERROR')) {
        die("<h3>Database Connection Error</h3><p>Could not connect to the database. Please ensure your XAMPP MySQL or Docker MySQL service is running and the <code>seu_foodlink</code> database has been created and imported.</p><p><small>" . htmlspecialchars($lastException ? $lastException->getMessage() : '') . "</small></p>");
    }
}
