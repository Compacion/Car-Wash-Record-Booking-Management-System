<?php
/**
 * Appointment Class
 * Handles appointment booking and management
 */

class Appointment {
    private $conn;
    private $table = 'appointments';

    public $id;
    public $customer_id;
    public $service_id;
    public $appointment_date;
    public $status;
    public $notes;
    public $assigned_staff;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Get all appointments
    public function getAll() {
        $query = "SELECT a.*, c.name as customer_name, c.phone as customer_phone, 
                  s.name as service_name, s.price, u.name as staff_name
                  FROM " . $this->table . " a
                  LEFT JOIN customers c ON a.customer_id = c.id
                  LEFT JOIN services s ON a.service_id = s.id
                  LEFT JOIN users u ON a.assigned_staff = u.id
                  ORDER BY a.appointment_date DESC";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get appointment by ID
    public function getById($id) {
        $query = "SELECT a.*, c.name as customer_name, c.phone as customer_phone, 
                  s.name as service_name, s.price, u.name as staff_name
                  FROM " . $this->table . " a
                  LEFT JOIN customers c ON a.customer_id = c.id
                  LEFT JOIN services s ON a.service_id = s.id
                  LEFT JOIN users u ON a.assigned_staff = u.id
                  WHERE a.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Create appointment
    public function create($customer_id, $service_id, $appointment_date, $notes = '', $assigned_staff = null) {
        $status = 'pending';
        $query = "INSERT INTO " . $this->table . " 
                  (customer_id, service_id, appointment_date, status, notes, assigned_staff) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('iissi', $customer_id, $service_id, $appointment_date, $status, $notes, $assigned_staff);
        return $stmt->execute();
    }

    // Update appointment
    public function update($id, $customer_id, $service_id, $appointment_date, $status, $notes, $assigned_staff) {
        $query = "UPDATE " . $this->table . " 
                  SET customer_id = ?, service_id = ?, appointment_date = ?, status = ?, notes = ?, assigned_staff = ? 
                  WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('iisssi', $customer_id, $service_id, $appointment_date, $status, $notes, $assigned_staff, $id);
        return $stmt->execute();
    }

    // Update appointment status
    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table . " SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('si', $status, $id);
        return $stmt->execute();
    }

    // Get appointments by status
    public function getByStatus($status) {
        $query = "SELECT a.*, c.name as customer_name, c.phone as customer_phone, 
                  s.name as service_name, s.price, u.name as staff_name
                  FROM " . $this->table . " a
                  LEFT JOIN customers c ON a.customer_id = c.id
                  LEFT JOIN services s ON a.service_id = s.id
                  LEFT JOIN users u ON a.assigned_staff = u.id
                  WHERE a.status = ?
                  ORDER BY a.appointment_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('s', $status);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Get appointments for date range
    public function getByDateRange($start_date, $end_date) {
        $query = "SELECT a.*, c.name as customer_name, c.phone as customer_phone, 
                  s.name as service_name, s.price, u.name as staff_name
                  FROM " . $this->table . " a
                  LEFT JOIN customers c ON a.customer_id = c.id
                  LEFT JOIN services s ON a.service_id = s.id
                  LEFT JOIN users u ON a.assigned_staff = u.id
                  WHERE a.appointment_date BETWEEN ? AND ?
                  ORDER BY a.appointment_date ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('ss', $start_date, $end_date);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Get total appointments count
    public function getTotalCount() {
        $query = "SELECT COUNT(*) as count FROM " . $this->table;
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        return $row['count'];
    }

    // Get pending appointments count
    public function getPendingCount() {
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " WHERE status = 'pending'";
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        return $row['count'];
    }
}
?>
