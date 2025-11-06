<?php
$pageTitle = $post['title'];
$additional_css = ['/blog_site/public/css/blog.css'];
require_once __DIR__ . '/../layouts/header.php';
?>

<article class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Blog Header -->
                <div class="mb-4">
                    <a href="/blog_site/index.php" class="text-decoration-none text-muted mb-3 d-inline-block">
                        <i class="fas fa-arrow-left me-2"></i>Back to Home
                    </a>
                    <h1 class="display-5 fw-bold mb-3"><?php echo e($post['title']); ?></h1>
                    <div class="d-flex align-items-center text-muted mb-4">
                        <?php 
                        $profileImage = !empty($post['profile_image']) ? $post['profile_image'] : null;
                        ?>
                        <?php if ($profileImage): ?>
                            <img src="<?php echo e($profileImage); ?>" 
                                 alt="<?php echo e($post['author_name'] ?? $post['username']); ?>" 
                                 class="rounded-circle me-2" 
                                 width="40" 
                                 height="40" 
                                 style="object-fit: cover;">
                        <?php else: ?>
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" 
                                 style="width: 40px; height: 40px; font-size: 1.2rem;">
                                <i class="fas fa-user"></i>
                            </div>
                        <?php endif; ?>
                        <div>
                            <div class="fw-semibold"><?php echo e($post['author_name'] ?? $post['username']); ?></div>
                            <small><?php echo formatDate($post['created_at']); ?></small>
                        </div>
                    </div>
                    
                    <?php if (isLoggedIn() && $post['user_id'] == getCurrentUserId()): ?>
                        <div class="mb-3" id="blogActions">
                            <a href="/blog_site/index.php?action=edit&id=<?php echo $post['id']; ?>" class="btn btn-outline-primary me-2">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <button class="btn btn-outline-danger" id="deleteBtn" data-blog-id="<?php echo $post['id']; ?>">
                                <i class="fas fa-trash me-1"></i>Delete
                            </button>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Blog Image -->
                <?php if (!empty($post['image'])): ?>
                    <div class="mb-4">
                        <img src="<?php echo e($post['image']); ?>" alt="<?php echo e($post['title']); ?>" 
                             class="img-fluid rounded" id="blogImage">
                    </div>
                <?php endif; ?>

                <!-- Blog Content -->
                <div class="blog-content" id="blogContentText">
                    <?php 
                    // Simple markdown parsing
                    $content = $post['content'];
                    // Headers
                    $content = preg_replace('/^### (.*)$/m', '<h3>$1</h3>', $content);
                    $content = preg_replace('/^## (.*)$/m', '<h2>$1</h2>', $content);
                    $content = preg_replace('/^# (.*)$/m', '<h1>$1</h1>', $content);
                    // Bold
                    $content = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $content);
                    // Italic
                    $content = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $content);
                    // Links
                    $content = preg_replace('/\[([^\]]+)\]\(([^\)]+)\)/', '<a href="$2">$1</a>', $content);
                    // Code
                    $content = preg_replace('/`([^`]+)`/', '<code>$1</code>', $content);
                    // Line breaks
                    $content = nl2br($content);
                    echo $content;
                    ?>
                </div>
            </div>
        </div>
    </div>
</article>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this blog? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="/blog_site/index.php?action=delete" class="d-inline">
                    <input type="hidden" name="id" id="deleteBlogId" value="">
                    <button type="submit" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Delete button handler
document.getElementById('deleteBtn')?.addEventListener('click', function() {
    const blogId = this.getAttribute('data-blog-id');
    document.getElementById('deleteBlogId').value = blogId;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
