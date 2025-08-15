<?php
require_once 'models/Dog.php';
require_once 'models/Pound.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: catalog.php');
    exit;
}

$dog = new Dog();
$dogData = $dog->getById($_GET['id']);

if (!$dogData) {
    header('Location: catalog.php');
    exit;
}

// Get dog photos
$photos = $dog->getPhotos($_GET['id']);

// Calculate days since intake
$intakeDate = new DateTime($dogData['created_at']);
$now = new DateTime();
$daysSince = $now->diff($intakeDate)->days;
$isUrgent = $daysSince > 30;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($dogData['name']); ?> - Pound2Home</title>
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
        
        /* Main Content */
        .main-content {
            padding: 2rem 0;
        }
        
        .dog-profile {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 3rem;
            margin-bottom: 3rem;
        }
        
        /* Photo Gallery */
        .photo-gallery {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .main-photo {
            width: 100%;
            height: 400px;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            position: relative;
        }
        
        .main-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .photo-nav {
            position: absolute;
            bottom: 1rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 0.5rem;
        }
        
        .photo-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .photo-dot.active {
            background: white;
        }
        
        .thumbnail-strip {
            display: flex;
            gap: 0.5rem;
            padding: 1rem;
            overflow-x: auto;
        }
        
        .thumbnail {
            width: 80px;
            height: 60px;
            background: #e5e7eb;
            border-radius: 0.5rem;
            cursor: pointer;
            flex-shrink: 0;
            overflow: hidden;
            border: 2px solid transparent;
            transition: border-color 0.3s;
        }
        
        .thumbnail.active {
            border-color: #be123c;
        }
        
        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* Dog Info Panel */
        .dog-info-panel {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            height: fit-content;
            position: sticky;
            top: 100px;
        }
        
        .dog-header {
            margin-bottom: 2rem;
        }
        
        .dog-name {
            font-size: 2.5rem;
            font-weight: 700;
            color: #be123c;
            margin-bottom: 0.5rem;
        }
        
        .dog-basic-info {
            font-size: 1.1rem;
            color: #6b7280;
            margin-bottom: 1rem;
        }
        
        .urgency-banner {
            background: linear-gradient(135deg, #fef3c7, #fbbf24);
            color: #92400e;
            padding: 1rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
            text-align: center;
            font-weight: 600;
        }
        
        .status-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 1rem;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .status-badge.available {
            background: #dcfce7;
            color: #16a34a;
        }
        
        .status-badge.health {
            background: #dbeafe;
            color: #2563eb;
        }
        
        .dog-details {
            margin-bottom: 2rem;
        }
        
        .detail-section {
            margin-bottom: 1.5rem;
        }
        
        .detail-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.75rem;
        }
        
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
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
        
        .temperament-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        .tag {
            background: #fdf2f8;
            color: #be123c;
            padding: 0.5rem 1rem;
            border-radius: 1rem;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .adoption-cta {
            background: linear-gradient(135deg, #be123c, #ec4899);
            color: white;
            padding: 1.25rem 2rem;
            border: none;
            border-radius: 0.75rem;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            margin-bottom: 1rem;
            transition: transform 0.3s;
            text-decoration: none;
            text-align: center;
            display: block;
        }
        
        .adoption-cta:hover {
            transform: translateY(-2px);
        }
        
        .secondary-actions {
            display: flex;
            gap: 0.75rem;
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
            flex: 1;
            text-align: center;
        }
        
        .secondary-button:hover {
            background: #e2e8f0;
        }
        
        /* Description Section */
        .description-section {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #be123c;
            margin-bottom: 1rem;
        }
        
        .description-text {
            font-size: 1.1rem;
            line-height: 1.7;
            color: #374151;
        }
        
        /* Pound Info Section */
        .pound-info-section {
            background: #fdf2f8;
            border-radius: 1rem;
            padding: 2rem;
            border-left: 4px solid #be123c;
        }
        
        .pound-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }
        
        .pound-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: #be123c;
        }
        
        .contact-button {
            background: #be123c;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
        }
        
        .pound-details {
            color: #6b7280;
        }
        
        .intake-info {
            background: #f8fafc;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-top: 1rem;
            font-size: 0.9rem;
        }
        
        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        
        .modal-content {
            background: white;
            border-radius: 1rem;
            max-width: 600px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 2rem 2rem 1rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .modal-header h2 {
            color: #be123c;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 2rem;
            color: #6b7280;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .close-modal:hover {
            color: #be123c;
        }
        
        /* Form Styles */
        .adoption-form {
            padding: 2rem;
        }
        
        .form-section {
            margin-bottom: 2rem;
        }
        
        .form-section h3 {
            color: #374151;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #fdf2f8;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group label {
            display: block;
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #ec4899;
            box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
        }
        
        .checkbox-group {
            margin-bottom: 1rem;
        }
        
        .checkbox-label {
            display: flex;
            align-items: center;
            cursor: pointer;
            font-weight: normal;
        }
        
        .checkbox-label input[type="checkbox"] {
            width: auto;
            margin-right: 0.75rem;
            transform: scale(1.2);
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #e5e7eb;
        }
        
        .form-actions .primary-button {
            background: linear-gradient(135deg, #be123c, #ec4899);
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .form-actions .primary-button:hover {
            transform: translateY(-1px);
        }
        
        .form-actions .primary-button:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }
        
        .form-actions .secondary-button {
            background: #f1f5f9;
            color: #475569;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
        }
        
        /* Success/Error Messages */
        .message {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-weight: 500;
        }
        
        .message.success {
            background: #dcfce7;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }
        
        .message.error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .dog-profile {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .dog-info-panel {
                position: static;
            }
            
            .dog-name {
                font-size: 2rem;
            }
            
            .detail-grid {
                grid-template-columns: 1fr;
            }
            
            .pound-header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .modal-content {
                margin: 1rem;
                max-height: calc(100vh - 2rem);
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
                <li><a href="catalog.php">Browse Dogs</a></li>
                <li><a href="#how-it-works">How It Works</a></li>
                <li><a href="#success-stories">Success Stories</a></li>
            </ul>
            <a href="catalog.php" class="back-button">← Back to Catalog</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="dog-profile">
                <!-- Photo Gallery -->
                <div class="photo-gallery">
                    <div class="main-photo" id="mainPhoto">
                        <?php if (!empty($photos)): ?>
                            <img src="<?php echo htmlspecialchars($photos[0]); ?>" alt="<?php echo htmlspecialchars($dogData['name']); ?>" id="mainPhotoImg">
                        <?php else: ?>
                            <span>No Photo Available</span>
                        <?php endif; ?>
                        
                        <?php if (count($photos) > 1): ?>
                            <div class="photo-nav" id="photoNav">
                                <?php for ($i = 0; $i < count($photos); $i++): ?>
                                    <div class="photo-dot <?php echo $i === 0 ? 'active' : ''; ?>" onclick="showPhoto(<?php echo $i; ?>)"></div>
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (count($photos) > 1): ?>
                        <div class="thumbnail-strip">
                            <?php foreach ($photos as $index => $photo): ?>
                                <div class="thumbnail <?php echo $index === 0 ? 'active' : ''; ?>" onclick="showPhoto(<?php echo $index; ?>)">
                                    <img src="<?php echo htmlspecialchars($photo); ?>" alt="Photo <?php echo $index + 1; ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Dog Info Panel -->
                <div class="dog-info-panel">
                    <div class="dog-header">
                        <h1 class="dog-name"><?php echo htmlspecialchars($dogData['name']); ?></h1>
                        <div class="dog-basic-info">
                            <?php echo $dogData['age_years'] ? $dogData['age_years'] . ' years old' : 'Age unknown'; ?> • 
                            <?php echo htmlspecialchars($dogData['sex']); ?> • 
                            <?php echo htmlspecialchars($dogData['size'] ?: 'Size unknown'); ?>
                        </div>
                        
                        <?php if ($isUrgent): ?>
                            <div class="urgency-banner">
                                ⚠️ URGENT: <?php echo htmlspecialchars($dogData['name']); ?> has been waiting for <?php echo $daysSince; ?> days
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="status-badges">
                        <span class="status-badge available">Available for Adoption</span>
                        <?php if ($dogData['vaccinated']): ?>
                            <span class="status-badge health">Vaccinated</span>
                        <?php endif; ?>
                        <?php if ($dogData['sterilized']): ?>
                            <span class="status-badge health">Sterilized</span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="dog-details">
                        <div class="detail-section">
                            <h3 class="detail-title">Basic Information</h3>
                            <div class="detail-grid">
                                <div class="detail-item">
                                    <span class="detail-label">Breed</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($dogData['breed'] ?: 'Mixed breed'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Color</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($dogData['color'] ?: 'Not specified'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Size</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($dogData['size'] ?: 'Unknown'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Sex</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($dogData['sex']); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <?php if ($dogData['temperament_tags']): ?>
                            <div class="detail-section">
                                <h3 class="detail-title">Temperament</h3>
                                <div class="temperament-tags">
                                    <?php foreach (explode(',', $dogData['temperament_tags']) as $tag): ?>
                                        <span class="tag"><?php echo htmlspecialchars(trim($tag)); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <a href="#adoption-form" class="adoption-cta" onclick="showAdoptionForm()">
                        Request Adoption
                    </a>
                    
                    <div class="secondary-actions">
                        <button class="secondary-button" onclick="sharedog()">Share</button>
                        <button class="secondary-button" onclick="addToFavorites()">Save</button>
                    </div>
                </div>
            </div>
            
            <!-- Description Section -->
            <?php if ($dogData['description']): ?>
                <div class="description-section">
                    <h2 class="section-title">About <?php echo htmlspecialchars($dogData['name']); ?></h2>
                    <p class="description-text"><?php echo nl2br(htmlspecialchars($dogData['description'])); ?></p>
                </div>
            <?php endif; ?>
            
            <!-- Pound Information -->
            <div class="pound-info-section">
                <div class="pound-header">
                    <div>
                        <h2 class="section-title">Location & Contact</h2>
                        <div class="pound-name"><?php echo htmlspecialchars($dogData['pound_name']); ?></div>
                    </div>
                    <?php if ($dogData['pound_phone']): ?>
                        <a href="tel:<?php echo htmlspecialchars($dogData['pound_phone']); ?>" class="contact-button">
                            Call Now
                        </a>
                    <?php endif; ?>
                </div>
                
                <div class="pound-details">
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($dogData['pound_address']); ?></p>
                    <?php if ($dogData['pound_phone']): ?>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($dogData['pound_phone']); ?></p>
                    <?php endif; ?>
                </div>
                
                <div class="intake-info">
                    <strong>Intake Date:</strong> <?php echo date('F j, Y', strtotime($dogData['created_at'])); ?>
                    (<?php echo $daysSince; ?> days ago)
                </div>
            </div>
        </div>
    </main>

    <!-- Adoption Form Modal -->
    <div id="adoptionModal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Adopt <?php echo htmlspecialchars($dogData['name']); ?></h2>
                <button class="close-modal" onclick="closeAdoptionForm()">&times;</button>
            </div>
            
            <form id="adoptionForm" class="adoption-form">
                <input type="hidden" name="dog_id" value="<?php echo $dogData['id']; ?>">
                
                <div class="form-section">
                    <h3>Personal Information</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="applicant_name">Full Name *</label>
                            <input type="text" id="applicant_name" name="applicant_name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="applicant_email">Email Address *</label>
                            <input type="email" id="applicant_email" name="applicant_email" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="applicant_phone">Phone Number *</label>
                            <input type="tel" id="applicant_phone" name="applicant_phone" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="city">City *</label>
                            <input type="text" id="city" name="city" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Living Situation</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="home_type">Type of Home *</label>
                            <select id="home_type" name="home_type" required>
                                <option value="">Select your home type</option>
                                <option value="apartment">Apartment</option>
                                <option value="house_small_yard">House with Small Yard</option>
                                <option value="house_large_yard">House with Large Yard</option>
                                <option value="farm">Farm/Rural Property</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <div class="checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="has_kids" value="1">
                                    <span class="checkmark"></span>
                                    I have children at home
                                </label>
                            </div>
                            
                            <div class="checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="has_other_pets" value="1">
                                    <span class="checkmark"></span>
                                    I have other pets at home
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Additional Information</h3>
                    <div class="form-group">
                        <label for="message">Tell us why you'd like to adopt <?php echo htmlspecialchars($dogData['name']); ?> and about your experience with pets</label>
                        <textarea id="message" name="message" rows="4" placeholder="Share your story and why you think you'd be a great match for <?php echo htmlspecialchars($dogData['name']); ?>..."></textarea>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="secondary-button" onclick="closeAdoptionForm()">Cancel</button>
                    <button type="submit" class="primary-button" id="submitBtn">Submit Adoption Request</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentPhotoIndex = 0;
        const photos = <?php echo json_encode($photos); ?>;
        
        function showPhoto(index) {
            if (photos.length === 0) return;
            
            currentPhotoIndex = index;
            
            // Update main photo
            const mainImg = document.getElementById('mainPhotoImg');
            if (mainImg) {
                mainImg.src = photos[index];
            }
            
            // Update photo dots
            document.querySelectorAll('.photo-dot').forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });
            
            // Update thumbnails
            document.querySelectorAll('.thumbnail').forEach((thumb, i) => {
                thumb.classList.toggle('active', i === index);
            });
        }
        
        function showAdoptionForm() {
            document.getElementById('adoptionModal').style.display = 'flex';
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        }
        
        function closeAdoptionForm() {
            document.getElementById('adoptionModal').style.display = 'none';
            document.body.style.overflow = 'auto'; // Restore scrolling
            
            // Clear any messages
            const existingMessage = document.querySelector('.message');
            if (existingMessage) {
                existingMessage.remove();
            }
        }
        
        document.getElementById('adoptionForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.textContent;
            
            // Disable submit button and show loading
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';
            
            // Clear any existing messages
            const existingMessage = document.querySelector('.message');
            if (existingMessage) {
                existingMessage.remove();
            }
            
            // Prepare form data
            const formData = new FormData(this);
            
            // Submit the form
            fetch('process_adoption_request.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${data.success ? 'success' : 'error'}`;
                messageDiv.textContent = data.message;
                
                // Insert message at the top of the form
                const form = document.getElementById('adoptionForm');
                form.insertBefore(messageDiv, form.firstChild);
                
                if (data.success) {
                    // Reset form on success
                    this.reset();
                    
                    // Close modal after 3 seconds
                    setTimeout(() => {
                        closeAdoptionForm();
                        // Optionally reload page to show updated status
                        window.location.reload();
                    }, 3000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const messageDiv = document.createElement('div');
                messageDiv.className = 'message error';
                messageDiv.textContent = 'An error occurred. Please try again.';
                
                const form = document.getElementById('adoptionForm');
                form.insertBefore(messageDiv, form.firstChild);
            })
            .finally(() => {
                // Re-enable submit button
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            });
        });
        
        // Close modal when clicking outside
        document.getElementById('adoptionModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAdoptionForm();
            }
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && document.getElementById('adoptionModal').style.display === 'flex') {
                closeAdoptionForm();
            }
        });
        
        function sharedog() {
            if (navigator.share) {
                navigator.share({
                    title: 'Meet <?php echo htmlspecialchars($dogData['name']); ?>!',
                    text: 'Help <?php echo htmlspecialchars($dogData['name']); ?> find a loving home.',
                    url: window.location.href
                });
            } else {
                navigator.clipboard.writeText(window.location.href).then(() => {
                    alert('Link copied to clipboard!');
                });
            }
        }
        
        function addToFavorites() {
            // Simple localStorage implementation
            let favorites = JSON.parse(localStorage.getItem('favoriteDogs') || '[]');
            const dogId = <?php echo $dogData['id']; ?>;
            
            if (!favorites.includes(dogId)) {
                favorites.push(dogId);
                localStorage.setItem('favoriteDogs', JSON.stringify(favorites));
                alert('<?php echo htmlspecialchars($dogData['name']); ?> added to your favorites!');
            } else {
                alert('<?php echo htmlspecialchars($dogData['name']); ?> is already in your favorites!');
            }
        }
        
        // Auto-advance photos every 5 seconds if multiple photos
        if (photos.length > 1) {
            setInterval(() => {
                const nextIndex = (currentPhotoIndex + 1) % photos.length;
                showPhoto(nextIndex);
            }, 5000);
        }
    </script>
</body>
</html>
