<?php
require_once 'database.php';

/**
 * Base User Class
 * Handles user authentication and basic user operations
 */
class User {
    protected $db;
    protected $id;
    protected $full_name;
    protected $email;
    protected $role;
    protected $date_added;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Getters
    public function getId() { return $this->id; }
    public function getFullName() { return $this->full_name; }
    public function getEmail() { return $this->email; }
    public function getRole() { return $this->role; }
    public function getDateAdded() { return $this->date_added; }

    // Setters
    public function setId($id) { $this->id = $id; }
    public function setFullName($full_name) { $this->full_name = $full_name; }
    public function setEmail($email) { $this->email = $email; }
    public function setRole($role) { $this->role = $role; }

   
    public function register($full_name, $email, $password, $role = 'student') {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $sql = "INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([$full_name, $email, $hashed_password, $role]);
            
            if ($result) {
                $this->id = $this->db->lastInsertId();
                $this->full_name = $full_name;
                $this->email = $email;
                $this->role = $role;
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Registration error: " . $e->getMessage());
            return false;
        }
    }

   
    public function login($email, $password) {
        try {
            $sql = "SELECT * FROM users WHERE email = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $this->id = $user['id'];
                $this->full_name = $user['full_name'];
                $this->email = $user['email'];
                $this->role = $user['role'];
                $this->date_added = $user['date_added'];
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            return false;
        }
    }

    
    public function emailExists($email) {
        try {
            $sql = "SELECT COUNT(*) FROM users WHERE email = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$email]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Email check error: " . $e->getMessage());
            return false;
        }
    }

    
    public function getUserById($id) {
        try {
            $sql = "SELECT * FROM users WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            $user = $stmt->fetch();

            if ($user) {
                $this->id = $user['id'];
                $this->full_name = $user['full_name'];
                $this->email = $user['email'];
                $this->role = $user['role'];
                $this->date_added = $user['date_added'];
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Get user error: " . $e->getMessage());
            return false;
        }
    }

    public function updateProfile($id, $full_name, $email) {
        try {
            $sql = "UPDATE users SET full_name = ?, email = ? WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$full_name, $email, $id]);
        } catch (PDOException $e) {
            error_log("Update profile error: " . $e->getMessage());
            return false;
        }
    }

    
    public function startSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION['user_id'] = $this->id;
        $_SESSION['user_name'] = $this->full_name;
        $_SESSION['user_email'] = $this->email;
        $_SESSION['user_role'] = $this->role;
    }

  
    public static function isLoggedIn() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']);
    }

    public static function getCurrentUser() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['user_id'])) {
            $user = new User();
            if ($user->getUserById($_SESSION['user_id'])) {
                return $user;
            }
        }
        return null;
    }

  
    public static function logout() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        session_destroy();
        header('Location: ../index.php');
        exit();
    }
}
?>
