<?php
require_once 'config.php';
requireLogin();

$edit_mode = false;
$article = null;
$admin = getAdminInfo();

// Check if editing
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM news WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $article = $result->fetch_assoc();
        $edit_mode = true;
    }
}

// Handle form submission
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $content = sanitize($_POST['content'] ?? '');
    $excerpt = sanitize($_POST['excerpt'] ?? '');
    $category = sanitize($_POST['category'] ?? '');
    $status = sanitize($_POST['status'] ?? 'draft');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $published_date = sanitize($_POST['published_date'] ?? '');
    $featured_image = $article['featured_image'] ?? '';
    
    // Handle image upload
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['size'] > 0) {
        @mkdir('uploads/news', 0755, true);
        $upload = uploadFile($_FILES['featured_image'], 'uploads/news/');
        if ($upload['success']) {
            $featured_image = $upload['filename'];
        } else {
            $error = $upload['error'];
        }
    }
    
    if (empty($title) || empty($content)) {
        $error = 'Please fill in all required fields';
    } else {
        if ($edit_mode) {
            $id = (int)$_GET['id'];
            $sql = "UPDATE news SET title='$title', content='$content', excerpt='$excerpt', category='$category', status='$status', featured=$featured, published_date='$published_date', featured_image='$featured_image', updated_at=NOW() WHERE id=$id";
        } else {
            $created_by = $admin['id'];
            $sql = "INSERT INTO news (title, content, excerpt, category, status, featured, published_date, featured_image, created_by) VALUES ('$title', '$content', '$excerpt', '$category', '$status', $featured, '$published_date', '$featured_image', $created_by)";
        }
        
        if ($conn->query($sql) === TRUE) {
            $success = $edit_mode ? 'News updated successfully' : 'News created successfully';
            if (!$edit_mode) {
                header('Location: news.php?success=1');
                exit;
            }
        } else {
            $error = 'Error: ' . $conn->error;
        }
    }
}
?>

<?php include 'templates/header.php'; ?>

<div class="admin-wrapper">
    <?php include 'templates/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include 'templates/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="dashboard-header">
                <h1><?php echo $edit_mode ? 'Edit News' : 'Add New News Article'; ?></h1>
                <p>Create and manage news content</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">Article Title *</label>
                        <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($article['title'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="excerpt">Excerpt</label>
                        <textarea id="excerpt" name="excerpt" style="min-height: 80px;"><?php echo htmlspecialchars($article['excerpt'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Article Content *</label>
                        <textarea id="content" name="content" required><?php echo htmlspecialchars($article['content'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="category">Category</label>
                            <select id="category" name="category">
                                <option value="">-- Select Category --</option>
                                <option value="general" <?php echo (isset($article) && $article['category'] === 'general') ? 'selected' : ''; ?>>General</option>
                                <option value="governance" <?php echo (isset($article) && $article['category'] === 'governance') ? 'selected' : ''; ?>>Governance</option>
                                <option value="projects" <?php echo (isset($article) && $article['category'] === 'projects') ? 'selected' : ''; ?>>Projects</option>
                                <option value="events" <?php echo (isset($article) && $article['category'] === 'events') ? 'selected' : ''; ?>>Events</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="published_date">Publish Date</label>
                            <input type="datetime-local" id="published_date" name="published_date" value="<?php echo htmlspecialchars(str_replace(' ', 'T', $article['published_date'] ?? '')); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="featured_image">Featured Image</label>
                        <div class="file-upload" onclick="document.getElementById('imageInput').click()">
                            <input type="file" id="imageInput" name="featured_image" accept="image/*" onchange="previewImage(event)">
                            <p class="file-upload-text">Click to upload or drag and drop</p>
                        </div>
                        <?php if (isset($article) && $article['featured_image']): ?>
                            <div class="file-preview">
                                <img src="/uploads/news/<?php echo $article['featured_image']; ?>" alt="News Image">
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="draft" <?php echo (isset($article) && $article['status'] === 'draft') ? 'selected' : ''; ?>>Draft</option>
                                <option value="active" <?php echo (isset($article) && $article['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo (isset($article) && $article['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 12px;">&nbsp;</label>
                            <label style="display: flex; align-items: center; font-weight: normal;">
                                <input type="checkbox" name="featured" <?php echo (isset($article) && $article['featured']) ? 'checked' : ''; ?> style="width: auto; margin-right: 8px;">
                                Featured Article
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save Article</button>
                        <a href="news.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.querySelector('.file-preview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            if (preview) {
                preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
            } else {
                const newPreview = document.createElement('div');
                newPreview.className = 'file-preview';
                newPreview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
                document.querySelector('form').appendChild(newPreview);
            }
        };
        reader.readAsDataURL(file);
    }
}
</script>

<?php include 'templates/footer.php'; ?>
