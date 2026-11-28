<?php
/**
 * update.php
 * Handles the editing and updating of film records
 */

// Include configuration file
require_once('config.php');

// If form submitted with updates
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    try {
        // Get connection
        $conn = getDbConnection();
        
        // Get and sanitize form data
        $episode = sanitizeInput($_POST['episode']);
        $original_episode = sanitizeInput($_POST['original_episode']);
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
        
        // Check if changing episode number to one that already exists
        if ($episode != $original_episode) {
            $checkStmt = $conn->prepare("SELECT COUNT(*) FROM Films WHERE Episode = :episode");
            $checkStmt->bindParam(':episode', $episode, PDO::PARAM_INT);
            $checkStmt->execute();
            
            if ($checkStmt->fetchColumn() > 0) {
                throw new Exception("Cannot change to Episode $episode as it already exists.");
            }
        }
        
        // Prepare update statement
        $stmt = $conn->prepare("UPDATE Films 
                               SET Episode = :episode, 
                                   Title = :title, 
                                   Director = :director, 
                                   Year_Released = :year_released 
                               WHERE Episode = :original_episode");
        
        // Bind parameters
        $stmt->bindParam(':episode', $episode, PDO::PARAM_INT);
        $stmt->bindParam(':title', $title, PDO::PARAM_STR);
        $stmt->bindParam(':director', $director, PDO::PARAM_STR);
        $stmt->bindParam(':year_released', $year_released, PDO::PARAM_INT);
        $stmt->bindParam(':original_episode', $original_episode, PDO::PARAM_INT);
        
        // Execute the update
        $stmt->execute();
        
        // Redirect to main page with success message
        header("Location: view.php?status=updated");
        exit();
        
    } catch (Exception $e) {
        // Log error
        error_log("Error updating film: " . $e->getMessage());
        
        // Show error page
        include('error.php');
        exit();
    }
} 
// If initial form request to show the edit form
else if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the film data from the form
    $episode = isset($_POST['episode']) ? sanitizeInput($_POST['episode']) : '';
    $title = isset($_POST['title']) ? sanitizeInput($_POST['title']) : '';
    $director = isset($_POST['director']) ? sanitizeInput($_POST['director']) : '';
    $year_released = isset($_POST['year_released']) ? sanitizeInput($_POST['year_released']) : '';
} 
else {
    // If not a POST request, redirect to main page
    header("Location: view.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Film - Star Wars Database</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #0066cc;
        }
        .form-section {
            background-color: #f9f9f9;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .form-group {
            margin-bottom: 10px;
        }
        label {
            display: inline-block;
            width: 120px;
        }
        input[type="text"], input[type="number"] {
            padding: 5px;
            width: 250px;
        }
        input[type="submit"] {
            padding: 8px 15px;
            background-color: #0066cc;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            margin-right: 10px;
        }
        input[type="submit"]:hover {
            background-color: #0055aa;
        }
        .cancel-btn {
            padding: 8px 15px;
            background-color: #f2f2f2;
            color: #333;
            border: 1px solid #ddd;
            border-radius: 3px;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>
<body>
    <h1>Edit Film</h1>
    
    <div class="form-section">
        <form method="post" action="update.php">
            <input type="hidden" name="original_episode" value="<?php echo $episode; ?>">
            
            <div class="form-group">
                <label for="episode">Episode:</label>
                <input type="number" id="episode" name="episode" value="<?php echo $episode; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" value="<?php echo $title; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="director">Director:</label>
                <input type="text" id="director" name="director" value="<?php echo $director; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="year_released">Year Released:</label>
                <input type="number" id="year_released" name="year_released" 
                       value="<?php echo $year_released; ?>" min="1900" max="2100" required>
            </div>
            
            <input type="submit" name="update" value="Update Film">
            <a href="view.php" class="cancel-btn">Cancel</a>
        </form>
    </div>
</body>
</html>