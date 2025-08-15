<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../models/Dog.php';

try {
    $dog = new Dog();
    
    $filters = [];
    if (isset($_GET['pound_id'])) {
        $filters['pound_id'] = intval($_GET['pound_id']);
    }
    if (isset($_GET['size'])) {
        $filters['size'] = $_GET['size'];
    }
    if (isset($_GET['sex'])) {
        $filters['sex'] = $_GET['sex'];
    }
    
    $dogs = $dog->getAll($filters);
    
    // Apply limit if specified
    if (isset($_GET['limit'])) {
        $limit = intval($_GET['limit']);
        $dogs = array_slice($dogs, 0, $limit);
    }
    
    echo json_encode($dogs);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch dogs: ' . $e->getMessage()]);
}
?>
