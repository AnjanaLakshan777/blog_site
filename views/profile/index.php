<?php
$pageTitle = 'Profile';
$additional_css = ['/blog_site/public/css/profile.css'];
require_once __DIR__ . '/../layouts/header.php';

// Get full name
$fullName = $user['first_name'];
if (!empty($user['middle_name'])) {
    $fullName .= ' ' . $user['middle_name'];
}
$fullName .= ' ' . $user['last_name'];
$fullName = trim($fullName);

// Profile image
$profileImageUrl = !empty($user['profile_image']) ? $user['profile_image'] : null;
?>

<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Profile Sidebar -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <div class="profile-image-container mb-3">
                            <?php if ($profileImageUrl): ?>
                                <img src="<?php echo e($profileImageUrl); ?>" 
                                     alt="Profile" 
                                     class="profile-image rounded-circle" 
                                     id="profileImage">
                            <?php else: ?>
                                <div class="profile-image rounded-circle d-flex align-items-center justify-content-center bg-primary text-white" 
                                     id="profileImage" 
                                     style="width: 150px; height: 150px; font-size: 3rem;">
                                    <i class="fas fa-user"></i>
                                </div>
                            <?php endif; ?>
                            <button class="btn btn-sm btn-primary profile-image-edit" id="editImageBtn" title="Edit Profile Image">
                                <i class="fas fa-camera"></i>
                            </button>
                            <form method="POST" action="/blog_site/index.php?action=uploadProfileImage" 
                                  enctype="multipart/form-data" id="imageUploadForm" style="display: none;">
                                <input type="file" id="imageUpload" name="image" accept="image/*">
                            </form>
                        </div>
                        <h4 class="mb-1" id="userName"><?php echo e($fullName); ?></h4>
                        <p class="text-muted mb-2" id="userEmail"><?php echo e($user['email']); ?></p>
                        <?php if (!empty($user['role'])): ?>
                            <p class="text-muted small mb-2" id="userRole"><?php echo e(ucfirst($user['role'])); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($user['pronouns'])): ?>
                            <p class="text-muted small mb-3" id="userPronouns"><?php echo e($user['pronouns']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($user['bio'])): ?>
                            <p class="mb-3" id="userBio"><?php echo e($user['bio']); ?></p>
                        <?php else: ?>
                            <p class="text-muted fst-italic mb-3" id="userBio">No bio added yet.</p>
                        <?php endif; ?>
                        <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="fas fa-edit me-2"></i>Edit Profile
                        </button>
                    </div>
                </div>

                <div class="card shadow-sm mt-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Statistics</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Blogs</span>
                            <span class="fw-semibold" id="totalBlogs"><?php echo count($userBlogs); ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Member Since</span>
                            <span class="fw-semibold" id="memberSince"><?php echo date('M Y', strtotime($user['created_at'])); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- My Blogs -->
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">My Blogs</h5>
                            <a href="/blog_site/index.php?action=edit" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i>New Blog
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (empty($userBlogs)): ?>
                            <div class="text-center py-5" id="noBlogs">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No blogs yet</h5>
                                <p class="text-muted">Start writing your first blog!</p>
                                <a href="/blog_site/index.php?action=edit" class="btn btn-primary">
                                    <i class="fas fa-pen me-2"></i>Write Blog
                                </a>
                            </div>
                        <?php else: ?>
                            <div id="userBlogs">
                                <?php foreach ($userBlogs as $blog): ?>
                                    <div class="user-blog-item">
                                        <?php if (!empty($blog['image'])): ?>
                                            <img src="<?php echo e($blog['image']); ?>" 
                                                 class="user-blog-thumbnail" 
                                                 alt="<?php echo e($blog['title']); ?>">
                                        <?php endif; ?>
                                        <div class="user-blog-content">
                                            <a href="/blog_site/index.php?action=view&id=<?php echo $blog['id']; ?>" 
                                               class="user-blog-title">
                                                <?php echo e($blog['title']); ?>
                                            </a>
                                            <p class="user-blog-excerpt"><?php echo e(getExcerpt($blog['content'], 100)); ?></p>
                                            <div class="user-blog-meta">
                                                <span><i class="far fa-calendar me-1"></i><?php echo formatDate($blog['created_at']); ?></span>
                                            </div>
                                        </div>
                                        <div class="user-blog-actions ms-auto">
                                            <a href="/blog_site/index.php?action=edit&id=<?php echo $blog['id']; ?>" 
                                               class="action-btn edit">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form method="POST" action="/blog_site/index.php?action=delete" class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this blog? This action cannot be undone.');">
                                                <input type="hidden" name="id" value="<?php echo $blog['id']; ?>">
                                                <button type="submit" class="action-btn delete">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger" id="modalErrorAlert" style="display: none"></div>
                <div class="alert alert-success" id="modalSuccessAlert" style="display: none"></div>

                <form method="POST" action="/blog_site/index.php?action=updateProfile" id="editProfileForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editFirstName" class="form-label">First Name *</label>
                            <input type="text" class="form-control" id="editFirstName" name="first_name" 
                                   value="<?php echo e($user['first_name']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editMiddleName" class="form-label">Middle Name</label>
                            <input type="text" class="form-control" id="editMiddleName" name="middle_name" 
                                   value="<?php echo e($user['middle_name'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="editLastName" class="form-label">Last Name *</label>
                        <input type="text" class="form-control" id="editLastName" name="last_name" 
                               value="<?php echo e($user['last_name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="editUsername" class="form-label">Username *</label>
                        <input type="text" class="form-control" id="editUsername" name="username" 
                               value="<?php echo e($user['username']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="editEmail" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="editEmail" name="email" 
                               value="<?php echo e($user['email']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="editPronouns" class="form-label">Pronouns</label>
                        <input type="text" class="form-control" id="editPronouns" name="pronouns" 
                               value="<?php echo e($user['pronouns'] ?? ''); ?>" 
                               placeholder="e.g., he/him, she/her, they/them">
                    </div>
                    <div class="mb-3">
                        <label for="editBio" class="form-label">Bio</label>
                        <textarea class="form-control" id="editBio" name="bio" rows="3" 
                                  placeholder="Tell us about yourself..." maxlength="500"><?php echo e($user['bio'] ?? ''); ?></textarea>
                        <div class="form-text">Maximum 500 characters</div>
                    </div>
                    <div class="mb-3">
                        <label for="editRole" class="form-label">Role *</label>
                        <select class="form-select" id="editRole" name="role" required>
                            <option value="writer" <?php echo ($user['role'] ?? '') == 'writer' ? 'selected' : ''; ?>>Writer</option>
                            <option value="reader" <?php echo ($user['role'] ?? '') == 'reader' ? 'selected' : ''; ?>>Reader</option>
                            <option value="blogger" <?php echo ($user['role'] ?? '') == 'blogger' ? 'selected' : ''; ?>>Blogger</option>
                            <option value="journalist" <?php echo ($user['role'] ?? '') == 'journalist' ? 'selected' : ''; ?>>Journalist</option>
                            <option value="student" <?php echo ($user['role'] ?? '') == 'student' ? 'selected' : ''; ?>>Student</option>
                            <option value="other" <?php echo ($user['role'] ?? '') == 'other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveProfileBtn">
                    <span id="saveBtnText">Save Changes</span>
                    <span id="saveBtnSpinner" class="spinner-border spinner-border-sm" style="display: none"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Profile image upload
document.getElementById('editImageBtn')?.addEventListener('click', function() {
    document.getElementById('imageUpload').click();
});

document.getElementById('imageUpload')?.addEventListener('change', function() {
    if (this.files.length > 0) {
        document.getElementById('imageUploadForm').submit();
    }
});

// Profile update
document.getElementById('saveProfileBtn')?.addEventListener('click', function() {
    document.getElementById('editProfileForm').submit();
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
