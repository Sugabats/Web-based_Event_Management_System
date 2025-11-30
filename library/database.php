<?php
/**
 * database.php
 * Centralized database connection and helper functions
 * for Web-based Event Management System with SMS Notification
 */

 // Ensure config.php is loaded
require_once 'config.php';

// ---------------------------------------------
// DATABASE CONNECTION
// ---------------------------------------------
global $dbHost, $dbUser, $dbPass, $dbName;

$conn = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);

// Connection check
if (!$conn) {
    die('❌ Database connection failed: ' . mysqli_connect_error());
}

// ---------------------------------------------
// DATABASE HELPER FUNCTIONS
// ---------------------------------------------

/**
 * Execute a MySQL query.
 * @param string $sql
 * @return mysqli_result|false
 */
function dbQuery($sql) {
    global $conn;
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        die("Database Query Error: " . mysqli_error($conn) . "<br>SQL: " . htmlspecialchars($sql));
    }
    return $result;
}

/**
 * Fetch an associative array from a result set.
 * @param mysqli_result $result
 * @return array|null
 */
function dbFetchAssoc($result) {
    return mysqli_fetch_assoc($result);
}

/**
 * Get number of rows in a result set.
 * @param mysqli_result $result
 * @return int
 */
function dbNumRows($result) {
    return mysqli_num_rows($result);
}

/**
 * Get the ID of the last inserted record.
 * @return int|string
 */
function dbInsertId() {
    global $conn;
    return mysqli_insert_id($conn);
}

/**
 * Escape a string for safe SQL queries (optional use).
 * @param string $value
 * @return string
 */
function dbEscape($value) {
    global $conn;
    return mysqli_real_escape_string($conn, $value);
}
?>
