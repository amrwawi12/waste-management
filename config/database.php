<?php
/**
 * Database Configuration
 * Update these settings according to your hosting environment
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'waste_management');
define('DB_USER', 'root'); // Change for production
define('DB_PASS', ''); // Change for production
define('DB_CHARSET', 'utf8mb4');

// Application settings
define('UPLOAD_DIR', __DIR__ . '/../uploads/reports/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

// Database connection function
function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $conn = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
    
    return $conn;
}

// Test connection
try {
    getDBConnection();
} catch (Exception $e) {
    error_log("Database connection error: " . $e->getMessage());
}
?>