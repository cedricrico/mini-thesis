<?php
require_once __DIR__ . '/../config/database.php';

class Airport {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    /**
     * Get all airports from the database
     * @return array Array of airports
     */
    public function getAllAirports() {
        try {
            $query = "SELECT * FROM airports ORDER BY city ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Get airport by ID
     * @param int $id Airport ID
     * @return array|bool Airport data or false if not found
     */
    public function getAirportById($id) {
        try {
            $query = "SELECT * FROM airports WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * Get airport by airport code
     * @param string $code Airport code
     * @return array|bool Airport data or false if not found
     */
    public function getAirportByCode($code) {
        try {
            $query = "SELECT * FROM airports WHERE airport_code = :code";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':code', $code);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>