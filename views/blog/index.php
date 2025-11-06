<?php
$pageTitle = 'Home';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Hero Section -->
<section class="hero-section bg-light py-5">
    <div class="container text-center">
        <?php if (isLoggedIn()): ?>
            <h1 class="display-4 fw-bold mb-3">Welcome Back, <?php 
                $fullName = isset($_SESSION['first_name']) ? $_SESSION['first_name'] : getCurrentUsername();
                echo e($fullName); 
            ?>!</h1>
            <p class="lead text-muted mb-4">
                <b>Continue reading or share your thoughts with the community</b>
            </p>
            <div class="hero-actions">
                <a href="/blog_site/index.php?action=edit" class="btn btn-primary btn-lg me-2">
                    <i class="fas fa-pen me-2"></i>Write a Blog
                </a>
                <a href="/blog_site/index.php?action=profile" class="btn btn-primary btn-lg">
                    <i class="fas fa-user me-2"></i>My Profile
                </a>
            </div>
        <?php else: ?>
            <h1 class="display-4 fw-bold mb-3">Discover Stories & Ideas</h1>
            <p class="lead text-muted mb-4">
                <b>Read, write, and share your thoughts with the community</b>
            </p>
            <div class="hero-actions">
                <a href="/blog_site/index.php?action=login" class="btn btn-primary btn-lg">Sign In</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Search and Filter -->
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <div class="row g-3 align-items-center">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" id="searchInput" 
                           placeholder="Search blogs by title or author...">
                </div>
            </div>
            <div class="col-md-4">
                <select class="form-select" id="sortFilter">
                    <option value="newest">Newest First</option>
                    <option value="oldest">Oldest First</option>
                    <option value="title">Title A-Z</option>
                </select>
            </div>
        </div>
    </div>
</section>

<!-- Blog List -->
<section class="py-5">
    <div class="container">
        <?php if (empty($posts)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h3 class="text-muted">No blogs found</h3>
                <p class="text-muted">Be the first to write a blog!</p>
                <?php if (isLoggedIn()): ?>
              
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="row g-4" id="blogGrid">
                <?php foreach ($posts as $post): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card blog-card h-100">
                            <?php if (!empty($post['image'])): ?>
                                <img src="<?php echo e($post['image']); ?>" class="card-img-top blog-card-img" alt="<?php echo e($post['title']); ?>">
                            <?php endif; ?>
                            <div class="card-body blog-card-body">
                                <span class="blog-category bg-primary text-white mb-2 d-inline-block px-2 py-1 rounded">Blog</span>
                                <h5 class="card-title blog-card-title">
                                    <a href="/blog_site/index.php?action=view&id=<?php echo $post['id']; ?>">
                                        <?php echo e($post['title']); ?>
                                    </a>
                                </h5>
                                <p class="card-text blog-card-excerpt"><?php echo e(getExcerpt($post['content'])); ?></p>
                                <div class="blog-card-meta mb-3">
                                    <div class="blog-card-author d-flex align-items-center">
                                        <?php 
                                        $authorImage = !empty($post['profile_image']) ? $post['profile_image'] : null;
                                        if ($authorImage):
                                        ?>
                                            <img src="<?php echo e($authorImage); ?>" class="author-avatar me-2" alt="<?php echo e($post['author_name'] ?? $post['username']); ?>">
                                        <?php else: ?>
                                            <div class="author-avatar rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 0.875rem;">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        <?php endif; ?>
                                        <span><?php echo e($post['author_name'] ?? $post['username']); ?></span>
                                    </div>
                                    <small class="ms-auto"><?php echo formatDate($post['created_at']); ?></small>
                                </div>
                                <a href="/blog_site/index.php?action=view&id=<?php echo $post['id']; ?>" class="btn btn-outline-primary btn-sm w-100">
                                    Read More
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav aria-label="Page navigation" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="/blog_site/index.php?page=<?php echo $page - 1; ?>">
                                    <i class="fas fa-chevron-left"></i> Previous
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <li class="page-item disabled">
                            <span class="page-link">Page <?php echo $page; ?> of <?php echo $totalPages; ?></span>
                        </li>
                        
                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="/blog_site/index.php?page=<?php echo $page + 1; ?>">
                                    Next <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<script>
// Search and Filter Functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const sortFilter = document.getElementById('sortFilter');
    const blogGrid = document.getElementById('blogGrid');
    
    if (!blogGrid) return;
    
    // Get all blog posts from the page
    const allBlogs = Array.from(blogGrid.querySelectorAll('.col-md-6')).map(col => {
        const card = col.querySelector('.card');
        const titleLink = card.querySelector('.blog-card-title a');
        const meta = card.querySelector('.blog-card-meta');
        const excerpt = card.querySelector('.blog-card-excerpt');
        
        return {
            element: col,
            title: titleLink ? titleLink.textContent.trim() : '',
            author: meta ? meta.querySelector('span')?.textContent.trim() : '',
            content: excerpt ? excerpt.textContent.trim() : '',
            date: meta ? meta.querySelectorAll('span')[1]?.textContent.trim() : ''
        };
    });
    
    // Search functionality
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            
            allBlogs.forEach(blog => {
                const matches = 
                    blog.title.toLowerCase().includes(searchTerm) ||
                    blog.author.toLowerCase().includes(searchTerm) ||
                    blog.content.toLowerCase().includes(searchTerm);
                
                blog.element.style.display = matches ? 'block' : 'none';
            });
        });
    }
    
    // Sort functionality
    if (sortFilter) {
        sortFilter.addEventListener('change', function(e) {
            const sortBy = e.target.value;
            const visibleBlogs = allBlogs.filter(blog => blog.element.style.display !== 'none');
            
            // Sort based on selected option
            if (sortBy === 'newest') {
                visibleBlogs.sort((a, b) => {
                    const dateA = new Date(a.date);
                    const dateB = new Date(b.date);
                    return dateB - dateA;
                });
            } else if (sortBy === 'oldest') {
                visibleBlogs.sort((a, b) => {
                    const dateA = new Date(a.date);
                    const dateB = new Date(b.date);
                    return dateA - dateB;
                });
            } else if (sortBy === 'title') {
                visibleBlogs.sort((a, b) => a.title.localeCompare(b.title));
            }
            
            // Reorder in DOM
            visibleBlogs.forEach(blog => {
                blogGrid.appendChild(blog.element);
            });
        });
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
