<?php
/**
 * Payment Class
 * Handles payment processing and management
 */

class Payment {
    private $conn;
    private $table = 'payments';

    public $id;
    public $appointment_id;
    public $amount;
    public $payment_method;
    public $status;
    public $transaction_id;
    public $notes;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Get all payments
    public function getAll() {
        $query = "SELECT p.*, a.appointment_date, c.name as customer_name, 
                  s.name as service_name
                  FROM " . $this->table . " p
                  LEFT JOIN appointments a ON p.appointment_id = a.id
                  LEFT JOIN customers c ON a.customer_id = c.id
                  LEFT JOIN services s ON a.service_id = s.id
                  ORDER BY p.created_at DESC";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get payment by ID
    public function getById($id) {
        $query = "SELECT p.*, a.appointment_date, c.name as customer_name, 
                  s.name as service_name
                  FROM " . $this->table . " p
                  LEFT JOIN appointments a ON p.appointment_id = a.id
                  LEFT JOIN customers c ON a.customer_id = c.id
                  LEFT JOIN services s ON a.service_id = s.id
                  WHERE p.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Create payment
    public function create($appointment_id, $amount, $payment_method = 'cash', $transaction_id = '', $notes = '') {
        $status = 'pending';
        $query = "INSERT INTO " . $this->table . " 
                  (appointment_id, amount, payment_method, status, transaction_id, notes) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('idssss', $appointment_id, $amount, $payment_method, $status, $transaction_id, $notes);
        return $stmt->execute();
    }

    // Update payment
    public function update($id, $amount, $payment_method, $status, $transaction_id, $notes) {
        $query = "UPDATE " . $this->table . " 
                  SET amount = ?, payment_method = ?, status = ?, transaction_id = ?, notes = ? 
                  WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('dssssi', $amount, $payment_method, $status, $transaction_id, $notes, $id);
        return $stmt->execute();
    }

    // Complete payment
    public function completePayment($id) {
        $status = 'completed';
        $query = "UPDATE " . $this->table . " SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('si', $status, $id);
        return $stmt->execute();
    }

    // Get payments by status
    public function getByStatus($status) {
        $query = "SELECT p.*, a.appointment_date, c.name as customer_name, 
                  s.name as service_name
                  FROM " . $this->table . " p
                  LEFT JOIN appointments a ON p.appointment_id = a.id
                  LEFT JOIN customers c ON a.customer_id = c.id
                  LEFT JOIN services s ON a.service_id = s.id
                  WHERE p.status = ?
                  ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('s', $status);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Get payments by appointment
    public function getByAppointmentId($appointment_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE appointment_id = ? ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $appointment_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Get total revenue
    public function getTotalRevenue() {
        $query = "SELECT SUM(amount) as total FROM " . $this->table . " WHERE status = 'completed'";
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }

    // Get pending payments amount
    public function getPendingAmount() {
        $query = "SELECT SUM(amount) as total FROM " . $this->table . " WHERE status = 'pending'";
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }

    // Get completed payments count
    public function getCompletedCount() {
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " WHERE status = 'completed'";
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        return $row['count'];
    }
}
?>
