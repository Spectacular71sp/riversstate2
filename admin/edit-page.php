<?php
require_once 'config.php';
requireLogin();

$edit_mode = false;
$page = null;
$admin = getAdminInfo();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM pages WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $page = $result->fetch_assoc();
        $edit_mode = true;
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slug = sanitize($_POST['slug'] ?? '');
    $title = sanitize($_POST['title'] ?? '');
    $content = sanitize($_POST['content'] ?? '');
    $status = sanitize($_POST['status'] ?? 'active');
    $featured_image = $page['featured_image'] ?? '';
    
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['size'] > 0) {
        @mkdir('uploads/pages', 0755, true);
        $upload = uploadFile($_FILES['featured_image'], 'uploads/pages/');
        if ($upload['success']) {
            $featured_image = $upload['filename'];
        } else {
            $error = $upload['error'];
        }
    }
    
    if (empty($slug) || empty($title) || empty($content)) {
        $error = 'Please fill in all required fields';
    } else {
        // Check slug uniqueness
        $check = $conn->query("SELECT id FROM pages WHERE slug = '$slug'" . ($edit_mode ? " AND id != " . (int)$_GET['id'] : ""));
        if ($check && $check->num_rows > 0) {
            $error = 'This slug is already in use';
        } else {
            if ($edit_mode) {
                $id = (int)$_GET['id'];
                $sql = "UPDATE pages SET slug='$slug', title='$title', content='$content', status='$status', featured_image='$featured_image', updated_at=NOW() WHERE id=$id";
            } else {
                $created_by = $admin['id'];
                $sql = "INSERT INTO pages (slug, title, content, status, featured_image, created_by) VALUES ('$slug', '$title', '$content', '$status', '$featured_image', $created_by)";
            }
            
            if ($conn->query($sql) === TRUE) {
                header('Location: pages.php?success=1');
                exit;
            } else {
                $error = 'Error: ' . $conn->error;
            }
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
                <h1><?php echo $edit_mode ? 'Edit Page' : 'Add New Page'; ?></h1>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="slug">Page Slug (URL) *</label>
                            <input type="text" id="slug" name="slug" required placeholder="about" value="<?php echo htmlspecialchars($page['slug'] ?? ''); ?>">
                            <small style="color: #666;">Use only lowercase letters, numbers and hyphens</small>
                        </div>
                        <div class="form-group">
                            <label for="title">Page Title *</label>
                            <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($page['title'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Content *</label>
                        <textarea id="content" name="content" required><?php echo htmlspecialchars($page['content'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="featured_image">Featured Image</label>
                        <div class="file-upload" onclick="document.getElementById('imageInput').click()">
                            <input type="file" id="imageInput" name="featured_image" accept="image/*" onchange="previewImage(event)">
                            <p class="file-upload-text">Click to upload</p>
                        </div>
                        <?php if (isset($page) && $page['featured_image']): ?>
                            <div class="file-preview">
                                <img src="/uploads/pages/<?php echo $page['featured_image']; ?>" alt="Page Image" style="max-width: 300px;">
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="active" <?php echo (isset($page) && $page['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo (isset($page) && $page['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save Page</button>
                        <a href="pages.php" class="btn btn-secondary">Cancel</a>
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
                preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview" style="max-width: 300px;">';
            }
        };
        reader.readAsDataURL(file);
    }
}
</script>

<?php include 'templates/footer.php'; ?>
