<?php
/**
 * Database Configuration File
 * Handles database connection using MySQLi with both OOP and prepared statements
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cybersecurity_portal');

// Create connection using MySQLi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("<div style='color: #00ff00; background: #000; padding: 20px; font-family: monospace;'>
         ❌ Connection Failed: " . htmlspecialchars($conn->connect_error) . "</div>");
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");

// Enable error reporting for development
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/**
 * Sanitize user input to prevent XSS and SQL injection
 * @param string $data - Raw input data
 * @return string - Sanitized data
 */
function sanitize_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $conn->real_escape_string($data);
}

/**
 * Validate email format
 * @param string $email - Email to validate
 * @return boolean - True if valid, false otherwise
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Execute prepared statement safely
 * @param string $query - SQL query with ? placeholders
 * @param array $params - Parameters to bind
 * @param string $types - Type string (e.g., 'ssi')
 * @return mysqli_result - Query result
 */
function execute_query($query, $params = [], $types = '') {
    global $conn;
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    return $stmt->get_result();
}

/**
 * Close database connection
 */
function close_db() {
    global $conn;
    if ($conn) {
        $conn->close();
    }
}

// Close connection when script ends
register_shutdown_function('close_db');
?>
