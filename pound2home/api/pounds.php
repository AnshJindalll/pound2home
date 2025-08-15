<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../models/Pound.php';

try {
    $pound = new Pound();
    
    if (isset($_GET['lat']) && isset($_GET['lng'])) {
        // Get nearby pounds
        $lat = floatval($_GET['lat']);
        $lng = floatval($_GET['lng']);
        $radius = isset($_GET['radius']) ? intval($_GET['radius']) : 50;
        
        $pounds = $pound->getNearby($lat, $lng, $radius);
    } else {
        // Get all pounds
        $pounds = $pound->getAll();
    }
    
    echo json_encode($pounds);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch pounds: ' . $e->getMessage()]);
}
?>
