<?php
require_once 'auth_check.php';
require_once '../models/AdoptionRequest.php';

$adoptionRequest = new AdoptionRequest();

// Handle request status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_request_status' && isset($_POST['request_id'], $_POST['status'])) {
        $adoptionRequest->updateStatus($_POST['request_id'], $_POST['status']);
        $success_message = 'Adoption request status updated successfully!';
    }
}

// Get adoption requests with optional status filter
$status_filter = isset($_GET['status']) ? $_GET['status'] : null;
$requests = $adoptionRequest->getAll($status_filter);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adoption Requests - Pound2Home Staff</title>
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
        
        .filter-tabs {
            display: flex;
            gap: 1rem;
        }
        
        .filter-tab {
            padding: 0.5rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            background: white;
            color: #6b7280;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .filter-tab.active {
            background: #be123c;
            color: white;
            border-color: #be123c;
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
        
        /* Requests Grid */
        .requests-grid {
            display: grid;
            gap: 1.5rem;
        }
        
        .request-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .request-header {
            background: #fdf2f8;
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .request-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #be123c;
            margin-bottom: 0.5rem;
        }
        
        .request-meta {
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .request-body {
            padding: 1.5rem;
        }
        
        .request-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .detail-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .detail-label {
            color: #6b7280;
            font-weight: 500;
        }
        
        .detail-value {
            color: #374151;
            font-weight: 600;
        }
        
        .request-message {
            background: #f8fafc;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid #be123c;
        }
        
        .request-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 1rem;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .status-badge.pending {
            background: #fef3c7;
            color: #d97706;
        }
        
        .status-badge.approved {
            background: #dcfce7;
            color: #16a34a;
        }
        
        .status-badge.rejected {
            background: #fef2f2;
            color: #dc2626;
        }
        
        .action-form {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        
        .action-select {
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            background: white;
        }
        
        .action-btn {
            background: #be123c;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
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
            
            .filter-tabs {
                flex-wrap: wrap;
            }
            
            .request-details {
                grid-template-columns: 1fr;
            }
            
            .request-actions {
                flex-direction: column;
                align-items: stretch;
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
                <li><a href="manage_dogs.php">Manage Dogs</a></li>
                <li><a href="adoption_requests.php" class="active">Adoption Requests</a></li>
                <li><a href="add_dog.php">Add Dog</a></li>
            </ul>
            <a href="logout.php" class="logout-btn">Logout</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <h1 class="page-title">Adoption Requests</h1>
            
            <?php if (isset($success_message)): ?>
                <div class="success-message"><?php echo $success_message; ?></div>
            <?php endif; ?>
            
            <!-- Filters -->
            <div class="filters">
                <div class="filter-tabs">
                    <a href="adoption_requests.php" class="filter-tab <?php echo !$status_filter ? 'active' : ''; ?>">All Requests</a>
                    <a href="adoption_requests.php?status=pending" class="filter-tab <?php echo $status_filter === 'pending' ? 'active' : ''; ?>">Pending</a>
                    <a href="adoption_requests.php?status=approved" class="filter-tab <?php echo $status_filter === 'approved' ? 'active' : ''; ?>">Approved</a>
                    <a href="adoption_requests.php?status=rejected" class="filter-tab <?php echo $status_filter === 'rejected' ? 'active' : ''; ?>">Rejected</a>
                </div>
            </div>
            
            <!-- Requests -->
            <?php if (empty($requests)): ?>
                <div class="empty-state">
                    <h3>No adoption requests found</h3>
                    <p>No requests match your current filter.</p>
                </div>
            <?php else: ?>
                <div class="requests-grid">
                    <?php foreach ($requests as $request): ?>
                        <div class="request-card">
                            <div class="request-header">
                                <div class="request-title">
                                    <?php echo htmlspecialchars($request['applicant_name']); ?> wants to adopt <?php echo htmlspecialchars($request['dog_name']); ?>
                                </div>
                                <div class="request-meta">
                                    Submitted on <?php echo date('F j, Y \a\t g:i A', strtotime($request['created_at'])); ?> • 
                                    From <?php echo htmlspecialchars($request['pound_name']); ?>
                                </div>
                            </div>
                            
                            <div class="request-body">
                                <div class="request-details">
                                    <div>
                                        <div class="detail-item">
                                            <span class="detail-label">Email:</span>
                                            <span class="detail-value"><?php echo htmlspecialchars($request['applicant_email']); ?></span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Phone:</span>
                                            <span class="detail-value"><?php echo htmlspecialchars($request['applicant_phone']); ?></span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">City:</span>
                                            <span class="detail-value"><?php echo htmlspecialchars($request['city']); ?></span>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <div class="detail-item">
                                            <span class="detail-label">Home Type:</span>
                                            <span class="detail-value"><?php echo htmlspecialchars($request['home_type']); ?></span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Has Kids:</span>
                                            <span class="detail-value"><?php echo $request['has_kids'] ? 'Yes' : 'No'; ?></span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Has Other Pets:</span>
                                            <span class="detail-value"><?php echo $request['has_other_pets'] ? 'Yes' : 'No'; ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <?php if ($request['message']): ?>
                                    <div class="request-message">
                                        <strong>Message from applicant:</strong><br>
                                        <?php echo nl2br(htmlspecialchars($request['message'])); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="request-actions">
                                    <div class="status-badge <?php echo $request['status']; ?>">
                                        <?php echo ucfirst($request['status']); ?>
                                    </div>
                                    
                                    <?php if ($request['status'] === 'pending'): ?>
                                        <form method="POST" class="action-form">
                                            <input type="hidden" name="action" value="update_request_status">
                                            <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                            <select name="status" class="action-select">
                                                <option value="pending">Pending</option>
                                                <option value="approved">Approve</option>
                                                <option value="rejected">Reject</option>
                                            </select>
                                            <button type="submit" class="action-btn">Update</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
