<?php
require_once 'config/database.php';

echo "<h2>Database Setup</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();
    echo "✅ Database connection successful<br>";
    
    // Check if tables exist
    $tables = ['pounds', 'dogs', 'adoption_requests'];
    foreach ($tables as $table) {
        $result = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='$table'");
        if ($result->fetch()) {
            echo "✅ Table '$table' exists<br>";
        } else {
            echo "❌ Table '$table' missing<br>";
        }
    }
    
    // Count records
    foreach ($tables as $table) {
        try {
            $result = $db->query("SELECT COUNT(*) FROM $table");
            $count = $result->fetchColumn();
            echo "📊 Table '$table' has $count records<br>";
        } catch (Exception $e) {
            echo "❌ Error counting $table: " . $e->getMessage() . "<br>";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
    echo "Make sure the current directory is writable for SQLite database file<br>";
}
?>

<a href="index.html">Go to Homepage</a>
