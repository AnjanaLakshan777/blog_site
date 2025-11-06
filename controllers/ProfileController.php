<?php
/**
 * Profile Controller
 * Handles user profile display and management
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/BlogPost.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

class ProfileController {
    private $userModel;
    private $blogModel;

    public function __construct() {
        $this->userModel = new User();
        $this->blogModel = new BlogPost();
    }

    /**
     * Show user profile page
     */
    public function show() {
        requireLogin();

        // Get current user info
        $user = $this->userModel->findById(getCurrentUserId());
        
        if (!$user) {
            setError("User not found.");
            header('Location: /blog_site/index.php');
            exit();
        }

        // Add full URL to profile image if exists
        if (!empty($user['profile_image'])) {
            $user['profile_image'] = '/blog_site/' . $user['profile_image'];
        }

        // Get user's blogs
        $userBlogs = $this->blogModel->getByUserId(getCurrentUserId());

        require_once __DIR__ . '/../views/profile/index.php';
    }
}

