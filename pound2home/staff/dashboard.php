<?php
require_once 'auth_check.php';
require_once '../models/Dog.php';
require_once '../models/AdoptionRequest.php';
require_once '../models/Pound.php';

$dog = new Dog();
$adoptionRequest = new AdoptionRequest();
$pound = new Pound();

// Get statistics
$allDogs = $dog->getAll();
$pendingRequests = $adoptionRequest->getAll('pending');
$allPounds = $pound->getAll();

$stats = [
    'total_dogs' => count($allDogs),
    'available_dogs' => count(array_filter($allDogs, fn($d) => $d['status'] === 'available')),
    'pending_requests' => count($pendingRequests),
    'total_pounds' => count($allPounds)
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - Pound2Home</title>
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
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        
        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: #be123c;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #6b7280;
            font-weight: 500;
        }
        
        /* Quick Actions */
        .quick-actions {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 3rem;
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #374151;
            margin-bottom: 1.5rem;
        }
        
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .action-button {
            background: linear-gradient(135deg, #be123c, #ec4899);
            color: white;
            padding: 1rem 1.5rem;
            border: none;
            border-radius: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: transform 0.3s;
            display: block;
        }
        
        .action-button:hover {
            transform: translateY(-2px);
        }
        
        .action-button.secondary {
            background: #f1f5f9;
            color: #475569;
        }
        
        .action-button.secondary:hover {
            background: #e2e8f0;
        }
        
        /* Recent Activity */
        .recent-activity {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .activity-list {
            list-style: none;
        }
        
        .activity-item {
            padding: 1rem 0;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-content {
            flex: 1;
        }
        
        .activity-title {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.25rem;
        }
        
        .activity-meta {
            font-size: 0.9rem;
            color: #6b7280;
        }
        
        .activity-status {
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .activity-status.pending {
            background: #fef3c7;
            color: #d97706;
        }
        
        .activity-status.approved {
            background: #dcfce7;
            color: #16a34a;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .actions-grid {
                grid-template-columns: 1fr;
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
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="manage_dogs.php">Manage Dogs</a></li>
                <li><a href="adoption_requests.php">Adoption Requests</a></li>
                <li><a href="add_dog.php">Add Dog</a></li>
            </ul>
            <a href="logout.php" class="logout-btn">Logout</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <h1 class="page-title">Dashboard</h1>
            
            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_dogs']; ?></div>
                    <div class="stat-label">Total Dogs</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['available_dogs']; ?></div>
                    <div class="stat-label">Available for Adoption</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['pending_requests']; ?></div>
                    <div class="stat-label">Pending Requests</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_pounds']; ?></div>
                    <div class="stat-label">Partner Pounds</div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2 class="section-title">Quick Actions</h2>
                <div class="actions-grid">
                    <a href="add_dog.php" class="action-button">Add New Dog</a>
                    <a href="adoption_requests.php" class="action-button">Review Requests</a>
                    <a href="manage_dogs.php" class="action-button secondary">Manage Dogs</a>
                    <a href="bulk_upload.php" class="action-button secondary">Bulk Upload</a>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="recent-activity">
                <h2 class="section-title">Recent Adoption Requests</h2>
                <?php if (empty($pendingRequests)): ?>
                    <p style="color: #6b7280; text-align: center; padding: 2rem;">No pending adoption requests</p>
                <?php else: ?>
                    <ul class="activity-list">
                        <?php foreach (array_slice($pendingRequests, 0, 5) as $request): ?>
                            <li class="activity-item">
                                <div class="activity-content">
                                    <div class="activity-title">
                                        <?php echo htmlspecialchars($request['applicant_name']); ?> wants to adopt <?php echo htmlspecialchars($request['dog_name']); ?>
                                    </div>
                                    <div class="activity-meta">
                                        <?php echo htmlspecialchars($request['applicant_email']); ?> • 
                                        <?php echo date('M j, Y', strtotime($request['created_at'])); ?>
                                    </div>
                                </div>
                                <div class="activity-status pending">Pending</div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <?php if (count($pendingRequests) > 5): ?>
                        <div style="text-align: center; margin-top: 1rem;">
                            <a href="adoption_requests.php" class="action-button secondary" style="display: inline-block;">View All Requests</a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
