<?php
$host = "db";
$user = "cis047_user";
$pass = "cis047_password";
$dbname = "StarWars";

$title = "Star Wars (aka \"A New Hope\")";
$episode = 4;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $mysqli = new mysqli($host, $user, $pass, $dbname);
    $mysqli->set_charset("utf8mb4");

    $stmt = $mysqli->prepare("UPDATE Films SET Title = ? WHERE Episode = ?");
    $stmt->bind_param("si", $title, $episode);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "Film title updated successfully!";
    } else {
        echo "No rows were changed. Episode 4 may already have this title, or the record may be missing.";
    }

    $stmt->close();
    $mysqli->close();
} catch (mysqli_sql_exception $e) {
    error_log("Database update failed: " . $e->getMessage());
    echo "Database update failed. Check your database name, credentials, and Films table.";
}