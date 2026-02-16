<?php
/**
 * User Class
 * Handles user authentication and management
 */

class User {
    private $conn;
    private $table = 'users';

    public $id;
    public $name;
    public $email;
    public $phone;
    public $password;
    public $role;
    public $status;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Login user
    public function login($email, $password) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = ? AND status = 'active'";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (md5($password) === $user['password']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                return true;
            }
        }
        return false;
    }

    // Register user
    public function register($name, $email, $phone, $password) {
        $query = "INSERT INTO " . $this->table . " (name, email, phone, password, role, status) 
                  VALUES (?, ?, ?, ?, 'customer', 'active')";
        $stmt = $this->conn->prepare($query);
        $hashed_password = md5($password);
        $stmt->bind_param('ssss', $name, $email, $phone, $hashed_password);
        return $stmt->execute();
    }

    // Get user by ID
    public function getUserById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Get all staff members
    public function getStaffMembers() {
        $query = "SELECT * FROM " . $this->table . " WHERE role = 'staff' AND status = 'active'";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Logout
    public function logout() {
        session_destroy();
        return true;
    }

    // Check if user is logged in
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Check if user is admin
    public static function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
}
?>
