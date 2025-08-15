<?php
require_once 'models/Dog.php';
require_once 'models/Pound.php';

$dog = new Dog();
$pound = new Pound();

// Get all pounds for filter dropdown
$allPounds = $pound->getAll();

// Get filters from URL parameters
$filters = [];
if (isset($_GET['pound']) && !empty($_GET['pound'])) {
    $filters['pound_id'] = $_GET['pound'];
}
if (isset($_GET['size']) && !empty($_GET['size'])) {
    $filters['size'] = $_GET['size'];
}
if (isset($_GET['sex']) && !empty($_GET['sex'])) {
    $filters['sex'] = $_GET['sex'];
}

// Get filtered dogs
$dogs = $dog->getAll($filters);

// Get current pound info if filtering by pound
$currentPound = null;
if (isset($filters['pound_id'])) {
    $currentPound = $pound->getById($filters['pound_id']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $currentPound ? $currentPound['name'] . ' - ' : ''; ?>Dog Catalog - Pound2Home</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DM Sans', sans-serif;
            background-color: #ffffff;
            color: #475569;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        /* Header Styles */
        .header {
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }
        
        .logo {
            font-size: 1.75rem;
            font-weight: 700;
            color: #be123c;
            text-decoration: none;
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
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: #be123c;
        }
        
        .back-button {
            background: #f1f5f9;
            color: #475569;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.3s;
        }
        
        .back-button:hover {
            background: #e2e8f0;
        }
        
        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, #fdf2f8 0%, #ffffff 100%);
            padding: 3rem 0;
            text-align: center;
        }
        
        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #be123c;
            margin-bottom: 1rem;
        }
        
        .page-subtitle {
            font-size: 1.1rem;
            color: #6b7280;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .pound-info {
            background: #fdf2f8;
            padding: 1rem;
            border-radius: 0.5rem;
            margin: 1rem auto;
            max-width: 500px;
            border-left: 4px solid #be123c;
        }
        
        /* Filters Section */
        .filters-section {
            background: #f8fafc;
            padding: 2rem 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .filters-container {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: center;
            justify-content: center;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .filter-label {
            font-weight: 500;
            color: #374151;
            font-size: 0.9rem;
        }
        
        .filter-select {
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            background: white;
            color: #374151;
            font-size: 0.9rem;
            min-width: 150px;
        }
        
        .filter-select:focus {
            outline: none;
            border-color: #ec4899;
            box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
        }
        
        .clear-filters {
            background: #6b7280;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .clear-filters:hover {
            background: #4b5563;
        }
        
        /* Results Section */
        .results-section {
            padding: 3rem 0;
        }
        
        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .results-count {
            font-size: 1.1rem;
            color: #6b7280;
        }
        
        .sort-select {
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            background: white;
        }
        
        /* Dogs Grid */
        .dogs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .dog-card {
            background: white;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .dog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .dog-image {
            width: 100%;
            height: 220px;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            position: relative;
        }
        
        .dog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .status-badge {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            background: #10b981;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .dog-info {
            padding: 1.5rem;
        }
        
        .dog-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }
        
        .dog-name {
            font-size: 1.4rem;
            font-weight: 700;
            color: #be123c;
            margin-bottom: 0.25rem;
        }
        
        .dog-basic-info {
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .urgency-indicator {
            background: #fef3c7;
            color: #d97706;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .dog-details {
            margin-bottom: 1rem;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .detail-label {
            color: #6b7280;
        }
        
        .detail-value {
            font-weight: 500;
            color: #374151;
        }
        
        .dog-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }
        
        .tag {
            background: #fdf2f8;
            color: #be123c;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .tag.health {
            background: #dcfce7;
            color: #16a34a;
        }
        
        .dog-description {
            color: #6b7280;
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 1.5rem;
        }
        
        .dog-actions {
            display: flex;
            gap: 0.75rem;
        }
        
        .primary-button {
            background: #be123c;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            text-align: center;
            flex: 1;
        }
        
        .primary-button:hover {
            background: #9f1239;
        }
        
        .secondary-button {
            background: #f1f5f9;
            color: #475569;
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .secondary-button:hover {
            background: #e2e8f0;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #6b7280;
        }
        
        .empty-state h3 {
            font-size: 1.5rem;
            color: #374151;
            margin-bottom: 1rem;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .page-title {
                font-size: 2rem;
            }
            
            .filters-container {
                flex-direction: column;
                align-items: stretch;
            }
            
            .filter-group {
                width: 100%;
            }
            
            .results-header {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }
            
            .dogs-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="nav container">
            <a href="index.html" class="logo">Pound2Home</a>
            <ul class="nav-links">
                <li><a href="index.html">Home</a></li>
                <li><a href="#how-it-works">How It Works</a></li>
                <li><a href="#success-stories">Success Stories</a></li>
                <li><a href="#get-involved">Get Involved</a></li>
            </ul>
            <a href="index.html" class="back-button">← Back to Map</a>
        </nav>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <?php if ($currentPound): ?>
                <h1 class="page-title">Dogs at <?php echo htmlspecialchars($currentPound['name']); ?></h1>
                <div class="pound-info">
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($currentPound['address']); ?></p>
                    <?php if ($currentPound['phone']): ?>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($currentPound['phone']); ?></p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <h1 class="page-title">All Available Dogs</h1>
                <p class="page-subtitle">Find your perfect companion from participating pounds across the region</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Filters Section -->
    <section class="filters-section">
        <div class="container">
            <form method="GET" class="filters-container">
                <?php if (isset($_GET['pound'])): ?>
                    <input type="hidden" name="pound" value="<?php echo htmlspecialchars($_GET['pound']); ?>">
                <?php endif; ?>
                
                <?php if (!isset($_GET['pound'])): ?>
                <div class="filter-group">
                    <label class="filter-label">Pound</label>
                    <select name="pound" class="filter-select">
                        <option value="">All Pounds</option>
                        <?php foreach ($allPounds as $p): ?>
                            <option value="<?php echo $p['id']; ?>" <?php echo (isset($_GET['pound']) && $_GET['pound'] == $p['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                
                <div class="filter-group">
                    <label class="filter-label">Size</label>
                    <select name="size" class="filter-select">
                        <option value="">Any Size</option>
                        <option value="Small" <?php echo (isset($_GET['size']) && $_GET['size'] == 'Small') ? 'selected' : ''; ?>>Small</option>
                        <option value="Medium" <?php echo (isset($_GET['size']) && $_GET['size'] == 'Medium') ? 'selected' : ''; ?>>Medium</option>
                        <option value="Large" <?php echo (isset($_GET['size']) && $_GET['size'] == 'Large') ? 'selected' : ''; ?>>Large</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label class="filter-label">Sex</label>
                    <select name="sex" class="filter-select">
                        <option value="">Any</option>
                        <option value="Male" <?php echo (isset($_GET['sex']) && $_GET['sex'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo (isset($_GET['sex']) && $_GET['sex'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                    </select>
                </div>
                
                <button type="submit" class="primary-button">Apply Filters</button>
                <a href="catalog.php<?php echo isset($_GET['pound']) ? '?pound=' . $_GET['pound'] : ''; ?>" class="clear-filters">Clear Filters</a>
            </form>
        </div>
    </section>

    <!-- Results Section -->
    <section class="results-section">
        <div class="container">
            <div class="results-header">
                <div class="results-count">
                    <?php echo count($dogs); ?> dog<?php echo count($dogs) != 1 ? 's' : ''; ?> available for adoption
                </div>
            </div>

            <?php if (empty($dogs)): ?>
                <div class="empty-state">
                    <h3>No Dogs Found</h3>
                    <p>Try adjusting your filters or check back later for new arrivals.</p>
                    <a href="catalog.php" class="primary-button" style="display: inline-block; margin-top: 1rem;">View All Dogs</a>
                </div>
            <?php else: ?>
                <div class="dogs-grid">
                    <?php foreach ($dogs as $dogData): ?>
                        <div class="dog-card" onclick="window.location.href='dog.php?id=<?php echo $dogData['id']; ?>'">
                            <div class="dog-image">
                                <?php if ($dogData['photos']): ?>
                                    <img src="/placeholder.svg?height=220&width=300" alt="<?php echo htmlspecialchars($dogData['name']); ?>">
                                <?php else: ?>
                                    <span>No Photo Available</span>
                                <?php endif; ?>
                                <div class="status-badge">Available</div>
                            </div>
                            
                            <div class="dog-info">
                                <div class="dog-header">
                                    <div>
                                        <div class="dog-name"><?php echo htmlspecialchars($dogData['name']); ?></div>
                                        <div class="dog-basic-info">
                                            <?php echo $dogData['age_years'] ? $dogData['age_years'] . ' years old' : 'Age unknown'; ?> • 
                                            <?php echo htmlspecialchars($dogData['sex']); ?> • 
                                            <?php echo htmlspecialchars($dogData['size'] ?: 'Size unknown'); ?>
                                        </div>
                                    </div>
                                    <?php
                                    // Calculate days since intake (simulated urgency)
                                    $intakeDate = new DateTime($dogData['created_at']);
                                    $now = new DateTime();
                                    $daysSince = $now->diff($intakeDate)->days;
                                    if ($daysSince > 30):
                                    ?>
                                        <div class="urgency-indicator">Urgent</div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="dog-details">
                                    <div class="detail-row">
                                        <span class="detail-label">Breed:</span>
                                        <span class="detail-value"><?php echo htmlspecialchars($dogData['breed'] ?: 'Mixed breed'); ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Color:</span>
                                        <span class="detail-value"><?php echo htmlspecialchars($dogData['color'] ?: 'Not specified'); ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Location:</span>
                                        <span class="detail-value"><?php echo htmlspecialchars($dogData['pound_name']); ?></span>
                                    </div>
                                </div>
                                
                                <div class="dog-tags">
                                    <?php if ($dogData['temperament_tags']): ?>
                                        <?php foreach (explode(',', $dogData['temperament_tags']) as $tag): ?>
                                            <span class="tag"><?php echo htmlspecialchars(trim($tag)); ?></span>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    
                                    <?php if ($dogData['vaccinated']): ?>
                                        <span class="tag health">Vaccinated</span>
                                    <?php endif; ?>
                                    
                                    <?php if ($dogData['sterilized']): ?>
                                        <span class="tag health">Sterilized</span>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if ($dogData['description']): ?>
                                    <div class="dog-description">
                                        <?php echo htmlspecialchars(substr($dogData['description'], 0, 120)); ?>
                                        <?php if (strlen($dogData['description']) > 120): ?>...<?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="dog-actions">
                                    <a href="dog.php?id=<?php echo $dogData['id']; ?>" class="primary-button">View Details</a>
                                    <button class="secondary-button" onclick="event.stopPropagation(); sharedog(<?php echo $dogData['id']; ?>)">Share</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <script>
        function sharedog(dogId) {
            if (navigator.share) {
                navigator.share({
                    title: 'Help this dog find a home!',
                    text: 'Check out this adorable dog looking for a loving home.',
                    url: window.location.origin + '/dog.php?id=' + dogId
                });
            } else {
                // Fallback: copy to clipboard
                const url = window.location.origin + '/dog.php?id=' + dogId;
                navigator.clipboard.writeText(url).then(() => {
                    alert('Link copied to clipboard!');
                });
            }
        }
        
        // Auto-submit form when filters change
        document.querySelectorAll('.filter-select').forEach(select => {
            select.addEventListener('change', function() {
                this.form.submit();
            });
        });
    </script>
</body>
</html>
