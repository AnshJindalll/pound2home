-- Extended sample data for Pound2Home
-- This adds more realistic data for testing and demo purposes

-- Add more pounds across different locations
INSERT OR IGNORE INTO pounds (name, address, phone, email, latitude, longitude) VALUES
('Happy Tails Rescue', '456 Oak Street, Austin, TX 78701', '(512) 555-0123', 'info@happytails.org', 30.2672, -97.7431),
('Second Chance Animal Shelter', '789 Pine Avenue, Houston, TX 77001', '(713) 555-0456', 'adopt@secondchance.org', 29.7604, -95.3698),
('Furry Friends Foundation', '321 Elm Drive, Dallas, TX 75201', '(214) 555-0789', 'hello@furryfriends.org', 32.7767, -96.7970),
('Paws & Hearts Sanctuary', '654 Maple Lane, San Antonio, TX 78201', '(210) 555-0321', 'contact@pawshearts.org', 29.4241, -98.4936);

-- Add more diverse dogs with various characteristics
INSERT OR IGNORE INTO dogs (name, breed, age, sex, size, description, temperament, health_status, intake_date, pound_id, photo_url, is_available) VALUES
-- Happy Tails Rescue dogs
('Luna', 'Border Collie Mix', 3, 'Female', 'Medium', 'Luna is an intelligent and energetic dog who loves to play fetch and learn new tricks. She would do best in an active household with a yard.', 'Energetic,Smart,Loyal', 'Healthy', '2024-01-15', 2, '/placeholder.svg?height=300&width=400', 1),
('Thor', 'German Shepherd', 5, 'Male', 'Large', 'Thor is a gentle giant who loves children and other dogs. He is well-trained and would make an excellent family companion.', 'Gentle,Protective,Calm', 'Healthy', '2024-02-01', 2, '/placeholder.svg?height=300&width=400', 1),
('Mia', 'Chihuahua', 2, 'Female', 'Small', 'Mia is a tiny dog with a big personality. She loves to cuddle and would do well in a quiet home with adults.', 'Affectionate,Alert,Playful', 'Healthy', '2024-02-10', 2, '/placeholder.svg?height=300&width=400', 1),

-- Second Chance Animal Shelter dogs
('Rocky', 'Pit Bull Mix', 4, 'Male', 'Large', 'Rocky is a sweet and loving dog who just wants to be part of a family. He is great with kids and loves belly rubs.', 'Friendly,Loyal,Gentle', 'Healthy', '2024-01-20', 3, '/placeholder.svg?height=300&width=400', 1),
('Bella', 'Golden Retriever', 6, 'Female', 'Large', 'Bella is a senior dog with so much love to give. She enjoys leisurely walks and quiet evenings by the fireplace.', 'Calm,Loving,Patient', 'Senior care needed', '2024-01-05', 3, '/placeholder.svg?height=300&width=400', 1),
('Ziggy', 'Beagle Mix', 1, 'Male', 'Medium', 'Ziggy is a young, playful pup who loves to explore and sniff everything. He would benefit from puppy training classes.', 'Playful,Curious,Energetic', 'Healthy', '2024-02-20', 3, '/placeholder.svg?height=300&width=400', 1),

-- Furry Friends Foundation dogs
('Daisy', 'Labrador Mix', 3, 'Female', 'Large', 'Daisy is a water-loving dog who enjoys swimming and playing fetch. She would love an active family who enjoys outdoor activities.', 'Active,Friendly,Loyal', 'Healthy', '2024-01-25', 4, '/placeholder.svg?height=300&width=400', 1),
('Oscar', 'Dachshund', 4, 'Male', 'Small', 'Oscar is a charming little sausage dog who loves to burrow under blankets and follow his humans around the house.', 'Affectionate,Curious,Loyal', 'Healthy', '2024-02-05', 4, '/placeholder.svg?height=300&width=400', 1),

-- Paws & Hearts Sanctuary dogs
('Ruby', 'Australian Cattle Dog', 2, 'Female', 'Medium', 'Ruby is an incredibly smart and active dog who needs a job to do. She would excel in agility training or as a hiking companion.', 'Intelligent,Active,Loyal', 'Healthy', '2024-02-15', 5, '/placeholder.svg?height=300&width=400', 1),
('Buster', 'Mixed Breed', 7, 'Male', 'Medium', 'Buster is a sweet senior who has been overlooked for too long. He just wants a comfortable home where he can spend his golden years.', 'Gentle,Calm,Loving', 'Senior care needed', '2023-12-01', 5, '/placeholder.svg?height=300&width=400', 1);

-- Add some sample adoption requests for testing
INSERT OR IGNORE INTO adoption_requests (dog_id, applicant_name, applicant_email, applicant_phone, address, living_situation, experience, why_adopt, status, request_date) VALUES
(1, 'Sarah Johnson', 'sarah.johnson@email.com', '(555) 123-4567', '123 Main St, Austin, TX', 'Own home with large fenced yard', 'Have had dogs for 10+ years', 'Max would be perfect for our active family with two kids who love dogs.', 'pending', '2024-02-25'),
(3, 'Mike Chen', 'mike.chen@email.com', '(555) 987-6543', '456 Oak Ave, Houston, TX', 'Apartment with nearby dog park', 'First-time dog owner but very committed', 'I work from home and can provide Buddy with lots of attention and training.', 'pending', '2024-02-24'),
(5, 'Emily Rodriguez', 'emily.r@email.com', '(555) 456-7890', '789 Pine St, Dallas, TX', 'House with medium yard', 'Volunteer at local shelter', 'Charlie reminds me of my childhood dog. I have experience with senior dogs and want to give him a loving home.', 'approved', '2024-02-20');
