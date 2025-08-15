<?php
require_once 'config/database.php';

$db = new Database();
$pdo = $db->getConnection();

echo "<h2>🐕 Populating Pound2Home Database</h2>";

try {
    // Read and execute the sample data SQL
    $sql = file_get_contents('scripts/sample_data.sql');
    $statements = explode(';', $sql);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            $pdo->exec($statement);
        }
    }
    
    // Read and execute extended sample data
    if (file_exists('scripts/extended_sample_data.sql')) {
        $sql = file_get_contents('scripts/extended_sample_data.sql');
        $statements = explode(';', $sql);
        
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement)) {
                $pdo->exec($statement);
            }
        }
    }
    
    echo "✅ Sample data populated successfully!<br>";
    echo "<a href='index.html'>🏠 Go to Homepage</a> | ";
    echo "<a href='catalog.php'>🐕 View Dogs</a> | ";
    echo "<a href='staff/login.php'>👨‍💼 Staff Login</a>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
