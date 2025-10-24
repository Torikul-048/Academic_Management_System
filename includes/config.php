<?php
/**
 * Database Configuration File
 * Establishes connection to MySQL database using mysqli
 * SQL Features: mysqli connection, error handling
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'Academic_Management_System');

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");

/**
 * Execute a query and return the result
 * @param string $sql SQL query to execute
 * @param string $types Parameter types (optional)
 * @param array $params Parameters to bind (optional)
 * @return mysqli_result|bool
 */
function executeQuery($sql, $types = null, $params = null) {
    global $conn;
    
    if ($types && $params) {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result();
    } else {
        return $conn->query($sql);
    }
}

/**
 * Execute an insert/update/delete query
 * @param string $sql SQL query
 * @param string $types Parameter types
 * @param array $params Parameters
 * @return bool Success status
 */
function executeUpdate($sql, $types = null, $params = null) {
    global $conn;
    
    if ($types && $params) {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        return $stmt->execute();
    } else {
        return $conn->query($sql);
    }
}

/**
 * Get single row from result
 */
function getSingleRow($sql, $types = null, $params = null) {
    $result = executeQuery($sql, $types, $params);
    return $result ? $result->fetch_assoc() : null;
}

/**
 * Get all rows from result
 */
function getAllRows($sql, $types = null, $params = null) {
    $result = executeQuery($sql, $types, $params);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

/**
 * Sanitize input data
 */
function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(trim($data));
}

/**
 * Get last insert ID
 */
function getLastInsertId() {
    global $conn;
    return $conn->insert_id;
}

/**
 * Begin transaction
 */
function beginTransaction() {
    global $conn;
    $conn->begin_transaction();
}

/**
 * Commit transaction
 */
function commit() {
    global $conn;
    $conn->commit();
}

/**
 * Rollback transaction
 */
function rollback() {
    global $conn;
    $conn->rollback();
}
?>
