<?php
/**
 * error.php
 * Generic error page for displaying user-friendly error messages
 */

// Get error message if available
$errorMessage = isset($e) ? $e->getMessage() : "An unknown error occurred.";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error - Star Wars Database</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .error-container {
            background-color: #f2dede;
            color: #a94442;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
            border: 1px solid #ebccd1;
        }
        h1 {
            color: #a94442;
        }
        .back-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #0066cc;
            color: white;
            text-decoration: none;
            border-radius: 3px;
        }
        .back-button:hover {
            background-color: #0055aa;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1>Error</h1>
        <p><?php echo htmlspecialchars($errorMessage); ?></p>
        <p>Please try again or contact the administrator if the problem persists.</p>
    </div>
    
    <a href="view.php" class="back-button">Back to Films</a>
</body>
</html>
