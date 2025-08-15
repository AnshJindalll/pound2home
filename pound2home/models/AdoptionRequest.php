<?php
require_once 'config/database.php';

class AdoptionRequest {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO adoption_requests (dog_id, applicant_name, applicant_email, applicant_phone, city, home_type, has_kids, has_other_pets, message) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['dog_id'], $data['applicant_name'], $data['applicant_email'],
            $data['applicant_phone'], $data['city'], $data['home_type'],
            $data['has_kids'], $data['has_other_pets'], $data['message']
        ]);
    }
    
    public function getAll($status = null) {
        $sql = "SELECT ar.*, d.name as dog_name, d.photos as dog_photos, p.name as pound_name 
                FROM adoption_requests ar 
                JOIN dogs d ON ar.dog_id = d.id 
                JOIN pounds p ON d.pound_id = p.id";
        
        $params = [];
        if ($status) {
            $sql .= " WHERE ar.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY ar.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE adoption_requests SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT ar.*, d.name as dog_name, d.photos as dog_photos, p.name as pound_name 
            FROM adoption_requests ar 
            JOIN dogs d ON ar.dog_id = d.id 
            JOIN pounds p ON d.pound_id = p.id 
            WHERE ar.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
