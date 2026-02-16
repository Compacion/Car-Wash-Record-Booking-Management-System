<?php
/**
 * Service Class
 * Handles service management
 */

class Service {
    private $conn;
    private $table = 'services';

    public $id;
    public $name;
    public $description;
    public $price;
    public $duration;
    public $status;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Get all active services
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " WHERE status = 'active' ORDER BY name ASC";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get service by ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Create service
    public function create($name, $description, $price, $duration) {
        $query = "INSERT INTO " . $this->table . " 
                  (name, description, price, duration) 
                  VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('ssdi', $name, $description, $price, $duration);
        return $stmt->execute();
    }

    // Update service
    public function update($id, $name, $description, $price, $duration) {
        $query = "UPDATE " . $this->table . " 
                  SET name = ?, description = ?, price = ?, duration = ? 
                  WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('ssdii', $name, $description, $price, $duration, $id);
        return $stmt->execute();
    }

    // Delete service (soft delete)
    public function delete($id) {
        $query = "UPDATE " . $this->table . " SET status = 'inactive' WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    // Get total services count
    public function getTotalCount() {
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " WHERE status = 'active'";
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        return $row['count'];
    }
}
?>
