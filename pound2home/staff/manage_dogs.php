<?php
require_once 'auth_check.php';
require_once '../models/Dog.php';
require_once '../models/Pound.php';

$dog = new Dog();
$pound = new Pound();

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status' && isset($_POST['dog_id'], $_POST['status'])) {
        $dog->updateStatus($_POST['dog_id'], $_POST['status']);
        $success_message = 'Dog status updated successfully!';
    }
}

// Get all dogs with filters
$filters = [];
if (isset($_GET['status']) && !empty($_GET['status'])) {
    $filters['status'] = $_GET['status'];
}
if (isset($_GET['pound']) && !empty($_GET['pound'])) {
    $filters['pound_id'] = $_GET['pound'];
}

$dogs = $dog->getAll($filters);
$pounds = $pound->getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Dogs - Pound2Home Staff</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DM Sans', sans-serif;
            background-color: #f8fafc;
            color: #475569;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        /* Header */
        .header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #be123c;
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }
        
        .nav-links a {
            text-decoration: none;
            color: #475569;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: background 0.3s;
        }
        
        .nav-links a:hover,
        .nav-links a.active {
            background: #fdf2f8;
            color: #be123c;
        }
        
        .logout-btn {
            background: #dc2626;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
        }
        
        /* Main Content */
        .main-content {
            padding: 2rem 0;
        }
        
        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #be123c;
            margin-bottom: 2rem;
        }
        
        /* Filters */
        .filters {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            align-items: end;
        }
        
        .filter-group label {
            display: block;
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        
        .filter-group select {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            background: white;
        }
        
        .filter-button {
            background: #be123c;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
        }
        
        /* Success Message */
        .success-message {
            background: #dcfce7;
            color: #16a34a;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 2rem;
            border: 1px solid #bbf7d0;
        }
        
        /* Dogs Table */
        .dogs-table {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .table-header {
            background: #fdf2f8;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .table-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #374151;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
        }
        
        th {
            background: #f8fafc;
            font-weight: 600;
            color: #374151;
        }
        
        .dog-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .dog-photo {
            width: 50px;
            height: 50px;
            background: #e5e7eb;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            font-size: 0.8rem;
        }
        
        .dog-details h4 {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.25rem;
        }
        
        .dog-meta {
            font-size: 0.9rem;
            color: #6b7280;
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-badge.available {
            background: #dcfce7;
            color: #16a34a;
        }
        
        .status-badge.on_hold {
            background: #fef3c7;
            color: #d97706;
        }
        
        .status-badge.adopted {
            background: #dbeafe;
            color: #2563eb;
        }
        
        .status-select {
            padding: 0.25rem 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.25rem;
            font-size: 0.9rem;
        }
        
        .update-btn {
            background: #ec4899;
            color: white;
            padding: 0.25rem 0.75rem;
            border: none;
            border-radius: 0.25rem;
            font-size: 0.8rem;
            cursor: pointer;
            margin-left: 0.5rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-small {
            padding: 0.25rem 0.75rem;
            border: none;
            border-radius: 0.25rem;
            font-size: 0.8rem;
            cursor: pointer;
            text-decoration: none;
        }
        
        .btn-edit {
            background: #f59e0b;
            color: white;
        }
        
        .btn-view {
            background: #6b7280;
            color: white;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .filters-grid {
                grid-template-columns: 1fr;
            }
            
            .table-container {
                font-size: 0.9rem;
            }
            
            .dog-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="nav container">
            <div class="logo">Pound2Home Staff</div>
            <ul class="nav-links">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="manage_dogs.php" class="active">Manage Dogs</a></li>
                <li><a href="adoption_requests.php">Adoption Requests</a></li>
                <li><a href="add_dog.php">Add Dog</a></li>
            </ul>
            <a href="logout.php" class="logout-btn">Logout</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <h1 class="page-title">Manage Dogs</h1>
            
            <?php if (isset($success_message)): ?>
                <div class="success-message"><?php echo $success_message; ?></div>
            <?php endif; ?>
            
            <!-- Filters -->
            <div class="filters">
                <form method="GET" class="filters-grid">
                    <div class="filter-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="">All Statuses</option>
                            <option value="available" <?php echo (isset($_GET['status']) && $_GET['status'] === 'available') ? 'selected' : ''; ?>>Available</option>
                            <option value="on_hold" <?php echo (isset($_GET['status']) && $_GET['status'] === 'on_hold') ? 'selected' : ''; ?>>On Hold</option>
                            <option value="adopted" <?php echo (isset($_GET['status']) && $_GET['status'] === 'adopted') ? 'selected' : ''; ?>>Adopted</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label>Pound</label>
                        <select name="pound">
                            <option value="">All Pounds</option>
                            <?php foreach ($pounds as $p): ?>
                                <option value="<?php echo $p['id']; ?>" <?php echo (isset($_GET['pound']) && $_GET['pound'] == $p['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($p['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <button type="submit" class="filter-button">Apply Filters</button>
                    </div>
                </form>
            </div>
            
            <!-- Dogs Table -->
            <div class="dogs-table">
                <div class="table-header">
                    <h2 class="table-title"><?php echo count($dogs); ?> Dogs Found</h2>
                </div>
                
                <?php if (empty($dogs)): ?>
                    <div class="empty-state">
                        <h3>No dogs found</h3>
                        <p>Try adjusting your filters or add some dogs to get started.</p>
                    </div>
                <?php else: ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Dog</th>
                                    <th>Details</th>
                                    <th>Pound</th>
                                    <th>Status</th>
                                    <th>Added</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dogs as $dogData): ?>
                                    <tr>
                                        <td>
                                            <div class="dog-info">
                                                <div class="dog-photo">
                                                    <?php if ($dogData['photos']): ?>
                                                        📷
                                                    <?php else: ?>
                                                        No Photo
                                                    <?php endif; ?>
                                                </div>
                                                <div class="dog-details">
                                                    <h4><?php echo htmlspecialchars($dogData['name']); ?></h4>
                                                    <div class="dog-meta">ID: <?php echo $dogData['id']; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <?php echo $dogData['age_years'] ? $dogData['age_years'] . ' years' : 'Age unknown'; ?> • 
                                                <?php echo htmlspecialchars($dogData['sex']); ?> • 
                                                <?php echo htmlspecialchars($dogData['size'] ?: 'Unknown size'); ?>
                                            </div>
                                            <div class="dog-meta">
                                                <?php echo htmlspecialchars($dogData['breed'] ?: 'Mixed breed'); ?>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($dogData['pound_name']); ?></td>
                                        <td>
                                            <form method="POST" style="display: inline-flex; align-items: center;">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="dog_id" value="<?php echo $dogData['id']; ?>">
                                                <select name="status" class="status-select">
                                                    <option value="available" <?php echo $dogData['status'] === 'available' ? 'selected' : ''; ?>>Available</option>
                                                    <option value="on_hold" <?php echo $dogData['status'] === 'on_hold' ? 'selected' : ''; ?>>On Hold</option>
                                                    <option value="adopted" <?php echo $dogData['status'] === 'adopted' ? 'selected' : ''; ?>>Adopted</option>
                                                </select>
                                                <button type="submit" class="update-btn">Update</button>
                                            </form>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($dogData['created_at'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="../dog.php?id=<?php echo $dogData['id']; ?>" class="btn-small btn-view" target="_blank">View</a>
                                                <a href="edit_dog.php?id=<?php echo $dogData['id']; ?>" class="btn-small btn-edit">Edit</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
