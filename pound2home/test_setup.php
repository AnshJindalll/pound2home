<?php
// Test setup script for Pound2Home
// This script helps verify that all components are working correctly

require_once 'config/database.php';
require_once 'models/Pound.php';
require_once 'models/Dog.php';
require_once 'models/AdoptionRequest.php';

echo "<h1>Pound2Home - System Test</h1>";
echo "<style>
body { font-family: Arial, sans-serif; margin: 20px; }
.test-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
.success { color: green; }
.error { color: red; }
.info { color: blue; }
</style>";

// Test database connection
echo "<div class='test-section'>";
echo "<h2>Database Connection Test</h2>";
try {
    $db = Database::getInstance()->getConnection();
    echo "<p class='success'>✓ Database connection successful</p>";
    
    // Check if tables exist
    $tables = ['pounds', 'dogs', 'adoption_requests'];
    foreach ($tables as $table) {
        $stmt = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='$table'");
        if ($stmt->fetch()) {
            echo "<p class='success'>✓ Table '$table' exists</p>";
        } else {
            echo "<p class='error'>✗ Table '$table' missing</p>";
        }
    }
} catch (Exception $e) {
    echo "<p class='error'>✗ Database connection failed: " . $e->getMessage() . "</p>";
}
echo "</div>";

// Test Pound model
echo "<div class='test-section'>";
echo "<h2>Pound Model Test</h2>";
try {
    $pounds = Pound::getAll();
    echo "<p class='success'>✓ Found " . count($pounds) . " pounds in database</p>";
    
    if (!empty($pounds)) {
        $firstPound = $pounds[0];
        echo "<p class='info'>Sample pound: " . htmlspecialchars($firstPound['name']) . " at " . htmlspecialchars($firstPound['address']) . "</p>";
    }
} catch (Exception $e) {
    echo "<p class='error'>✗ Pound model test failed: " . $e->getMessage() . "</p>";
}
echo "</div>";

// Test Dog model
echo "<div class='test-section'>";
echo "<h2>Dog Model Test</h2>";
try {
    $dogs = Dog::getAll();
    echo "<p class='success'>✓ Found " . count($dogs) . " dogs in database</p>";
    
    $availableDogs = Dog::getAvailable();
    echo "<p class='success'>✓ " . count($availableDogs) . " dogs are available for adoption</p>";
    
    if (!empty($dogs)) {
        $firstDog = $dogs[0];
        echo "<p class='info'>Sample dog: " . htmlspecialchars($firstDog['name']) . " - " . htmlspecialchars($firstDog['breed']) . "</p>";
    }
} catch (Exception $e) {
    echo "<p class='error'>✗ Dog model test failed: " . $e->getMessage() . "</p>";
}
echo "</div>";

// Test AdoptionRequest model
echo "<div class='test-section'>";
echo "<h2>Adoption Request Model Test</h2>";
try {
    $requests = AdoptionRequest::getAll();
    echo "<p class='success'>✓ Found " . count($requests) . " adoption requests in database</p>";
    
    if (!empty($requests)) {
        $pendingRequests = array_filter($requests, function($req) { return $req['status'] === 'pending'; });
        echo "<p class='info'>✓ " . count($pendingRequests) . " requests are pending review</p>";
    }
} catch (Exception $e) {
    echo "<p class='error'>✗ Adoption request model test failed: " . $e->getMessage() . "</p>";
}
echo "</div>";

// Test geolocation functionality
echo "<div class='test-section'>";
echo "<h2>Geolocation Test</h2>";
echo "<p class='info'>Testing distance calculation between Austin (30.2672, -97.7431) and Houston (29.7604, -95.3698)</p>";
try {
    $distance = Pound::calculateDistance(30.2672, -97.7431, 29.7604, -95.3698);
    echo "<p class='success'>✓ Distance calculation works: " . round($distance, 2) . " miles</p>";
} catch (Exception $e) {
    echo "<p class='error'>✗ Distance calculation failed: " . $e->getMessage() . "</p>";
}
echo "</div>";

// API endpoint tests
echo "<div class='test-section'>";
echo "<h2>API Endpoint Tests</h2>";
echo "<p class='info'>You can test these endpoints manually:</p>";
echo "<ul>";
echo "<li><a href='api/pounds.php' target='_blank'>api/pounds.php</a> - Should return JSON list of pounds</li>";
echo "<li><a href='api/dogs.php' target='_blank'>api/dogs.php</a> - Should return JSON list of dogs</li>";
echo "<li><a href='api/dogs.php?pound_id=1' target='_blank'>api/dogs.php?pound_id=1</a> - Should return dogs from pound 1</li>";
echo "</ul>";
echo "</div>";

// File structure check
echo "<div class='test-section'>";
echo "<h2>File Structure Check</h2>";
$requiredFiles = [
    'index.html' => 'Homepage with map',
    'catalog.php' => 'Dog catalog page',
    'dog.php' => 'Individual dog profile page',
    'process_adoption_request.php' => 'Adoption request processor',
    'staff/login.php' => 'Staff login page',
    'staff/dashboard.php' => 'Staff dashboard',
    'config/database.php' => 'Database configuration',
    'models/Dog.php' => 'Dog model',
    'models/Pound.php' => 'Pound model',
    'models/AdoptionRequest.php' => 'Adoption request model'
];

foreach ($requiredFiles as $file => $description) {
    if (file_exists($file)) {
        echo "<p class='success'>✓ $file - $description</p>";
    } else {
        echo "<p class='error'>✗ $file - $description (MISSING)</p>";
    }
}
echo "</div>";

echo "<div class='test-section'>";
echo "<h2>Quick Start Guide</h2>";
echo "<ol>";
echo "<li>Run the sample data script: <code>scripts/extended_sample_data.sql</code></li>";
echo "<li>Visit <a href='index.html'>index.html</a> to see the homepage with map</li>";
echo "<li>Browse dogs at <a href='catalog.php'>catalog.php</a></li>";
echo "<li>Staff login at <a href='staff/login.php'>staff/login.php</a> (password: 'rescue123')</li>";
echo "<li>Test adoption requests by clicking 'Request Adoption' on any dog profile</li>";
echo "</ol>";
echo "</div>";

echo "<p><strong>System Status: " . (count($dogs ?? []) > 0 ? "<span class='success'>Ready for Demo!</span>" : "<span class='error'>Needs Setup</span>") . "</strong></p>";
?>
