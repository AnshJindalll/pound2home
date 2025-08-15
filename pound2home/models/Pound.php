<?php
require_once 'config/database.php';

class Pound {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM pounds ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM pounds WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getNearby($lat, $lng, $radius = 50) {
        // Simple distance calculation using Haversine formula
        $stmt = $this->db->prepare("
            SELECT *, 
            (6371 * acos(cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat)))) AS distance 
            FROM pounds 
            HAVING distance < ? 
            ORDER BY distance
        ");
        $stmt->execute([$lat, $lng, $lat, $radius]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO pounds (name, address, lat, lng, phone, email) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['name'], $data['address'], $data['lat'], 
            $data['lng'], $data['phone'], $data['email']
        ]);
    }
}
?>
