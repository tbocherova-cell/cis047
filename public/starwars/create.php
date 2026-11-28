<?php
/**
 * create.php
 * Handles the creation of new film records
 */

// Include configuration file
require_once('config.php');

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Get connection
        $conn = getDbConnection();
        
        // Get and sanitize form data
        $episode = sanitizeInput($_POST['episode']);
        $title = sanitizeInput($_POST['title']);
        $director = sanitizeInput($_POST['director']);
        $year_released = sanitizeInput($_POST['year_released']);
        
        // Validate data
        if (!is_numeric($episode) || !is_numeric($year_released)) {
            throw new Exception("Episode and Year must be numbers.");
        }
        
        if (empty($title) || empty($director)) {
            throw new Exception("Title and Director cannot be empty.");
        }
        
        // Check if episode already exists
        $checkStmt = $conn->prepare("SELECT COUNT(*) FROM Films WHERE Episode = :episode");
        $checkStmt->bindParam(':episode', $episode, PDO::PARAM_INT);
        $checkStmt->execute();
        
        if ($checkStmt->fetchColumn() > 0) {
            throw new Exception("Episode $episode already exists in the database.");
        }
        
        // Prepare SQL statement using placeholders
        $stmt = $conn->prepare("INSERT INTO Films (Episode, Title, Director, Year_Released) 
                               VALUES (:episode, :title, :director, :year_released)");
        
        // Bind parameters with appropriate types
        $stmt->bindParam(':episode', $episode, PDO::PARAM_INT);
        $stmt->bindParam(':title', $title, PDO::PARAM_STR);
        $stmt->bindParam(':director', $director, PDO::PARAM_STR);
        $stmt->bindParam(':year_released', $year_released, PDO::PARAM_INT);
        
        // Execute statement
        $stmt->execute();
        
        // Redirect back to main page with success message
        header("Location: view.php?status=created");
        exit();
        
    } catch (Exception $e) {
        // Log error
        error_log("Error creating film: " . $e->getMessage());
        
        // Show error page
        include('error.php');
        exit();
    }
} else {
    // If not a POST request, redirect to main page
    header("Location: view.php");
    exit();
}
?>


