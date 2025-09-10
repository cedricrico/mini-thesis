<?php
require_once __DIR__ . '/../config/database.php';

class Flight {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    /**
     * Search for flights based on criteria
     * @param string $departure_airport Departure airport code
     * @param string $arrival_airport Arrival airport code
     * @param string $departure_date Departure date (YYYY-MM-DD)
     * @param int $passengers Number of passengers
     * @return array Array of flights matching criteria
     */
    public function searchFlights($departure_airport, $arrival_airport, $departure_date, $passengers = 1) {
        try {
            $query = "SELECT f.id, f.flight_number, a1.airport_code as departure_code, 
                      a1.airport_name as departure_airport, a1.city as departure_city, 
                      a2.airport_code as arrival_code, a2.airport_name as arrival_airport, 
                      a2.city as arrival_city, f.departure_date, f.departure_time, 
                      f.arrival_date, f.arrival_time, f.price, f.available_seats, 
                      al.airline_name, f.aircraft_type 
                      FROM flights f 
                      JOIN airports a1 ON f.departure_airport_id = a1.id 
                      JOIN airports a2 ON f.arrival_airport_id = a2.id 
                      JOIN airlines al ON f.airline_id = al.id 
                      WHERE a1.airport_code = :departure_airport 
                      AND a2.airport_code = :arrival_airport 
                      AND f.departure_date = :departure_date 
                      AND f.available_seats >= :passengers 
                      AND f.status = 'scheduled' 
                      ORDER BY f.departure_time ASC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':departure_airport', $departure_airport);
            $stmt->bindParam(':arrival_airport', $arrival_airport);
            $stmt->bindParam(':departure_date', $departure_date);
            $stmt->bindParam(':passengers', $passengers, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Get flight by ID
     * @param int $id Flight ID
     * @return array|bool Flight data or false if not found
     */
    public function getFlightById($id) {
        try {
            $query = "SELECT f.*, a1.airport_code as departure_code, 
                      a1.airport_name as departure_airport, a1.city as departure_city, 
                      a2.airport_code as arrival_code, a2.airport_name as arrival_airport, 
                      a2.city as arrival_city, al.airline_name 
                      FROM flights f 
                      JOIN airports a1 ON f.departure_airport_id = a1.id 
                      JOIN airports a2 ON f.arrival_airport_id = a2.id 
                      JOIN airlines al ON f.airline_id = al.id 
                      WHERE f.id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * Get all available flights
     * @return array Array of flights
     */
    public function getAllAvailableFlights() {
        try {
            $query = "SELECT f.id, f.flight_number, a1.airport_code as departure_code, 
                      a1.airport_name as departure_airport, a1.city as departure_city, 
                      a2.airport_code as arrival_code, a2.airport_name as arrival_airport, 
                      a2.city as arrival_city, f.departure_date, f.departure_time, 
                      f.arrival_date, f.arrival_time, f.price, f.available_seats, 
                      al.airline_name, f.aircraft_type 
                      FROM flights f 
                      JOIN airports a1 ON f.departure_airport_id = a1.id 
                      JOIN airports a2 ON f.arrival_airport_id = a2.id 
                      JOIN airlines al ON f.airline_id = al.id 
                      WHERE f.status = 'scheduled' 
                      AND f.departure_date >= CURDATE() 
                      ORDER BY f.departure_date ASC, f.departure_time ASC 
                      LIMIT 20";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
}
?>