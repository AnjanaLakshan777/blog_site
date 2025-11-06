<?php
/**
 * Home Controller
 * Handles home page and blog listing
 */

require_once __DIR__ . '/../models/BlogPost.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

class HomeController {
    private $blogModel;

    public function __construct() {
        $this->blogModel = new BlogPost();
    }

    /**
     * Show home page with blog list
     */
    public function index() {
        // Get page number from query string
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        // Get blog posts
        $posts = $this->blogModel->getAll($perPage, $offset);
        $totalPosts = $this->blogModel->getTotalCount();
        $totalPages = ceil($totalPosts / $perPage);

        require_once __DIR__ . '/../views/blog/index.php';
    }
}

