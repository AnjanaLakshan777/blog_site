<?php
/**
 * User Model
 * Handles all user-related database operations
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Create a new user
     */
    public function create($data) {
        try {
            // Validate input
            if (empty($data['username']) || empty($data['email']) || empty($data['password'])) {
                throw new Exception("Username, email, and password are required.");
            }

            if (!validateEmail($data['email'])) {
                throw new Exception("Invalid email format.");
            }

            if (!validatePassword($data['password'])) {
                $minLength = defined('PASSWORD_MIN_LENGTH') ? PASSWORD_MIN_LENGTH : 6;
                throw new Exception("Password must be at least " . $minLength . " characters long.");
            }

            // Check if username or email already exists
            if ($this->findByUsername($data['username'])) {
                throw new Exception("Username already exists.");
            }

            if ($this->findByEmail($data['email'])) {
                throw new Exception("Email already exists.");
            }

            // Hash password
            $hashedPassword = hashPassword($data['password']);

            // Prepare data with defaults
            $firstName = isset($data['first_name']) ? sanitize($data['first_name']) : '';
            $middleName = isset($data['middle_name']) ? sanitize($data['middle_name']) : null;
            $lastName = isset($data['last_name']) ? sanitize($data['last_name']) : '';
            $username = sanitize($data['username']);
            $email = sanitize($data['email']);
            $role = isset($data['role']) ? sanitize($data['role']) : null;

            // Insert user
            $stmt = $this->db->prepare("INSERT INTO user (first_name, middle_name, last_name, username, email, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$firstName, $middleName, $lastName, $username, $email, $hashedPassword, $role]);

            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            error_log("User creation error: " . $e->getMessage());
            throw new Exception("Failed to create user. Please try again.");
        }
    }

    /**
     * Find user by username
     */
    public function findByUsername($username) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM user WHERE username = ?");
            $stmt->execute([$username]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("User find error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Find user by email
     */
    public function findByEmail($email) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM user WHERE email = ?");
            $stmt->execute([$email]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("User find error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Find user by ID
     */
    public function findById($id) {
        try {
            $stmt = $this->db->prepare("SELECT id, first_name, middle_name, last_name, username, email, role, profile_image, pronouns, bio, created_at, updated_at FROM user WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("User find error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Authenticate user (by email)
     */
    public function authenticate($email, $password) {
        try {
            $user = $this->findByEmail($email);
            
            if (!$user) {
                return false;
            }

            if (!verifyPassword($password, $user['password'])) {
                return false;
            }

            // Return user data without password
            unset($user['password']);
            
            // Add full URL to profile image if exists
            if (!empty($user['profile_image'])) {
                $user['profile_image'] = '/blog_site/' . $user['profile_image'];
            }
            
            return $user;
        } catch (Exception $e) {
            error_log("Authentication error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update user profile
     */
    public function update($id, $data) {
        try {
            $allowedFields = ['first_name', 'middle_name', 'last_name', 'username', 'email', 'role', 'pronouns', 'bio'];
            $updates = [];
            $values = [];

            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $updates[] = "$field = ?";
                    $values[] = $field === 'bio' ? $data[$field] : sanitize($data[$field]);
                }
            }

            if (empty($updates)) {
                return false;
            }

            $values[] = $id;
            $sql = "UPDATE user SET " . implode(', ', $updates) . " WHERE id = ?";

            $stmt = $this->db->prepare($sql);
            return $stmt->execute($values);
        } catch (PDOException $e) {
            error_log("User update error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update profile image
     */
    public function updateProfileImage($id, $imagePath) {
        try {
            $stmt = $this->db->prepare("UPDATE user SET profile_image = ? WHERE id = ?");
            return $stmt->execute([$imagePath, $id]);
        } catch (PDOException $e) {
            error_log("Profile image update error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get full name
     */
    public function getFullName($user) {
        $name = $user['first_name'];
        if (!empty($user['middle_name'])) {
            $name .= ' ' . $user['middle_name'];
        }
        $name .= ' ' . $user['last_name'];
        return trim($name);
    }
}
