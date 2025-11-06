<?php
/**
 * BlogPost Model
 * Handles all blog post-related database operations
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

class BlogPost {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Create a new blog post
     */
    public function create($userId, $title, $content, $image = null) {
        try {
            // Validate input
            if (empty($title) || empty($content)) {
                throw new Exception("Title and content are required.");
            }

            // Sanitize input
            $title = sanitize($title);
            
            // Insert blog post
            $stmt = $this->db->prepare("INSERT INTO blogPost (user_id, title, content, image) VALUES (?, ?, ?, ?)");
            $stmt->execute([$userId, $title, $content, $image]);

            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            error_log("Blog post creation error: " . $e->getMessage());
            throw new Exception("Failed to create blog post. Please try again.");
        }
    }

    /**
     * Get all blog posts with pagination and author info
     */
    public function getAll($limit = 10, $offset = 0) {
        try {
            $stmt = $this->db->prepare("
                SELECT bp.*, 
                       u.username, 
                       u.email,
                       COALESCE(CONCAT(u.first_name, ' ', u.last_name), u.username) as author_name,
                       u.profile_image
                FROM blogPost bp 
                INNER JOIN user u ON bp.user_id = u.id 
                ORDER BY bp.created_at DESC 
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$limit, $offset]);
            $posts = $stmt->fetchAll();
            
            // Add full URLs to images
            foreach ($posts as &$post) {
                if (!empty($post['image'])) {
                    $post['image'] = '/blog_site/' . $post['image'];
                }
                if (!empty($post['profile_image'])) {
                    $post['profile_image'] = '/blog_site/' . $post['profile_image'];
                }
            }
            
            return $posts;
        } catch (PDOException $e) {
            error_log("Blog post fetch error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get total count of blog posts
     */
    public function getTotalCount() {
        try {
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM blogPost");
            $result = $stmt->fetch();
            return $result['total'];
        } catch (PDOException $e) {
            error_log("Blog post count error: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get blog post by ID with author info
     */
    public function findById($id) {
        try {
            $stmt = $this->db->prepare("
                SELECT bp.*, 
                       u.username, 
                       u.email,
                       COALESCE(CONCAT(u.first_name, ' ', u.last_name), u.username) as author_name,
                       u.profile_image
                FROM blogPost bp 
                INNER JOIN user u ON bp.user_id = u.id 
                WHERE bp.id = ?
            ");
            $stmt->execute([$id]);
            $post = $stmt->fetch();
            
            if ($post) {
                // Add full URLs to images
                if (!empty($post['image'])) {
                    $post['image'] = '/blog_site/' . $post['image'];
                }
                if (!empty($post['profile_image'])) {
                    $post['profile_image'] = '/blog_site/' . $post['profile_image'];
                }
            }
            
            return $post;
        } catch (PDOException $e) {
            error_log("Blog post find error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get blog posts by user ID
     */
    public function getByUserId($userId) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM blogPost 
                WHERE user_id = ? 
                ORDER BY created_at DESC
            ");
            $stmt->execute([$userId]);
            $posts = $stmt->fetchAll();
            
            // Add full URLs to images
            foreach ($posts as &$post) {
                if (!empty($post['image'])) {
                    $post['image'] = '/blog_site/' . $post['image'];
                }
            }
            
            return $posts;
        } catch (PDOException $e) {
            error_log("Blog post fetch error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Update blog post
     */
    public function update($id, $userId, $title, $content, $image = null) {
        try {
            // Check if post exists and belongs to user
            $post = $this->findById($id);
            if (!$post || $post['user_id'] != $userId) {
                throw new Exception("Blog post not found or access denied.");
            }

            // Validate input
            if (empty($title) || empty($content)) {
                throw new Exception("Title and content are required.");
            }

            // Sanitize input
            $title = sanitize($title);

            // Update blog post
            if ($image !== null) {
                // Delete old image if exists and new image is provided
                if (!empty($post['image'])) {
                    $oldImagePath = str_replace('/blog_site/', '', $post['image']);
                    $fullOldPath = __DIR__ . '/../' . $oldImagePath;
                    if (file_exists($fullOldPath)) {
                        unlink($fullOldPath);
                    }
                }
                $stmt = $this->db->prepare("UPDATE blogPost SET title = ?, content = ?, image = ? WHERE id = ? AND user_id = ?");
                $stmt->execute([$title, $content, $image, $id, $userId]);
            } else {
                $stmt = $this->db->prepare("UPDATE blogPost SET title = ?, content = ? WHERE id = ? AND user_id = ?");
                $stmt->execute([$title, $content, $id, $userId]);
            }

            return true;
        } catch (PDOException $e) {
            error_log("Blog post update error: " . $e->getMessage());
            throw new Exception("Failed to update blog post. Please try again.");
        }
    }

    /**
     * Delete blog post
     */
    public function delete($id, $userId) {
        try {
            // Check if post exists and belongs to user
            $post = $this->findById($id);
            if (!$post || $post['user_id'] != $userId) {
                throw new Exception("Blog post not found or access denied.");
            }

            // Delete image file if exists
            if (!empty($post['image'])) {
                $imagePath = str_replace('/blog_site/', '', $post['image']);
                $fullPath = __DIR__ . '/../' . $imagePath;
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }

            // Delete blog post
            $stmt = $this->db->prepare("DELETE FROM blogPost WHERE id = ? AND user_id = ?");
            return $stmt->execute([$id, $userId]);
        } catch (PDOException $e) {
            error_log("Blog post delete error: " . $e->getMessage());
            throw new Exception("Failed to delete blog post. Please try again.");
        }
    }

    /**
     * Check if user owns the blog post
     */
    public function isOwner($postId, $userId) {
        try {
            $stmt = $this->db->prepare("SELECT user_id FROM blogPost WHERE id = ?");
            $stmt->execute([$postId]);
            $post = $stmt->fetch();
            return $post && $post['user_id'] == $userId;
        } catch (PDOException $e) {
            error_log("Blog post ownership check error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Upload blog image
     */
    public function uploadImage($file) {
        $uploadDir = __DIR__ . '/../uploads/blog_images/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Validate file type
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($fileExt, $allowed)) {
            throw new Exception('Invalid file type. Allowed: ' . implode(', ', $allowed));
        }

        // Validate file size (5MB max)
        $maxSize = 5 * 1024 * 1024; // 5MB
        if ($file['size'] > $maxSize) {
            throw new Exception('File too large. Maximum size is 5MB.');
        }

        // Generate unique filename
        $fileName = uniqid() . '.' . $fileExt;
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return 'uploads/blog_images/' . $fileName;
        }

        throw new Exception('Failed to upload image.');
    }
}
