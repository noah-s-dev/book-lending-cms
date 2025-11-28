<?php
/**
 * User Model Class
 * Handles user-related database operations
 */

require_once __DIR__ . '/../config/config.php';

class User {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database;
    }
    
    /**
     * Create a new user
     * @param array $userData
     * @return bool|int Returns user ID on success, false on failure
     */
    public function create($userData) {
        try {
            // Validate required fields
            $required = ['username', 'email', 'password', 'first_name', 'last_name'];
            foreach ($required as $field) {
                if (empty($userData[$field])) {
                    throw new Exception("Field '$field' is required");
                }
            }
            
            // Validate email format
            if (!Security::validateEmail($userData['email'])) {
                throw new Exception("Invalid email format");
            }
            
            // Validate password length
            if (strlen($userData['password']) < PASSWORD_MIN_LENGTH) {
                throw new Exception("Password must be at least " . PASSWORD_MIN_LENGTH . " characters long");
            }
            
            // Check if username or email already exists
            if ($this->usernameExists($userData['username'])) {
                throw new Exception("Username already exists");
            }
            
            if ($this->emailExists($userData['email'])) {
                throw new Exception("Email already exists");
            }
            
            // Hash password
            $passwordHash = Security::hashPassword($userData['password']);
            
            // Insert user
            $query = "INSERT INTO users (username, email, password_hash, first_name, last_name) 
                     VALUES (:username, :email, :password_hash, :first_name, :last_name)";
            
            $params = [
                ':username' => Security::sanitizeInput($userData['username']),
                ':email' => Security::sanitizeInput($userData['email']),
                ':password_hash' => $passwordHash,
                ':first_name' => Security::sanitizeInput($userData['first_name']),
                ':last_name' => Security::sanitizeInput($userData['last_name'])
            ];
            
            $this->db->execute($query, $params);
            return $this->db->lastInsertId();
            
        } catch (Exception $e) {
            error_log("User creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Authenticate user login
     * @param string $username
     * @param string $password
     * @return array|false Returns user data on success, false on failure
     */
    public function authenticate($username, $password) {
        try {
            $query = "SELECT id, username, email, password_hash, first_name, last_name 
                     FROM users WHERE username = :username OR email = :email";
            
            $stmt = $this->db->execute($query, [':username' => $username, ':email' => $username]);
            $user = $stmt->fetch();
            
            if ($user && Security::verifyPassword($password, $user['password_hash'])) {
                // Remove password hash from returned data
                unset($user['password_hash']);
                return $user;
            }
            
            return false;
            
        } catch (Exception $e) {
            error_log("Authentication error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user by ID
     * @param int $userId
     * @return array|false
     */
    public function getById($userId) {
        try {
            $query = "SELECT id, username, email, first_name, last_name, created_at 
                     FROM users WHERE id = :id";
            
            $stmt = $this->db->execute($query, [':id' => $userId]);
            return $stmt->fetch();
            
        } catch (Exception $e) {
            error_log("Get user error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update user profile
     * @param int $userId
     * @param array $userData
     * @return bool
     */
    public function update($userId, $userData) {
        try {
            $allowedFields = ['first_name', 'last_name', 'email'];
            $updateFields = [];
            $params = [':id' => $userId];
            
            foreach ($allowedFields as $field) {
                if (isset($userData[$field]) && !empty($userData[$field])) {
                    $updateFields[] = "$field = :$field";
                    $params[":$field"] = Security::sanitizeInput($userData[$field]);
                }
            }
            
            if (empty($updateFields)) {
                return false;
            }
            
            // Check email uniqueness if email is being updated
            if (isset($userData['email'])) {
                if (!Security::validateEmail($userData['email'])) {
                    throw new Exception("Invalid email format");
                }
                
                $query = "SELECT id FROM users WHERE email = :email AND id != :user_id";
                $stmt = $this->db->execute($query, [':email' => $userData['email'], ':user_id' => $userId]);
                if ($stmt->fetch()) {
                    throw new Exception("Email already exists");
                }
            }
            
            $query = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = :id";
            $this->db->execute($query, $params);
            
            return true;
            
        } catch (Exception $e) {
            error_log("User update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Change user password
     * @param int $userId
     * @param string $currentPassword
     * @param string $newPassword
     * @return bool
     */
    public function changePassword($userId, $currentPassword, $newPassword) {
        try {
            // Get current password hash
            $query = "SELECT password_hash FROM users WHERE id = :id";
            $stmt = $this->db->execute($query, [':id' => $userId]);
            $user = $stmt->fetch();
            
            if (!$user || !Security::verifyPassword($currentPassword, $user['password_hash'])) {
                throw new Exception("Current password is incorrect");
            }
            
            if (strlen($newPassword) < PASSWORD_MIN_LENGTH) {
                throw new Exception("New password must be at least " . PASSWORD_MIN_LENGTH . " characters long");
            }
            
            $newPasswordHash = Security::hashPassword($newPassword);
            
            $query = "UPDATE users SET password_hash = :password_hash WHERE id = :id";
            $this->db->execute($query, [':password_hash' => $newPasswordHash, ':id' => $userId]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Password change error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Check if username exists
     * @param string $username
     * @return bool
     */
    private function usernameExists($username) {
        $query = "SELECT id FROM users WHERE username = :username";
        $stmt = $this->db->execute($query, [':username' => $username]);
        return $stmt->fetch() !== false;
    }
    
    /**
     * Check if email exists
     * @param string $email
     * @return bool
     */
    private function emailExists($email) {
        $query = "SELECT id FROM users WHERE email = :email";
        $stmt = $this->db->execute($query, [':email' => $email]);
        return $stmt->fetch() !== false;
    }
}
?>

