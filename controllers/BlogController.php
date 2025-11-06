<?php
/**
 * Blog Controller
 * Handles blog CRUD operations (Create, Read, Update, Delete) with image uploads
 */

require_once __DIR__ . '/../models/BlogPost.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

class BlogController {
    private $blogModel;

    public function __construct() {
        $this->blogModel = new BlogPost();
    }

    /**
     * Show blog editor (create or edit)
     */
    public function showEditor() {
        requireLogin();

        $post = null;
        $postId = isset($_GET['id']) ? (int)$_GET['id'] : null;

        // If editing, fetch the post
        if ($postId) {
            $post = $this->blogModel->findById($postId);
            
            if (!$post) {
                setError("Blog post not found.");
                header('Location: /blog_site/index.php');
                exit();
            }

            // Check authorization
            if ($post['user_id'] != getCurrentUserId()) {
                setError("You don't have permission to edit this post.");
                header('Location: /blog_site/index.php');
                exit();
            }
        }

        require_once __DIR__ . '/../views/blog/edit.php';
    }

    /**
     * Handle blog post creation
     */
    public function create() {
        requireLogin();

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception("Invalid request method.");
            }

            $title = isset($_POST['title']) ? $_POST['title'] : '';
            $content = isset($_POST['content']) ? $_POST['content'] : '';
            $image = null;

            // Handle image upload if provided
            if (isset($_FILES['blog_image']) && $_FILES['blog_image']['error'] === UPLOAD_ERR_OK) {
                $image = $this->blogModel->uploadImage($_FILES['blog_image']);
            } elseif (isset($_POST['image']) && !empty($_POST['image'])) {
                // Fallback to URL if provided
                $image = sanitize($_POST['image']);
            }

            // Validate input
            if (empty($title) || empty($content)) {
                throw new Exception("Title and content are required.");
            }

            // Create blog post
            $postId = $this->blogModel->create(getCurrentUserId(), $title, $content, $image);

            redirect('/blog_site/index.php?action=view&id=' . $postId, 'Blog post created successfully!');
        } catch (Exception $e) {
            setError($e->getMessage());
            header('Location: /blog_site/index.php?action=edit');
            exit();
        }
    }

    /**
     * Handle blog post update
     */
    public function update() {
        requireLogin();

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception("Invalid request method.");
            }

            $postId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $title = isset($_POST['title']) ? $_POST['title'] : '';
            $content = isset($_POST['content']) ? $_POST['content'] : '';
            $image = null;

            // Validate input
            if (empty($postId)) {
                throw new Exception("Invalid post ID.");
            }

            if (empty($title) || empty($content)) {
                throw new Exception("Title and content are required.");
            }

            // Check authorization
            if (!$this->blogModel->isOwner($postId, getCurrentUserId())) {
                throw new Exception("You don't have permission to edit this post.");
            }

            // Handle image upload if provided
            if (isset($_FILES['blog_image']) && $_FILES['blog_image']['error'] === UPLOAD_ERR_OK) {
                $image = $this->blogModel->uploadImage($_FILES['blog_image']);
            } elseif (isset($_POST['image']) && !empty($_POST['image'])) {
                // Fallback to URL if provided
                $image = sanitize($_POST['image']);
            }

            // Update blog post (pass null if no new image to keep existing)
            $this->blogModel->update($postId, getCurrentUserId(), $title, $content, $image);

            redirect('/blog_site/index.php?action=view&id=' . $postId, 'Blog post updated successfully!');
        } catch (Exception $e) {
            setError($e->getMessage());
            header('Location: /blog_site/index.php?action=edit&id=' . (isset($_POST['id']) ? $_POST['id'] : ''));
            exit();
        }
    }

    /**
     * Handle blog post deletion
     */
    public function delete() {
        requireLogin();

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception("Invalid request method.");
            }

            $postId = isset($_POST['id']) ? (int)$_POST['id'] : 0;

            if (empty($postId)) {
                throw new Exception("Invalid post ID.");
            }

            // Check authorization
            if (!$this->blogModel->isOwner($postId, getCurrentUserId())) {
                throw new Exception("You don't have permission to delete this post.");
            }

            // Delete blog post
            $this->blogModel->delete($postId, getCurrentUserId());

            redirect('/blog_site/index.php', 'Blog post deleted successfully!');
        } catch (Exception $e) {
            setError($e->getMessage());
            header('Location: /blog_site/index.php');
            exit();
        }
    }

    /**
     * Show single blog post
     */
    public function view() {
        $postId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (empty($postId)) {
            setError("Invalid post ID.");
            header('Location: /blog_site/index.php');
            exit();
        }

        $post = $this->blogModel->findById($postId);

        if (!$post) {
            setError("Blog post not found.");
            header('Location: /blog_site/index.php');
            exit();
        }

        require_once __DIR__ . '/../views/blog/view.php';
    }
}
