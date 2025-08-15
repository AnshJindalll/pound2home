-- Insert sample pounds
INSERT INTO pounds (name, address, lat, lng, phone, email) VALUES
('Mumbai Animal Shelter', 'Bandra West, Mumbai, Maharashtra', 19.0596, 72.8295, '+91-22-12345678', 'contact@mumbaishelter.org'),
('Delhi Stray Care', 'Connaught Place, New Delhi', 28.6315, 77.2167, '+91-11-87654321', 'info@delhistrays.org'),
('Bangalore Pet Rescue', 'Koramangala, Bangalore, Karnataka', 12.9352, 77.6245, '+91-80-11223344', 'rescue@bangalorepets.com'),
('Chennai Animal Haven', 'T. Nagar, Chennai, Tamil Nadu', 13.0827, 80.2707, '+91-44-99887766', 'help@chennaihaven.org');

-- Insert sample dogs
INSERT INTO dogs (pound_id, name, sex, age_years, size, breed, color, vaccinated, sterilized, temperament_tags, description, photos, status) VALUES
(1, 'Buddy', 'Male', 3, 'Medium', 'Golden Retriever Mix', 'Golden', 1, 1, 'playful,child-friendly,calm', 'Buddy is a loving 3-year-old who gets along great with kids and other pets. He loves playing fetch and is house-trained.', 'buddy1.jpg,buddy2.jpg', 'available'),
(1, 'Luna', 'Female', 2, 'Small', 'Indie Mix', 'Brown and White', 1, 1, 'calm,gentle,quiet', 'Luna is a gentle soul who prefers quiet environments. She is perfect for someone looking for a calm companion.', 'luna1.jpg', 'available'),
(2, 'Max', 'Male', 4, 'Large', 'German Shepherd Mix', 'Black and Tan', 1, 0, 'protective,loyal,active', 'Max is a loyal and protective dog who needs an experienced owner. He is great for security and companionship.', 'max1.jpg,max2.jpg,max3.jpg', 'available'),
(2, 'Bella', 'Female', 1, 'Medium', 'Labrador Mix', 'Black', 1, 1, 'playful,energetic,child-friendly', 'Bella is a young, energetic pup who loves to play. She would do great in an active family with children.', 'bella1.jpg', 'available'),
(3, 'Charlie', 'Male', 5, 'Small', 'Indie', 'White', 1, 1, 'calm,senior-friendly,quiet', 'Charlie is a senior dog looking for a peaceful retirement home. He is very well-behaved and low-maintenance.', 'charlie1.jpg', 'available'),
(4, 'Daisy', 'Female', 2, 'Medium', 'Mixed Breed', 'Brown', 0, 0, 'shy,gentle,needs-patience', 'Daisy is a bit shy but very sweet once she warms up. She needs a patient family who can help her build confidence.', 'daisy1.jpg', 'available');
