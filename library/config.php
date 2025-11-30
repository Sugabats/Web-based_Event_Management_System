<?php
// ==========================================
// CONFIGURATION FILE — asilo-elondo
// Database connection + site constants
// ==========================================

// Show all PHP errors (for debugging during development)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==========================================
// DATABASE CONNECTION SETTINGS
// ==========================================
$dbHost = 'localhost';
$dbUser = 'root';                // Default XAMPP user
$dbPass = '';                    // Empty unless you set a MySQL password
$dbName = 'db_event_management'; // ✅ your database name

// ==========================================
// WEBSITE / PROJECT INFO
// ==========================================
$site_title = 'Web-based Event Management System with SMS Notification';
$email_id   = 'asilo.elondo@yourdomain.com';

// ==========================================
// PATH CONFIGURATION
// ==========================================

// Full file path of this file
$thisFile = str_replace('\\', '/', __FILE__);
// The root path of your local server (htdocs)
$docRoot  = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);

// Build web and server root dynamically
$webRoot  = str_replace(array($docRoot, 'library/config.php'), '', $thisFile);
$srvRoot  = str_replace('library/config.php', '', $thisFile);

define('WEB_ROOT', $webRoot);
define('SRV_ROOT', $srvRoot);

// ==========================================
// DATABASE CONNECTION
// ==========================================
// This file should set up $conn and dbQuery/dbFetch helpers
require_once 'database.php';
require_once 'common.php';

// ==========================================
// SMS helper using ESP32 (same style as tricycle project)
// ==========================================

function sendSMS($phone, $message, $espIP = "192.168.43.44") {
    $url = "http://$espIP/send_sms?phone=" . urlencode($phone) . "&message=" . urlencode($message);

    $context = stream_context_create([
        'http' => [
            'method'  => 'GET',
            'timeout' => 25,          // ⬅️ increase to 20–30 seconds
        ]
    ]);

    $response = file_get_contents($url, false, $context);

    if ($response === false) {
        $err = error_get_last();
        error_log("Failed to contact ESP32 at $url. PHP error: " . ($err['message'] ?? 'unknown'));
        return "Failed to send SMS";
    }

    return $response;
}
