<?php
/**
 * Customer Class
 * Handles customer information management
 */

class Customer {
    private $conn;
    private $table = 'customers';

    public $id;
    public $name;
    public $email;
    public $phone;
    public $vehicle_make;
    public $vehicle_model;
    public $vehicle_year;
    public $vehicle_color;
    public $status;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Get all customers
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " WHERE status = 'active' ORDER BY name ASC";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get customer by ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Create customer
    public function create($name, $email, $phone, $vehicle_make, $vehicle_model, $vehicle_year, $vehicle_color) {
        $query = "INSERT INTO " . $this->table . " 
                  (name, email, phone, vehicle_make, vehicle_model, vehicle_year, vehicle_color) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('sssssss', $name, $email, $phone, $vehicle_make, $vehicle_model, $vehicle_year, $vehicle_color);
        return $stmt->execute();
    }

    // Update customer
    public function update($id, $name, $email, $phone, $vehicle_make, $vehicle_model, $vehicle_year, $vehicle_color) {
        $query = "UPDATE " . $this->table . " 
                  SET name = ?, email = ?, phone = ?, vehicle_make = ?, vehicle_model = ?, vehicle_year = ?, vehicle_color = ? 
                  WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('sssssssi', $name, $email, $phone, $vehicle_make, $vehicle_model, $vehicle_year, $vehicle_color, $id);
        return $stmt->execute();
    }

    // Delete customer (soft delete)
    public function delete($id) {
        $query = "UPDATE " . $this->table . " SET status = 'inactive' WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    // Search customers
    public function search($keyword) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE status = 'active' AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)
                  ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $search = '%' . $keyword . '%';
        $stmt->bind_param('sss', $search, $search, $search);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
