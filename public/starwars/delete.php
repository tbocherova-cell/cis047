<?php
/**
 * delete.php
 * Handles the deletion of film records using prepared statements
 */

// Include configuration file
require_once('config.php');

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['episode'])) {
    try {
        // Get connection
        $conn = getDbConnection();
        
        // Get and sanitize episode number
        $episode = sanitizeInput($_POST['episode']);
        
        // Validate episode is numeric
        if (!is_numeric($episode)) {
            throw new Exception("Invalid episode number.");
        }
        
        // Verify the film exists before deletion
        $checkStmt = $conn->prepare("SELECT COUNT(*) FROM Films WHERE Episode = :episode");
        $checkStmt->bindParam(':episode', $episode, PDO::PARAM_INT);
        $checkStmt->execute();
        
        if ($checkStmt->fetchColumn() == 0) {
            throw new Exception("Episode $episode does not exist in the database.");
        }
        
        // Prepare delete statement
        $stmt = $conn->prepare("DELETE FROM Films WHERE Episode = :episode");
        
        // Bind parameter
        $stmt->bindParam(':episode', $episode, PDO::PARAM_INT);
        
        // Execute statement
        $stmt->execute();
        
        // Redirect back to main page with success message
        header("Location: view.php?status=deleted");
        exit();
        
    } catch (Exception $e) {
        // Log error
        error_log("Error deleting film: " . $e->getMessage());
        
        // Show error page
        include('error.php');
        exit();
    }
} else {
    // If not a POST request or missing episode, redirect to main page
    header("Location: view.php");
    exit();
}
?>