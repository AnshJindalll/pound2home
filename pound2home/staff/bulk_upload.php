<?php
session_start();
if (!isset($_SESSION['staff_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
require_once '../models/Dog.php';
require_once '../models/Pound.php';

$message = '';
$pounds = Pound::getAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file'];
    
    if ($file['error'] === UPLOAD_ERR_OK && pathinfo($file['name'], PATHINFO_EXTENSION) === 'csv') {
        $handle = fopen($file['tmp_name'], 'r');
        $header = fgetcsv($handle); // Skip header row
        $imported = 0;
        $errors = [];
        
        while (($data = fgetcsv($handle)) !== FALSE) {
            try {
                // Expected CSV format: name,breed,age,sex,size,description,temperament,health_status,pound_id,photo_url
                if (count($data) >= 9) {
                    Dog::create([
                        'name' => $data[0],
                        'breed' => $data[1],
                        'age' => (int)$data[2],
                        'sex' => $data[3],
                        'size' => $data[4],
                        'description' => $data[5],
                        'temperament' => $data[6],
                        'health_status' => $data[7],
                        'pound_id' => (int)$data[8],
                        'photo_url' => $data[9] ?? '/placeholder.svg?height=300&width=400',
                        'intake_date' => date('Y-m-d'),
                        'is_available' => 1
                    ]);
                    $imported++;
                }
            } catch (Exception $e) {
                $errors[] = "Row " . ($imported + count($errors) + 2) . ": " . $e->getMessage();
            }
        }
        fclose($handle);
        
        $message = "Successfully imported $imported dogs.";
        if (!empty($errors)) {
            $message .= " Errors: " . implode(', ', array_slice($errors, 0, 3));
        }
    } else {
        $message = "Please upload a valid CSV file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Upload - Pound2Home Staff</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-semibold text-gray-900">Pound2Home Staff Portal</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="dashboard.php" class="text-gray-600 hover:text-gray-900">Dashboard</a>
                        <a href="manage_dogs.php" class="text-gray-600 hover:text-gray-900">Manage Dogs</a>
                        <a href="adoption_requests.php" class="text-gray-600 hover:text-gray-900">Adoption Requests</a>
                        <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
                    </div>
                </div>
            </div>
        </nav>

        <div class="max-w-4xl mx-auto py-8 px-4">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Bulk Upload Dogs</h2>
                
                <?php if ($message): ?>
                    <div class="mb-6 p-4 rounded-md <?php echo strpos($message, 'Successfully') !== false ? 'bg-green-50 text-green-800' : 'bg-red-50 text-red-800'; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-3">CSV Format Requirements</h3>
                    <div class="bg-gray-50 p-4 rounded-md">
                        <p class="text-sm text-gray-600 mb-2">Your CSV file should have the following columns (in order):</p>
                        <code class="text-xs bg-white p-2 rounded border block">
                            name,breed,age,sex,size,description,temperament,health_status,pound_id,photo_url
                        </code>
                        <div class="mt-3 text-sm text-gray-600">
                            <p><strong>Available Pounds:</strong></p>
                            <ul class="list-disc list-inside mt-1">
                                <?php foreach ($pounds as $pound): ?>
                                    <li>ID <?php echo $pound['id']; ?>: <?php echo htmlspecialchars($pound['name']); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>

                <form method="POST" enctype="multipart/form-data" class="space-y-6">
                    <div>
                        <label for="csv_file" class="block text-sm font-medium text-gray-700 mb-2">
                            Select CSV File
                        </label>
                        <input 
                            type="file" 
                            id="csv_file" 
                            name="csv_file" 
                            accept=".csv"
                            required
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100"
                        >
                    </div>
                    
                    <button 
                        type="submit"
                        class="w-full bg-rose-600 text-white py-2 px-4 rounded-md hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2"
                    >
                        Upload Dogs
                    </button>
                </form>

                <div class="mt-8">
                    <h3 class="text-lg font-medium text-gray-900 mb-3">Sample CSV Data</h3>
                    <div class="bg-gray-50 p-4 rounded-md overflow-x-auto">
                        <pre class="text-xs text-gray-600">name,breed,age,sex,size,description,temperament,health_status,pound_id,photo_url
Buddy,Golden Retriever,3,Male,Large,Friendly dog who loves kids,Friendly;Energetic;Loyal,Healthy,1,/placeholder.svg?height=300&width=400&query=golden retriever
Bella,Chihuahua,2,Female,Small,Small but mighty personality,Alert;Affectionate,Healthy,1,/placeholder.svg?height=300&width=400&query=chihuahua</pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
