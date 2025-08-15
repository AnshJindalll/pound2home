<?php
require_once 'models/AdoptionRequest.php';
require_once 'models/Dog.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Validate required fields
$required_fields = ['dog_id', 'applicant_name', 'applicant_email', 'applicant_phone', 'city', 'home_type'];
$missing_fields = [];

foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        $missing_fields[] = $field;
    }
}

if (!empty($missing_fields)) {
    echo json_encode([
        'success' => false, 
        'message' => 'Missing required fields: ' . implode(', ', $missing_fields)
    ]);
    exit;
}

// Validate email format
if (!filter_var($_POST['applicant_email'], FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

// Validate dog exists and is available
$dog = new Dog();
$dogData = $dog->getById($_POST['dog_id']);

if (!$dogData) {
    echo json_encode(['success' => false, 'message' => 'Dog not found']);
    exit;
}

if ($dogData['status'] !== 'available') {
    echo json_encode(['success' => false, 'message' => 'This dog is no longer available for adoption']);
    exit;
}

// Prepare data for insertion
$adoptionData = [
    'dog_id' => intval($_POST['dog_id']),
    'applicant_name' => trim($_POST['applicant_name']),
    'applicant_email' => trim($_POST['applicant_email']),
    'applicant_phone' => trim($_POST['applicant_phone']),
    'city' => trim($_POST['city']),
    'home_type' => trim($_POST['home_type']),
    'has_kids' => isset($_POST['has_kids']) ? 1 : 0,
    'has_other_pets' => isset($_POST['has_other_pets']) ? 1 : 0,
    'message' => trim($_POST['message'] ?? '')
];

try {
    $adoptionRequest = new AdoptionRequest();
    $success = $adoptionRequest->create($adoptionData);
    
    if ($success) {
        // Update dog status to on_hold
        $dog->updateStatus($_POST['dog_id'], 'on_hold');
        
        // Send email notification (optional - would need SMTP configuration)
        // sendNotificationEmail($adoptionData, $dogData);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Your adoption request has been submitted successfully! The pound will contact you soon.'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to submit adoption request. Please try again.']);
    }
} catch (Exception $e) {
    error_log('Adoption request error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again later.']);
}

// Optional email notification function
function sendNotificationEmail($adoptionData, $dogData) {
    // This would require SMTP configuration
    // For now, just log the notification
    error_log("New adoption request for {$dogData['name']} from {$adoptionData['applicant_name']} ({$adoptionData['applicant_email']})");
}
?>
