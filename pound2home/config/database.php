<?php
class Database {
    private $db_file = 'pound2home.db';
    private $pdo;
    
    public function __construct() {
        try {
            $this->pdo = new PDO('sqlite:' . $this->db_file);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->createTables();
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->pdo;
    }
    
    private function createTables() {
        // Create pounds table
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS pounds (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                address TEXT NOT NULL,
                lat REAL NOT NULL,
                lng REAL NOT NULL,
                phone TEXT,
                email TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        // Create dogs table
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS dogs (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                pound_id INTEGER NOT NULL,
                name TEXT NOT NULL,
                sex TEXT NOT NULL CHECK (sex IN ('Male', 'Female')),
                age_years INTEGER,
                size TEXT CHECK (size IN ('Small', 'Medium', 'Large')),
                breed TEXT,
                color TEXT,
                vaccinated INTEGER DEFAULT 0 CHECK (vaccinated IN (0, 1)),
                sterilized INTEGER DEFAULT 0 CHECK (sterilized IN (0, 1)),
                temperament_tags TEXT,
                description TEXT,
                status TEXT DEFAULT 'available' CHECK (status IN ('available', 'on_hold', 'adopted')),
                photos TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (pound_id) REFERENCES pounds (id)
            )
        ");
        
        // Create adoption_requests table
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS adoption_requests (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                dog_id INTEGER NOT NULL,
                applicant_name TEXT NOT NULL,
                applicant_email TEXT NOT NULL,
                applicant_phone TEXT NOT NULL,
                city TEXT NOT NULL,
                home_type TEXT,
                has_kids INTEGER DEFAULT 0 CHECK (has_kids IN (0, 1)),
                has_other_pets INTEGER DEFAULT 0 CHECK (has_other_pets IN (0, 1)),
                message TEXT,
                status TEXT DEFAULT 'pending' CHECK (status IN ('pending', 'approved', 'rejected')),
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (dog_id) REFERENCES dogs (id)
            )
        ");
    }
}
?>
