<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' - ' : ''; ?>BlogSite</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="/blog_site/public/css/style.css" rel="stylesheet" />
    <?php if (isset($additional_css)): foreach ($additional_css as $css): ?>
        <link href="<?php echo e($css); ?>" rel="stylesheet" />
    <?php endforeach; endif; ?>
    
</head>
<body <?php echo isset($body_class) ? 'class="' . e($body_class) . '"' : ''; ?>>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/blog_site/index.php">
                <i class="fas fa-blog me-2"></i>BlogSite
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo (isset($_GET['action']) && $_GET['action'] == 'index') || !isset($_GET['action']) ? 'active' : ''; ?>" 
                           href="/blog_site/index.php">Home</a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo (isset($_GET['action']) && $_GET['action'] == 'edit') ? 'active' : ''; ?>" 
                               href="/blog_site/index.php?action=edit">
                                <i class="fas fa-pen me-1"></i>Write
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo (isset($_GET['action']) && $_GET['action'] == 'profile') ? 'active' : ''; ?>" 
                               href="/blog_site/index.php?action=profile">
                                <i class="fas fa-user me-1"></i>Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-danger ms-2 px-3" href="/blog_site/index.php?action=logout">
                                <i class="fas fa-sign-out-alt me-1"></i>Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo (isset($_GET['action']) && $_GET['action'] == 'login') ? 'active' : ''; ?>" 
                               href="/blog_site/index.php?action=login">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary text-white ms-2 px-3" 
                               href="/blog_site/index.php?action=register">Sign Up</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            <?php
            // Display flash messages
            $message = getFlashMessage();
            if ($message):
            ?>
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo e($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php
            // Display error messages
            $error = getError();
            if ($error):
            ?>
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo e($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

