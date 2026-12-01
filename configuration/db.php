<?php
// Database connection settings (XAMPP defaults)
$host = "localhost";
$dbname = "rockview_db";
$dbuser = "root";
$dbpass = "";   // XAMPP's root user has no password by default

// Turn on exceptions so database errors are easy to catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $dbuser, $dbpass, $dbname);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    // Friendly message instead of a raw error (presentation question 19)
    die("Could not connect to the database. Please make sure MySQL is running in XAMPP and that the database 'rockview_db' exists.");
}
