<?php
/**
 * ServiceRecord Class
 * Handles service execution records
 */

class ServiceRecord {
    private $conn;
    private $table = 'service_records';

    public $id;
    public $appointment_id;
    public $start_time;
    public $end_time;
    public $technician_id;
    public $notes;
    public $status;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Get all service records
    public function getAll() {
        $query = "SELECT sr.*, a.customer_id, c.name as customer_name, 
                  s.name as service_name, u.name as technician_name
                  FROM " . $this->table . " sr
                  LEFT JOIN appointments a ON sr.appointment_id = a.id
                  LEFT JOIN customers c ON a.customer_id = c.id
                  LEFT JOIN services s ON a.service_id = s.id
                  LEFT JOIN users u ON sr.technician_id = u.id
                  ORDER BY sr.created_at DESC";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get service record by ID
    public function getById($id) {
        $query = "SELECT sr.*, a.customer_id, c.name as customer_name, 
                  s.name as service_name, u.name as technician_name
                  FROM " . $this->table . " sr
                  LEFT JOIN appointments a ON sr.appointment_id = a.id
                  LEFT JOIN customers c ON a.customer_id = c.id
                  LEFT JOIN services s ON a.service_id = s.id
                  LEFT JOIN users u ON sr.technician_id = u.id
                  WHERE sr.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Create service record
    public function create($appointment_id, $start_time, $end_time, $technician_id, $notes, $status = 'in-progress') {
        $query = "INSERT INTO " . $this->table . " 
                  (appointment_id, start_time, end_time, technician_id, notes, status) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('ississ', $appointment_id, $start_time, $end_time, $technician_id, $notes, $status);
        return $stmt->execute();
    }

    // Update service record
    public function update($id, $start_time, $end_time, $technician_id, $notes, $status) {
        $query = "UPDATE " . $this->table . " 
                  SET start_time = ?, end_time = ?, technician_id = ?, notes = ?, status = ? 
                  WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('ssissi', $start_time, $end_time, $technician_id, $notes, $status, $id);
        return $stmt->execute();
    }

    // Get service records by appointment
    public function getByAppointmentId($appointment_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE appointment_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $appointment_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Get service records by technician
    public function getByTechnicianId($technician_id) {
        $query = "SELECT sr.*, a.customer_id, c.name as customer_name, s.name as service_name
                  FROM " . $this->table . " sr
                  LEFT JOIN appointments a ON sr.appointment_id = a.id
                  LEFT JOIN customers c ON a.customer_id = c.id
                  LEFT JOIN services s ON a.service_id = s.id
                  WHERE sr.technician_id = ?
                  ORDER BY sr.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $technician_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Get completed service count
    public function getCompletedCount() {
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " WHERE status = 'completed'";
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        return $row['count'];
    }
}
?>
