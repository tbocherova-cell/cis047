<?php
/**
 * View Films Page
 * Displays all Star Wars films and provides forms for adding, editing, and deleting records
 */

// Include configuration file
require_once('config.php');

// Function to get all films from database
function getAllFilms() {
    try {
        $conn = getDbConnection();
        $stmt = $conn->prepare("SELECT * FROM Films ORDER BY Episode");
        $stmt->execute();
        
        // Fetch all rows as associative array
        $films = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $films;
    } catch(PDOException $e) {
        error_log("Error fetching films: " . $e->getMessage());
        return [];
    }
}

// Get all films
$films = getAllFilms();

// Check for status messages
$statusMessage = '';
if (isset($_GET['status'])) {
    switch($_GET['status']) {
        case 'created':
            $statusMessage = '<div class="success">Record successfully created!</div>';
            break;
        case 'updated':
            $statusMessage = '<div class="success">Record successfully updated!</div>';
            break;
        case 'deleted':
            $statusMessage = '<div class="success">Record successfully deleted!</div>';
            break;
        case 'error':
            $statusMessage = '<div class="error">An error occurred. Please try again.</div>';
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Star Wars Films Database</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        h1, h2 {
            color: #0066cc;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #f5f5f5;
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
        }
        input[type="submit"]:hover {
            background-color: #0055aa;
        }
        .delete-btn {
            background-color: #cc0000 !important;
        }
        .delete-btn:hover {
            background-color: #aa0000 !important;
        }
        .success {
            background-color: #dff0d8;
            color: #3c763d;
            padding: 10px;
            margin: 10px 0;
            border-radius: 3px;
        }
        .error {
            background-color: #f2dede;
            color: #a94442;
            padding: 10px;
            margin: 10px 0;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <h1>Star Wars Films Database</h1>
    
    <?php echo $statusMessage; ?>

    <!-- Form to add a new film -->
    <div class="form-section">
        <h2>Add New Film</h2>
        <form method="post" action="create.php">
            <div class="form-group">
                <label for="episode">Episode:</label>
                <input type="number" id="episode" name="episode" required>
            </div>
            <div class="form-group">
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="director">Director:</label>
                <input type="text" id="director" name="director" required>
            </div>
            <div class="form-group">
                <label for="year_released">Year Released:</label>
                <input type="number" id="year_released" name="year_released" 
                       min="1900" max="2100" required>
            </div>
            <input type="submit" value="Add Film">
        </form>
    </div>

    <!-- List of existing films -->
    <h2>Film Catalog</h2>
    
    <?php if (empty($films)): ?>
        <p>No films found in the database.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Episode</th>
                    <th>Title</th>
                    <th>Director</th>
                    <th>Year</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($films as $film): ?>
                <tr>
                    <td><?php echo htmlspecialchars($film['Episode']); ?></td>
                    <td><?php echo htmlspecialchars($film['Title']); ?></td>
                    <td><?php echo htmlspecialchars($film['Director']); ?></td>
                    <td><?php echo htmlspecialchars($film['Year_Released']); ?></td>
                    <td>
                        <!-- Update form -->
                        <form method="post" action="update.php" style="display:inline;">
                            <input type="hidden" name="episode" value="<?php echo $film['Episode']; ?>">
                            <input type="hidden" name="title" value="<?php echo htmlspecialchars($film['Title']); ?>">
                            <input type="hidden" name="director" value="<?php echo htmlspecialchars($film['Director']); ?>">
                            <input type="hidden" name="year_released" value="<?php echo $film['Year_Released']; ?>">
                            <input type="submit" value="Edit">
                        </form>
                        
                        <!-- Delete form -->
                        <form method="post" action="delete.php" style="display:inline;" 
                              onsubmit="return confirm('Are you sure you want to delete Episode <?php echo $film['Episode']; ?>: <?php echo htmlspecialchars($film['Title']); ?>?');">
                            <input type="hidden" name="episode" value="<?php echo $film['Episode']; ?>">
                            <input type="submit" value="Delete" class="delete-btn">
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
