<?php
// ====================================================================
// COMPLETE AND CORRECT config.php FILE
// Combines your database credentials with the session, security,
// and language handling logic.
// ====================================================================

// Step 1: Database Connection Details (Using your provided credentials)
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = ''; // No password
$DB_NAME = 'school_management_db';

// Step 2: Create and Check Connection
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
$conn->set_charset("utf8mb4"); // Set charset for Khmer language support

if ($conn->connect_error) {
    // If the database connection fails, stop everything.
    // This is often due to the database not being created or MySQL not running.
    die("Connection failed: " . $conn->connect_error);
}

// Step 3: Start Session
// This must be done before any HTML is outputted.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Step 4: Security Check
// This section protects your internal pages from unauthorized access.
$current_page = basename($_SERVER['PHP_SELF']);
$public_pages = ['login.php', 'register.php'];

// If the user is NOT logged in AND the page they are trying to access is NOT public...
if (!isset($_SESSION['loggedin']) && !in_array($current_page, $public_pages)) {
    // ...redirect them to the login page.
    header("Location: login.php");
    exit();
}

// Step 5: Language Handling
// Set default language if not already set
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}

// Handle language change requests from the URL (e.g., ?lang=kh)
if (isset($_GET['lang'])) {
    $requested_lang = $_GET['lang'];
    if ($requested_lang == 'en' || $requested_lang == 'kh') {
        $_SESSION['lang'] = $requested_lang;
    }
    // Redirect to the same page but without the '?lang=...' part in the URL for a cleaner look.
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

// Step 6: Include the correct language file based on the session
// This file makes the $lang array available to all other pages.
require_once 'lang/' . $_SESSION['lang'] . '.php';
