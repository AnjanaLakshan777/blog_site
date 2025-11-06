<?php
/**
 * Auth Controller
 * Handles user authentication (register, login, logout) and profile management
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Show login page
     */
    public function showLogin() {
        // Redirect if already logged in
        if (isLoggedIn()) {
            header('Location: /blog_site/index.php');
            exit();
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Handle login form submission
     */
    public function login() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception("Invalid request method.");
            }

            $email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
            $password = isset($_POST['password']) ? $_POST['password'] : '';

            // Validate input
            if (empty($email) || empty($password)) {
                throw new Exception("Email and password are required.");
            }

            // Authenticate user (by email)
            $user = $this->userModel->authenticate($email, $password);
            
            if (!$user) {
                throw new Exception("Invalid email or password.");
            }

            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'] ?? null;
            $_SESSION['first_name'] = $user['first_name'] ?? '';
            $_SESSION['last_name'] = $user['last_name'] ?? '';
            $_SESSION['profile_image'] = $user['profile_image'] ?? null;
            $_SESSION['user'] = $user; // Store full user object

            // Redirect to home page
            redirect('/blog_site/index.php', 'Welcome back, ' . ($user['first_name'] ?? $user['username']) . '!');
        } catch (Exception $e) {
            setError($e->getMessage());
            header('Location: /blog_site/index.php?action=login');
            exit();
        }
    }

    /**
     * Show register page
     */
    public function showRegister() {
        // Redirect if already logged in
        if (isLoggedIn()) {
            header('Location: /blog_site/index.php');
            exit();
        }
        require_once __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Handle registration form submission
     */
    public function register() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception("Invalid request method.");
            }

            $data = [
                'first_name' => isset($_POST['first_name']) ? sanitize($_POST['first_name']) : '',
                'middle_name' => isset($_POST['middle_name']) ? sanitize($_POST['middle_name']) : null,
                'last_name' => isset($_POST['last_name']) ? sanitize($_POST['last_name']) : '',
                'username' => isset($_POST['username']) ? sanitize($_POST['username']) : '',
                'email' => isset($_POST['email']) ? sanitize($_POST['email']) : '',
                'password' => isset($_POST['password']) ? $_POST['password'] : '',
                'role' => isset($_POST['role']) ? sanitize($_POST['role']) : null
            ];

            // Validate input
            if (empty($data['first_name']) || empty($data['last_name']) || empty($data['username']) || empty($data['email']) || empty($data['password'])) {
                throw new Exception("First name, last name, username, email, and password are required.");
            }

            if ($data['password'] !== (isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '')) {
                throw new Exception("Passwords do not match.");
            }

            // Create user
            $userId = $this->userModel->create($data);

            // Auto-login after registration
            $user = $this->userModel->findById($userId);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'] ?? null;
            $_SESSION['first_name'] = $user['first_name'] ?? '';
            $_SESSION['last_name'] = $user['last_name'] ?? '';
            $_SESSION['user'] = $user;

            // Redirect to home page
            redirect('/blog_site/index.php', 'Registration successful! Welcome, ' . $data['first_name'] . '!');
        } catch (Exception $e) {
            setError($e->getMessage());
            header('Location: /blog_site/index.php?action=register');
            exit();
        }
    }

    /**
     * Handle logout
     */
    public function logout() {
        // Destroy session
        session_destroy();
        
        // Clear session cookie
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }

        // Redirect to home page
        redirect('/blog_site/index.php', 'You have been logged out successfully.');
    }

    /**
     * Update user profile
     */
    public function updateProfile() {
        requireLogin();

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception("Invalid request method.");
            }

            $data = [];
            $allowedFields = ['first_name', 'middle_name', 'last_name', 'username', 'email', 'role', 'pronouns', 'bio'];

            foreach ($allowedFields as $field) {
                if (isset($_POST[$field])) {
                    $data[$field] = sanitize($_POST[$field]);
                }
            }

            // Update password if provided
            if (!empty($_POST['password'])) {
                if (!validatePassword($_POST['password'])) {
                    throw new Exception("Password must be at least " . (defined('PASSWORD_MIN_LENGTH') ? PASSWORD_MIN_LENGTH : 6) . " characters long.");
                }
                // Note: Password update would need separate handling
            }

            // Update profile
            if ($this->userModel->update(getCurrentUserId(), $data)) {
                // Refresh user data in session
                $user = $this->userModel->findById(getCurrentUserId());
                $_SESSION['user'] = $user;
                $_SESSION['username'] = $user['username'];
                $_SESSION['first_name'] = $user['first_name'] ?? '';
                $_SESSION['last_name'] = $user['last_name'] ?? '';

                redirect('/blog_site/index.php?action=profile', 'Profile updated successfully!');
            } else {
                throw new Exception("Failed to update profile.");
            }
        } catch (Exception $e) {
            setError($e->getMessage());
            header('Location: /blog_site/index.php?action=profile');
            exit();
        }
    }

    /**
     * Upload profile image
     */
    public function uploadProfileImage() {
        requireLogin();

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['image'])) {
                throw new Exception("No image file provided.");
            }

            $file = $_FILES['image'];
            
            // Validate file type
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            
            if (!in_array($fileExt, $allowed)) {
                throw new Exception('Invalid file type. Allowed: ' . implode(', ', $allowed));
            }

            // Validate file size (5MB max)
            $maxSize = 5 * 1024 * 1024;
            if ($file['size'] > $maxSize) {
                throw new Exception('File too large. Maximum size is 5MB.');
            }

            // Upload directory
            $uploadDir = __DIR__ . '/../uploads/profile_images/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Generate unique filename
            $fileName = uniqid() . '.' . $fileExt;
            $targetFile = $uploadDir . $fileName;

            if (move_uploaded_file($file['tmp_name'], $targetFile)) {
                $imagePath = 'uploads/profile_images/' . $fileName;
                
                // Update database
                if ($this->userModel->updateProfileImage(getCurrentUserId(), $imagePath)) {
                    // Update session
                    $_SESSION['profile_image'] = '/blog_site/' . $imagePath;
                    $_SESSION['user']['profile_image'] = '/blog_site/' . $imagePath;
                    
                    redirect('/blog_site/index.php?action=profile', 'Profile image updated successfully!');
                } else {
                    // Delete uploaded file if DB update failed
                    unlink($targetFile);
                    throw new Exception("Failed to update profile image in database.");
                }
            } else {
                throw new Exception("Failed to upload image.");
            }
        } catch (Exception $e) {
            setError($e->getMessage());
            header('Location: /blog_site/index.php?action=profile');
            exit();
        }
    }
}
