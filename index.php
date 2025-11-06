<?php
/**
 * Main Entry Point
 * Router for the Blog Application
 * Handles routing and dispatches to appropriate controllers
 */

// Include required files in correct order
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/session.php'; // This will start the session
require_once __DIR__ . '/includes/functions.php';

// Get action from query string
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Route to appropriate controller and method
try {
    switch ($action) {
        case 'login':
            require_once __DIR__ . '/controllers/AuthController.php';
            $controller = new AuthController();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller->login();
            } else {
                $controller->showLogin();
            }
            break;

        case 'register':
            require_once __DIR__ . '/controllers/AuthController.php';
            $controller = new AuthController();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller->register();
            } else {
                $controller->showRegister();
            }
            break;

        case 'logout':
            require_once __DIR__ . '/controllers/AuthController.php';
            $controller = new AuthController();
            $controller->logout();
            break;

        case 'edit':
            require_once __DIR__ . '/controllers/BlogController.php';
            $controller = new BlogController();
            $controller->showEditor();
            break;

        case 'create':
            require_once __DIR__ . '/controllers/BlogController.php';
            $controller = new BlogController();
            $controller->create();
            break;

        case 'update':
            require_once __DIR__ . '/controllers/BlogController.php';
            $controller = new BlogController();
            $controller->update();
            break;

        case 'delete':
            require_once __DIR__ . '/controllers/BlogController.php';
            $controller = new BlogController();
            $controller->delete();
            break;

        case 'view':
            require_once __DIR__ . '/controllers/BlogController.php';
            $controller = new BlogController();
            $controller->view();
            break;

        case 'profile':
            require_once __DIR__ . '/controllers/ProfileController.php';
            $controller = new ProfileController();
            $controller->show();
            break;

        case 'updateProfile':
            require_once __DIR__ . '/controllers/AuthController.php';
            $controller = new AuthController();
            $controller->updateProfile();
            break;

        case 'uploadProfileImage':
            require_once __DIR__ . '/controllers/AuthController.php';
            $controller = new AuthController();
            $controller->uploadProfileImage();
            break;

        case 'index':
        default:
            require_once __DIR__ . '/controllers/HomeController.php';
            $controller = new HomeController();
            $controller->index();
            break;
    }
} catch (Exception $e) {
    // Error handling
    error_log("Application error: " . $e->getMessage());
    setError("An error occurred. Please try again later.");
    
    // Redirect to home page on error
    if ($action !== 'index') {
        header('Location: /blog_site/index.php');
        exit();
    } else {
        // If already on home page, show error
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
    }
}

