<?php
/**
 * Application Configuration
 * Contains general application settings and security configurations
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Application settings
define('APP_NAME', 'Book Lending Log CMS');
define('APP_VERSION', '1.0.0');

// Base path detection - automatically detect project folder name
// Get the script that's currently executing (not this config file)
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
// Get the directory of the executing script
$basePath = dirname($scriptName);
// Normalize: remove './' and ensure it starts with '/'
$basePath = '/' . ltrim(str_replace('\\', '/', $basePath), '/');
// Remove trailing slash
$basePath = rtrim($basePath, '/');
// If basePath is just '/', set it to empty (root installation)
if ($basePath === '/') {
    $basePath = '';
}

// Set APP_URL based on detected base path
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
// Remove port if present (e.g., localhost:8080 -> localhost)
$host = preg_replace('/:\d+$/', '', $host);
define('APP_URL', $protocol . '://' . $host . $basePath);
define('BASE_PATH', $basePath);

// Security settings
define('PASSWORD_MIN_LENGTH', 6);
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds

// Date and time settings
define('DEFAULT_TIMEZONE', 'UTC');
date_default_timezone_set(DEFAULT_TIMEZONE);

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database configuration
require_once __DIR__ . '/database.php';

/**
 * Security helper functions
 */
class Security {
    
    /**
     * Hash password using PHP's password_hash function
     * @param string $password
     * @return string
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }
    
    /**
     * Verify password against hash
     * @param string $password
     * @param string $hash
     * @return bool
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Sanitize input data
     * @param string $data
     * @return string
     */
    public static function sanitizeInput($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        return $data;
    }
    
    /**
     * Validate email format
     * @param string $email
     * @return bool
     */
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Generate CSRF token
     * @return string
     */
    public static function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Verify CSRF token
     * @param string $token
     * @return bool
     */
    public static function verifyCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Check if user is logged in
     * @return bool
     */
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']) && isset($_SESSION['username']);
    }
    
    /**
     * Require login (redirect to login page if not logged in)
     */
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('Location: login.php');
            exit();
        }
        
        // Check session timeout
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
            session_destroy();
            header('Location: login.php?timeout=1');
            exit();
        }
        
        $_SESSION['last_activity'] = time();
    }
    
    /**
     * Logout user
     */
    public static function logout() {
        session_destroy();
        header('Location: login.php');
        exit();
    }
}

/**
 * Utility functions
 */
class Utils {
    
    /**
     * Format date for display
     * @param string $date
     * @param string $format
     * @return string
     */
    public static function formatDate($date, $format = 'Y-m-d') {
        if (empty($date) || $date === '0000-00-00') {
            return '';
        }
        return date($format, strtotime($date));
    }
    
    /**
     * Calculate days between two dates
     * @param string $date1
     * @param string $date2
     * @return int
     */
    public static function daysBetween($date1, $date2) {
        $datetime1 = new DateTime($date1);
        $datetime2 = new DateTime($date2);
        $interval = $datetime1->diff($datetime2);
        return $interval->days;
    }
    
    /**
     * Check if a date is overdue
     * @param string $due_date
     * @return bool
     */
    public static function isOverdue($due_date) {
        return strtotime($due_date) < strtotime(date('Y-m-d'));
    }
    
    /**
     * Get status badge class for CSS styling
     * @param string $status
     * @return string
     */
    public static function getStatusClass($status) {
        switch ($status) {
            case 'pending':
                return 'status-pending';
            case 'returned':
                return 'status-returned';
            case 'overdue':
                return 'status-overdue';
            default:
                return 'status-default';
        }
    }
}
?>

