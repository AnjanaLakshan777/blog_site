<?php
$pageTitle = $post ? 'Edit Post' : 'New Post';
$isEdit = $post !== null;
$additional_css = ['/blog_site/public/css/blog.css'];
require_once __DIR__ . '/../layouts/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="mb-4">
                    <h2 class="fw-bold" id="editorTitle"><?php echo $isEdit ? 'Edit Blog' : 'Create New Blog'; ?></h2>
                    <p class="text-muted">Share your thoughts with the community</p>
                </div>

                <form method="POST" action="/blog_site/index.php?action=<?php echo $isEdit ? 'update' : 'create'; ?>" 
                      id="blogForm" enctype="multipart/form-data">
                    <?php if ($isEdit): ?>
                        <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                    <?php endif; ?>

                    <!-- Title -->
                    <div class="mb-4">
                        <label for="title" class="form-label fw-semibold">Blog Title *</label>
                        <input type="text" class="form-control form-control-lg" id="title" name="title" 
                               value="<?php echo $post ? e($post['title']) : ''; ?>" 
                               placeholder="Enter an engaging title..." required maxlength="200">
                        <div class="form-text">Make it catchy and descriptive</div>
                    </div>

                    <!-- Blog Image -->
                    <div class="mb-4">
                        <label for="blogImage" class="form-label fw-semibold">Cover Image</label>
                        <div class="image-upload-area" id="imageUploadArea">
                            <input type="file" class="form-control" id="blogImage" name="blog_image" accept="image/*">
                            <div class="image-preview mt-3" id="imagePreview" style="display: <?php echo ($post && !empty($post['image'])) ? 'block' : 'none'; ?>">
                                <img src="<?php echo $post && !empty($post['image']) ? e($post['image']) : ''; ?>" 
                                     alt="Preview" class="img-fluid rounded" id="previewImg">
                                <button type="button" class="btn btn-sm btn-danger mt-2" id="removeImageBtn">
                                    <i class="fas fa-times me-1"></i>Remove Image
                                </button>
                            </div>
                            <div class="text-center text-muted mt-2" id="uploadPlaceholder" 
                                 style="display: <?php echo ($post && !empty($post['image'])) ? 'none' : 'block'; ?>">
                                <i class="fas fa-cloud-upload-alt fa-2x mb-2"></i>
                                <p class="mb-0">Click to upload or drag and drop</p>
                                <small>PNG, JPG, GIF up to 5MB</small>
                            </div>
                        </div>
                    </div>

                    <!-- Content Editor -->
                    <div class="mb-4">
                        <label for="content" class="form-label fw-semibold">Content *</label>
                        <div class="editor-toolbar mb-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-format="bold" title="Bold">
                                <i class="fas fa-bold"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-format="italic" title="Italic">
                                <i class="fas fa-italic"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-format="heading" title="Heading">
                                <i class="fas fa-heading"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-format="list" title="List">
                                <i class="fas fa-list-ul"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-format="link" title="Link">
                                <i class="fas fa-link"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-format="code" title="Code">
                                <i class="fas fa-code"></i>
                            </button>
                        </div>
                        <textarea class="form-control" id="content" name="content" rows="15" required 
                                  placeholder="Write your blog post content here... Supports Markdown formatting."><?php echo $post ? e($post['content']) : ''; ?></textarea>
                        <div class="form-text">Use Markdown for formatting. Example: **bold**, *italic*, # Heading</div>
                        <div class="invalid-feedback" id="contentError" style="display: none;">Content is required.</div>
                    </div>

                    <!-- Preview Toggle -->
                    <div class="mb-4">
                        <button type="button" class="btn btn-outline-secondary" id="previewToggle">
                            <i class="fas fa-eye me-2"></i>Preview
                        </button>
                    </div>

                    <!-- Preview Area -->
                    <div class="card mb-4" id="previewArea" style="display: none">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Preview</h5>
                        </div>
                        <div class="card-body">
                            <h3 id="previewTitle" class="mb-3"></h3>
                            <div id="previewImageContainer" style="display: none">
                                <img src="" alt="Preview" class="img-fluid rounded mb-3" id="previewBlogImage">
                            </div>
                            <div id="previewContent" class="blog-content"></div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                            <i class="fas fa-paper-plane me-2"></i><?php echo $isEdit ? 'Update Blog' : 'Publish Blog'; ?>
                        </button>
                        <a href="/blog_site/index.php" class="btn btn-outline-danger btn-lg ms-auto">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script src="/blog_site/public/js/blog-editor.js"></script>

<?php 
$extraScripts = [];
require_once __DIR__ . '/../layouts/footer.php'; 
?>
