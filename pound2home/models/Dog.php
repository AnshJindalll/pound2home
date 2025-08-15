<?php
require_once 'config/database.php';

class Dog {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function getAll($filters = []) {
        $sql = "SELECT d.*, p.name as pound_name, p.address as pound_address 
                FROM dogs d 
                JOIN pounds p ON d.pound_id = p.id 
                WHERE d.status = 'available'";
        $params = [];
        
        if (!empty($filters['pound_id'])) {
            $sql .= " AND d.pound_id = ?";
            $params[] = $filters['pound_id'];
        }
        
        if (!empty($filters['size'])) {
            $sql .= " AND d.size = ?";
            $params[] = $filters['size'];
        }
        
        if (!empty($filters['sex'])) {
            $sql .= " AND d.sex = ?";
            $params[] = $filters['sex'];
        }
        
        $sql .= " ORDER BY d.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT d.*, p.name as pound_name, p.address as pound_address, p.phone as pound_phone 
            FROM dogs d 
            JOIN pounds p ON d.pound_id = p.id 
            WHERE d.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO dogs (pound_id, name, sex, age_years, size, breed, color, vaccinated, sterilized, temperament_tags, description, photos) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['pound_id'], $data['name'], $data['sex'], $data['age_years'],
            $data['size'], $data['breed'], $data['color'], $data['vaccinated'],
            $data['sterilized'], $data['temperament_tags'], $data['description'], $data['photos']
        ]);
    }
    
    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE dogs SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
    
    public function getPhotos($id) {
        $dog = $this->getById($id);
        if ($dog && $dog['photos']) {
            return explode(',', $dog['photos']);
        }
        return [];
    }
}
?>
