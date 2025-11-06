/**
 * Blog Editor JavaScript
 * Handles markdown toolbar, preview, and image upload
 */

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('blogForm');
    const imageInput = document.getElementById('blogImage');
    const removeImageBtn = document.getElementById('removeImageBtn');
    const previewToggle = document.getElementById('previewToggle');
    const toolbarButtons = document.querySelectorAll('.editor-toolbar .btn');
    const contentTextarea = document.getElementById('content');
    const contentError = document.getElementById('contentError');

    // Handle form submission
    if (form) {
        form.addEventListener('submit', function(e) {
            const content = contentTextarea.value;
            
            // Validate content
            if (!content || content.trim() === '') {
                e.preventDefault();
                contentTextarea.classList.add('is-invalid');
                contentError.style.display = 'block';
                return false;
            }
            
            contentTextarea.classList.remove('is-invalid');
            contentError.style.display = 'none';
        });
    }

    // Handle image upload preview
    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    showImagePreview(event.target.result);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Remove image
    if (removeImageBtn) {
        removeImageBtn.addEventListener('click', function() {
            if (imageInput) imageInput.value = '';
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('uploadPlaceholder').style.display = 'block';
        });
    }

    // Preview toggle
    if (previewToggle) {
        previewToggle.addEventListener('click', function() {
            togglePreview();
        });
    }

    // Toolbar buttons
    toolbarButtons.forEach(function(btn) {
        btn.addEventListener('click', function() {
            const format = this.getAttribute('data-format');
            insertMarkdown(format);
        });
    });

    // Show image preview
    function showImagePreview(imageUrl) {
        document.getElementById('previewImg').src = imageUrl;
        document.getElementById('imagePreview').style.display = 'block';
        document.getElementById('uploadPlaceholder').style.display = 'none';
    }

    // Toggle preview
    function togglePreview() {
        const previewArea = document.getElementById('previewArea');
        const previewTitle = document.getElementById('previewTitle');
        const previewContent = document.getElementById('previewContent');
        const previewImageContainer = document.getElementById('previewImageContainer');
        const previewBlogImage = document.getElementById('previewBlogImage');

        if (previewArea.style.display === 'none' || !previewArea.style.display) {
            const title = document.getElementById('title').value;
            const content = document.getElementById('content').value;
            const imageFile = imageInput ? imageInput.files[0] : null;

            previewTitle.textContent = title || 'Untitled Blog';
            previewContent.innerHTML = parseMarkdown(content);

            if (imageFile) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewBlogImage.src = e.target.result;
                    previewImageContainer.style.display = 'block';
                };
                reader.readAsDataURL(imageFile);
            } else {
                const existingPreview = document.getElementById('previewImg');
                if (existingPreview && existingPreview.src) {
                    previewBlogImage.src = existingPreview.src;
                    previewImageContainer.style.display = 'block';
                } else {
                    previewImageContainer.style.display = 'none';
                }
            }

            previewArea.style.display = 'block';
            previewToggle.innerHTML = '<i class="fas fa-eye-slash me-2"></i>Hide Preview';
        } else {
            previewArea.style.display = 'none';
            previewToggle.innerHTML = '<i class="fas fa-eye me-2"></i>Preview';
        }
    }

    // Insert markdown formatting
    function insertMarkdown(format) {
        if (!contentTextarea) return;
        
        const start = contentTextarea.selectionStart;
        const end = contentTextarea.selectionEnd;
        const selectedText = contentTextarea.value.substring(start, end);
        let replacement = '';

        switch (format) {
            case 'bold':
                replacement = `**${selectedText || 'bold text'}**`;
                break;
            case 'italic':
                replacement = `*${selectedText || 'italic text'}*`;
                break;
            case 'heading':
                replacement = `\n## ${selectedText || 'Heading'}\n`;
                break;
            case 'list':
                replacement = `\n- ${selectedText || 'List item'}\n`;
                break;
            case 'link':
                replacement = `[${selectedText || 'link text'}](url)`;
                break;
            case 'code':
                replacement = `\`${selectedText || 'code'}\``;
                break;
        }

        contentTextarea.value = contentTextarea.value.substring(0, start) + 
                               replacement + 
                               contentTextarea.value.substring(end);
        contentTextarea.focus();
        contentTextarea.setSelectionRange(start + replacement.length, start + replacement.length);
    }

    // Parse markdown to HTML
    function parseMarkdown(text) {
        if (!text) return '';

        let html = text;
        html = html.replace(/^### (.*$)/gim, '<h3>$1</h3>');
        html = html.replace(/^## (.*$)/gim, '<h2>$1</h2>');
        html = html.replace(/^# (.*$)/gim, '<h1>$1</h1>');
        html = html.replace(/\*\*(.*?)\*\*/gim, '<strong>$1</strong>');
        html = html.replace(/\*(.*?)\*/gim, '<em>$1</em>');
        html = html.replace(/\[([^\]]+)\]\(([^\)]+)\)/gim, '<a href="$2">$1</a>');
        html = html.replace(/`([^`]+)`/gim, '<code>$1</code>');
        html = html.replace(/\n\n/gim, '</p><p>');
        html = html.replace(/\n/gim, '<br>');
        html = html.replace(/^\- (.*$)/gim, '<li>$1</li>');
        html = html.replace(/(<li>.*<\/li>)/s, '<ul>$1</ul>');

        return '<p>' + html + '</p>';
    }
});

