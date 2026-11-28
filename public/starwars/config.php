<?php
/**
 * Database Configuration File
 * Contains database connection parameters and establishes connection
 */
// Database connection parameters
$host = "db";
$user = "cis047_user";
$pass = "cis047_password";
$dbname = "StarWars";

// Error reporting for development (remove or modify for production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/**
 * Function to create database connection
 * Returns PDO object for database operations
 */
function getDbConnection() {
    global $host, $user, $pass, $dbname;
    
    try {
        // Create PDO instance with error mode set to exceptions
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch(PDOException $e) {
        // Log error and display user-friendly message
        error_log("Database Connection Error: " . $e->getMessage());
        die("Database connection failed. Please try again later.");
    }
}

/**
 * Function to safely escape and validate input values
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>